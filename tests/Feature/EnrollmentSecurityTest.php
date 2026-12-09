<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EnrollmentSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function seedData(): array
    {
        $operator = User::create([
            'name' => 'Operator Enr',
            'email' => 'op-enr@kursusku.test',
            'role' => 'operator',
            'password' => Hash::make('OperatorPass123!'),
        ]);

        $user = User::create([
            'name' => 'User Enr',
            'email' => 'user-enr@kursusku.test',
            'role' => 'user',
            'password' => Hash::make('UserPass123!'),
        ]);

        $openCourse = Course::create([
            'code' => 'ENR-OPEN',
            'name' => 'Kursus Open',
            'fee' => 300000,
            'quota' => 1,
            'start_date' => '2026-12-10',
            'status' => 'open',
        ]);

        $closedCourse = Course::create([
            'code' => 'ENR-CLS',
            'name' => 'Kursus Closed',
            'fee' => 300000,
            'quota' => 10,
            'start_date' => '2026-12-10',
            'status' => 'closed',
        ]);

        $p1 = Participant::create(['name' => 'Peserta 1', 'email' => 'p1@example.test']);
        $p2 = Participant::create(['name' => 'Peserta 2', 'email' => 'p2@example.test']);

        return [$operator, $user, $openCourse, $closedCourse, $p1, $p2];
    }

    public function test_guest_and_user_role_cannot_access_internal_enrollment(): void
    {
        [, $user, $openCourse, , $p1] = $this->seedData();

        $this->get('/enrollments')->assertRedirect('/login');
        $this->get('/enrollments/create')->assertRedirect('/login');
        $this->post('/enrollments', [
            'participant_id' => $p1->id,
            'course_id' => $openCourse->id,
        ])->assertRedirect('/login');

        $this->actingAs($user);
        $this->get('/enrollments')->assertStatus(403);
        $this->get('/enrollments/create')->assertStatus(403);
        $this->post('/enrollments', [
            'participant_id' => $p1->id,
            'course_id' => $openCourse->id,
        ])->assertStatus(403);
    }

    public function test_staff_enrollment_enforces_open_status_uniqueness_and_quota(): void
    {
        [$operator, , $openCourse, $closedCourse, $p1, $p2] = $this->seedData();
        $this->actingAs($operator);

        // Closed course rejected
        $this->post('/enrollments', [
            'participant_id' => $p1->id,
            'course_id' => $closedCourse->id,
        ])->assertSessionHasErrors('course_id');

        // Valid enrollment succeeds
        $this->post('/enrollments', [
            'participant_id' => $p1->id,
            'course_id' => $openCourse->id,
        ])->assertRedirect('/enrollments');

        $this->assertDatabaseHas('enrollments', [
            'participant_id' => $p1->id,
            'course_id' => $openCourse->id,
            'status' => 'registered',
        ]);

        // Duplicate rejected
        $this->post('/enrollments', [
            'participant_id' => $p1->id,
            'course_id' => $openCourse->id,
        ])->assertSessionHasErrors('course_id');

        // Quota full (quota=1) rejected for second participant
        $this->post('/enrollments', [
            'participant_id' => $p2->id,
            'course_id' => $openCourse->id,
        ])->assertSessionHasErrors('course_id');

        $enrollment = Enrollment::firstOrFail();
        $this->get("/enrollments/{$enrollment->id}")->assertStatus(200)->assertSee('Peserta 1');
    }
}

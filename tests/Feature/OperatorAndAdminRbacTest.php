<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OperatorAndAdminRbacTest extends TestCase
{
    use RefreshDatabase;

    private function seedActors(): array
    {
        $admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@kursusku.test',
            'role' => 'admin',
            'password' => Hash::make('AdminPass123!'),
        ]);

        $operator = User::create([
            'name' => 'Operator Utama',
            'email' => 'operator@kursusku.test',
            'role' => 'operator',
            'password' => Hash::make('OperatorPass123!'),
        ]);

        $regularUser = User::create([
            'name' => 'User Biasa',
            'email' => 'user@kursusku.test',
            'role' => 'user',
            'password' => Hash::make('UserPass123!'),
        ]);

        return [$admin, $operator, $regularUser];
    }

    public function test_operator_can_access_dashboard_and_create_edit_course_but_cannot_delete_or_manage_users(): void
    {
        [, $operator] = $this->seedActors();
        $course = Course::create([
            'code' => 'OP-101',
            'name' => 'Kursus Operator',
            'fee' => 250000,
            'quota' => 20,
            'start_date' => '2026-12-10',
            'status' => 'open',
        ]);

        $this->actingAs($operator);

        $this->get('/dashboard')->assertStatus(200)->assertSee('Dashboard Operasional');
        $this->get('/operator/dashboard')->assertStatus(200);
        $this->get('/courses/create')->assertStatus(200);

        $this->post('/courses', [
            'code' => 'OP-102',
            'name' => 'Kursus Baru Operator',
            'fee' => 300000,
            'quota' => 15,
            'start_date' => '2026-12-12',
            'status' => 'open',
        ])->assertRedirect('/courses');

        $this->get("/courses/{$course->id}/edit")->assertStatus(200);
        $this->put("/courses/{$course->id}", [
            'code' => 'OP-101',
            'name' => 'Kursus Operator Edited',
            'fee' => 275000,
            'quota' => 20,
            'start_date' => '2026-12-10',
            'status' => 'open',
        ])->assertRedirect("/courses/{$course->id}");

        $this->delete("/courses/{$course->id}")->assertStatus(403);
        $this->get('/admin/dashboard')->assertStatus(403);
        $this->get('/admin/users')->assertStatus(403);
        $this->get('/admin/users/create')->assertStatus(403);
        $this->post('/admin/users', [])->assertStatus(403);
    }

    public function test_guest_and_regular_user_cannot_view_draft_or_closed_courses(): void
    {
        [, , $regularUser] = $this->seedActors();

        $draft = Course::create([
            'code' => 'DRF-101',
            'name' => 'Kursus Draft Rahasia',
            'fee' => 100000,
            'quota' => 10,
            'start_date' => '2026-12-20',
            'status' => 'draft',
        ]);

        $closed = Course::create([
            'code' => 'CLS-101',
            'name' => 'Kursus Closed',
            'fee' => 100000,
            'quota' => 10,
            'start_date' => '2026-12-20',
            'status' => 'closed',
        ]);

        $this->get("/courses/{$draft->id}")->assertStatus(403);
        $this->get("/courses/{$closed->id}")->assertStatus(403);
        $this->get("/availability/{$draft->id}")->assertStatus(404);

        $this->actingAs($regularUser);
        $this->get("/courses/{$draft->id}")->assertStatus(403);
        $this->get('/operator/dashboard')->assertStatus(403);
        $this->get('/participants')->assertStatus(403);
        $this->get('/enrollments')->assertStatus(403);
    }

    public function test_admin_cannot_delete_course_with_existing_enrollments(): void
    {
        [$admin] = $this->seedActors();
        $course = Course::create([
            'code' => 'REL-101',
            'name' => 'Kursus Berelasi',
            'fee' => 300000,
            'quota' => 20,
            'start_date' => '2026-12-10',
            'status' => 'open',
        ]);
        $participant = Participant::create([
            'name' => 'Peserta Relasi',
            'email' => 'relasi@example.test',
        ]);
        Enrollment::create([
            'participant_id' => $participant->id,
            'course_id' => $course->id,
            'status' => 'registered',
        ]);

        $this->actingAs($admin);
        $response = $this->delete("/courses/{$course->id}");
        $response->assertRedirect('/courses');
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('courses', ['id' => $course->id]);
    }

    public function test_admin_can_manage_staff_accounts_with_sole_admin_protection(): void
    {
        [$admin, $operator, $regularUser] = $this->seedActors();
        $this->actingAs($admin);

        $this->post('/admin/users', [
            'name' => 'Operator Kedua',
            'email' => 'operator2@kursusku.test',
            'role' => 'operator',
            'password' => 'PasswordBaru123!',
            'password_confirmation' => 'PasswordBaru123!',
        ])->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', [
            'email' => 'operator2@kursusku.test',
            'role' => 'operator',
        ]);

        // Cannot demote sole admin
        $this->put("/admin/users/{$admin->id}", [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'operator',
        ])->assertSessionHasErrors('role');
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'role' => 'admin']);

        // Cannot edit or delete existing 'user' role
        $this->get("/admin/users/{$regularUser->id}/edit")->assertRedirect('/admin/users');
        $this->delete("/admin/users/{$regularUser->id}")->assertRedirect('/admin/users');
        $this->assertDatabaseHas('users', ['id' => $regularUser->id, 'role' => 'user']);

        // Can delete operator
        $this->delete("/admin/users/{$operator->id}")->assertRedirect('/admin/users');
        $this->assertDatabaseMissing('users', ['id' => $operator->id]);
    }
}

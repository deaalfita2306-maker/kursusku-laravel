<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ParticipantManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createStaff(): array
    {
        $admin = User::create([
            'name' => 'Admin P',
            'email' => 'admin-p@kursusku.test',
            'role' => 'admin',
            'password' => Hash::make('AdminPass123!'),
        ]);

        $operator = User::create([
            'name' => 'Operator P',
            'email' => 'operator-p@kursusku.test',
            'role' => 'operator',
            'password' => Hash::make('OperatorPass123!'),
        ]);

        return [$admin, $operator];
    }

    public function test_guest_cannot_access_participant_management(): void
    {
        $this->get('/participants')->assertRedirect('/login');
        $this->get('/participants/create')->assertRedirect('/login');
        $this->post('/participants', [])->assertRedirect('/login');
    }

    public function test_operator_can_create_and_edit_participant_with_photo_but_cannot_delete(): void
    {
        Storage::fake('public');
        [, $operator] = $this->createStaff();
        $this->actingAs($operator);

        $photo = UploadedFile::fake()->image('avatar-asli.jpg', 300, 300);

        $this->post('/participants', [
            'name' => 'Dewi Lestari',
            'email' => 'dewi@example.test',
            'phone' => '081234567890',
            'photo' => $photo,
        ])->assertRedirect('/participants');

        $participant = Participant::where('email', 'dewi@example.test')->firstOrFail();
        $this->assertNotNull($participant->photo);
        $this->assertNotEquals('avatar-asli.jpg', basename($participant->photo));
        Storage::disk('public')->assertExists($participant->photo);

        $this->get("/participants/{$participant->id}")->assertStatus(200)->assertSee('Dewi Lestari');

        $this->put("/participants/{$participant->id}", [
            'name' => 'Dewi Lestari Updated',
            'email' => 'dewi@example.test',
            'phone' => '081299998888',
        ])->assertRedirect("/participants/{$participant->id}");

        $participant->refresh();
        $this->assertEquals('Dewi Lestari Updated', $participant->name);
        Storage::disk('public')->assertExists($participant->photo);

        // Operator forbidden to delete
        $this->delete("/participants/{$participant->id}")->assertStatus(403);
        $this->assertDatabaseHas('participants', ['id' => $participant->id]);
    }

    public function test_invalid_photo_and_duplicate_email_are_rejected(): void
    {
        Storage::fake('public');
        [$admin] = $this->createStaff();
        $this->actingAs($admin);

        Participant::create([
            'name' => 'Existing',
            'email' => 'existing@example.test',
        ]);

        $badFile = UploadedFile::fake()->create('exploit.php', 10, 'application/x-php');

        $this->post('/participants', [
            'name' => 'Test Invalid',
            'email' => 'existing@example.test',
            'photo' => $badFile,
        ])->assertSessionHasErrors(['email', 'photo']);
    }

    public function test_admin_cannot_delete_participant_with_enrollment_but_can_delete_unlinked(): void
    {
        Storage::fake('public');
        [$admin] = $this->createStaff();
        $this->actingAs($admin);

        $course = Course::create([
            'code' => 'PRT-101',
            'name' => 'Kursus Participant',
            'fee' => 200000,
            'quota' => 10,
            'start_date' => '2026-12-15',
            'status' => 'open',
        ]);

        $linked = Participant::create([
            'name' => 'Peserta Terikat',
            'email' => 'linked@example.test',
        ]);
        Enrollment::create([
            'participant_id' => $linked->id,
            'course_id' => $course->id,
            'status' => 'registered',
        ]);

        $this->delete("/participants/{$linked->id}")
            ->assertRedirect('/participants')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('participants', ['id' => $linked->id]);

        $unlinked = Participant::create([
            'name' => 'Peserta Bebas',
            'email' => 'unlinked@example.test',
        ]);
        $this->delete("/participants/{$unlinked->id}")
            ->assertRedirect('/participants')
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('participants', ['id' => $unlinked->id]);
    }
}

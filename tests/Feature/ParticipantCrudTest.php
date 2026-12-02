<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ParticipantCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_operator_can_create_and_edit_participant_with_photo(): void
    {
        Storage::fake('public');

        $operator = User::factory()->operator()->create();
        $photo = UploadedFile::fake()->image('avatar.jpg', 200, 200);

        $this->actingAs($operator)
            ->post(route('participants.store'), [
                'name' => 'Dewi Lestari',
                'email' => 'dewi@example.com',
                'phone' => '081234567890',
                'photo' => $photo,
            ])
            ->assertRedirect(route('participants.index'));

        $participant = Participant::where('email', 'dewi@example.com')->firstOrFail();
        $this->assertNotNull($participant->photo);
        Storage::disk('public')->assertExists($participant->photo);
        $oldPhoto = $participant->photo;

        // Edit tanpa unggah foto baru harus mempertahankan foto lama
        $this->actingAs($operator)
            ->put(route('participants.update', $participant), [
                'name' => 'Dewi Lestari Updated',
                'email' => 'dewi@example.com',
                'phone' => '089876543210',
            ])
            ->assertRedirect(route('participants.index'));

        $participant->refresh();
        $this->assertSame('Dewi Lestari Updated', $participant->name);
        $this->assertSame($oldPhoto, $participant->photo);
        Storage::disk('public')->assertExists($oldPhoto);
    }

    public function test_only_admin_can_delete_participant_and_operator_gets_403(): void
    {
        $admin = User::factory()->admin()->create();
        $operator = User::factory()->operator()->create();
        $participant = Participant::create([
            'name' => 'Rudi Hartono',
            'email' => 'rudi@example.com',
            'phone' => '081111222333',
        ]);

        $this->actingAs($operator)
            ->delete(route('participants.destroy', $participant))
            ->assertStatus(403);

        $this->assertDatabaseHas('participants', ['id' => $participant->id]);

        $this->actingAs($admin)
            ->delete(route('participants.destroy', $participant))
            ->assertRedirect(route('participants.index'));

        $this->assertDatabaseMissing('participants', ['id' => $participant->id]);
    }

    public function test_admin_cannot_delete_participant_with_existing_enrollment(): void
    {
        $admin = User::factory()->admin()->create();
        $participant = Participant::create([
            'name' => 'Sari Indah',
            'email' => 'sari@example.com',
            'phone' => '081222333444',
        ]);
        $course = Course::create([
            'code' => 'WEB-01',
            'name' => 'Web Dasar',
            'fee' => 300000,
            'quota' => 20,
            'start_date' => '2026-12-20',
            'status' => 'open',
        ]);
        Enrollment::create([
            'participant_id' => $participant->id,
            'course_id' => $course->id,
            'status' => 'registered',
        ]);

        $this->actingAs($admin)
            ->delete(route('participants.destroy', $participant))
            ->assertRedirect(route('participants.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('participants', ['id' => $participant->id]);
    }
}

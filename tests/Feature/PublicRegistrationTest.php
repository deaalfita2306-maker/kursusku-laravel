<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_and_submit_public_registration_with_photo(): void
    {
        Storage::fake('public');

        $openCourse = Course::create([
            'code' => 'PUB-001',
            'name' => 'Kursus Publik Web',
            'fee' => 350000,
            'quota' => 5,
            'start_date' => '2026-12-15',
            'status' => 'open',
        ]);

        $this->get('/pendaftaran')
            ->assertStatus(200)
            ->assertSee('Kursus Publik Web');

        $photo = UploadedFile::fake()->image('foto-saya.webp', 400, 400);

        $response = $this->post('/pendaftaran', [
            'course_id' => $openCourse->id,
            'name' => 'Rani Kartika',
            'email' => 'Rani.Kartika@Example.Test',
            'phone' => '081234567899',
            'photo' => $photo,
        ]);

        $response->assertRedirect('/pendaftaran');
        $response->assertSessionHas('success');

        $participant = Participant::where('email', 'rani.kartika@example.test')->firstOrFail();
        $this->assertEquals('Rani Kartika', $participant->name);
        $this->assertNotNull($participant->photo);
        $this->assertNotEquals('foto-saya.webp', basename($participant->photo));
        Storage::disk('public')->assertExists($participant->photo);

        $this->assertDatabaseHas('enrollments', [
            'participant_id' => $participant->id,
            'course_id' => $openCourse->id,
            'status' => 'registered',
        ]);
    }

    public function test_existing_participant_is_reused_without_overwriting_and_duplicate_enrollment_rejected(): void
    {
        Storage::fake('public');

        $course1 = Course::create([
            'code' => 'PUB-002',
            'name' => 'Kursus Satu',
            'fee' => 250000,
            'quota' => 5,
            'start_date' => '2026-12-15',
            'status' => 'open',
        ]);
        $course2 = Course::create([
            'code' => 'PUB-003',
            'name' => 'Kursus Dua',
            'fee' => 250000,
            'quota' => 5,
            'start_date' => '2026-12-16',
            'status' => 'open',
        ]);

        $existing = Participant::create([
            'name' => 'Nama Asli',
            'email' => 'asli@example.test',
            'phone' => '081111111111',
            'photo' => 'participants/existing-photo.jpg',
        ]);

        // Register to course 1 with different name/phone/photo -> must NOT overwrite
        $this->post('/pendaftaran', [
            'course_id' => $course1->id,
            'name' => 'Nama Pengganti',
            'email' => 'ASLI@EXAMPLE.TEST',
            'phone' => '089999999999',
            'photo' => UploadedFile::fake()->image('baru.png'),
        ])->assertRedirect('/pendaftaran')->assertSessionHas('success');

        $existing->refresh();
        $this->assertEquals('Nama Asli', $existing->name);
        $this->assertEquals('081111111111', $existing->phone);
        $this->assertEquals('participants/existing-photo.jpg', $existing->photo);
        $this->assertEquals(1, Participant::where('email', 'asli@example.test')->count());

        // Duplicate enrollment to course 1 -> rejected
        $this->post('/pendaftaran', [
            'course_id' => $course1->id,
            'name' => 'Nama Asli',
            'email' => 'asli@example.test',
        ])->assertSessionHasErrors('email');

        // Enrollment to course 2 -> allowed
        $this->post('/pendaftaran', [
            'course_id' => $course2->id,
            'name' => 'Nama Asli',
            'email' => 'asli@example.test',
        ])->assertRedirect('/pendaftaran')->assertSessionHas('success');

        $this->assertEquals(2, Enrollment::where('participant_id', $existing->id)->count());
    }

    public function test_public_registration_rejects_invalid_photo_closed_course_and_full_quota(): void
    {
        Storage::fake('public');

        $closed = Course::create([
            'code' => 'CLS-001',
            'name' => 'Kursus Tutup',
            'fee' => 200000,
            'quota' => 10,
            'start_date' => '2026-12-10',
            'status' => 'closed',
        ]);

        $full = Course::create([
            'code' => 'FUL-001',
            'name' => 'Kursus Penuh',
            'fee' => 200000,
            'quota' => 1,
            'start_date' => '2026-12-10',
            'status' => 'open',
        ]);
        $p = Participant::create(['name' => 'First', 'email' => 'first@example.test']);
        Enrollment::create(['participant_id' => $p->id, 'course_id' => $full->id, 'status' => 'registered']);

        // Closed course rejected
        $this->post('/pendaftaran', [
            'course_id' => $closed->id,
            'name' => 'Budi',
            'email' => 'budi@example.test',
        ])->assertSessionHasErrors('course_id');

        // Full quota rejected
        $this->post('/pendaftaran', [
            'course_id' => $full->id,
            'name' => 'Budi',
            'email' => 'budi@example.test',
        ])->assertSessionHasErrors('course_id');

        // Invalid photo rejected
        $open = Course::create([
            'code' => 'OPN-001',
            'name' => 'Kursus Buka',
            'fee' => 200000,
            'quota' => 10,
            'start_date' => '2026-12-10',
            'status' => 'open',
        ]);
        $this->post('/pendaftaran', [
            'course_id' => $open->id,
            'name' => 'Budi',
            'email' => 'budi@example.test',
            'photo' => UploadedFile::fake()->create('shell.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors('photo');
    }
}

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

    private function createOpenCourse(string $code = 'WEB-101', int $quota = 20): Course
    {
        return Course::create([
            'code' => $code,
            'name' => 'Web Dasar Modern',
            'fee' => 500000,
            'quota' => $quota,
            'start_date' => '2026-12-25',
            'status' => 'open',
        ]);
    }

    public function test_guest_can_open_and_submit_public_registration_with_photo(): void
    {
        Storage::fake('public');
        $course = $this->createOpenCourse();
        $photo = UploadedFile::fake()->image('visitor.png', 300, 300);

        $this->get(route('pendaftaran'))->assertStatus(200);

        $response = $this->post(route('pendaftaran.store'), [
            'course_id' => $course->id,
            'name' => 'Budi Santoso',
            'email' => 'budi.visitor@example.com',
            'phone' => '081234567890',
            'photo' => $photo,
        ]);

        $response->assertRedirect(route('pendaftaran'));
        $response->assertSessionHas('success');

        $participant = Participant::where('email', 'budi.visitor@example.com')->firstOrFail();
        $this->assertNotNull($participant->photo);
        Storage::disk('public')->assertExists($participant->photo);

        $this->assertDatabaseHas('enrollments', [
            'participant_id' => $participant->id,
            'course_id' => $course->id,
            'status' => 'registered',
        ]);
    }

    public function test_public_registration_validates_inputs_and_photo_constraints(): void
    {
        Storage::fake('public');
        $course = $this->createOpenCourse();

        // Nama kosong & email tidak valid
        $this->post(route('pendaftaran.store'), [
            'course_id' => $course->id,
            'name' => '',
            'email' => 'bukan-email',
            'phone' => '081234567890',
        ])->assertSessionHasErrors(['name', 'email']);

        // Course tidak valid
        $this->post(route('pendaftaran.store'), [
            'course_id' => 99999,
            'name' => 'Valid Name',
            'email' => 'valid@example.com',
            'phone' => '081234567890',
        ])->assertSessionHasErrors(['course_id']);

        // File bukan gambar (PDF)
        $badFile = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');
        $this->post(route('pendaftaran.store'), [
            'course_id' => $course->id,
            'name' => 'Valid Name',
            'email' => 'valid@example.com',
            'phone' => '081234567890',
            'photo' => $badFile,
        ])->assertSessionHasErrors(['photo']);

        // File terlalu besar (> 2048 KB)
        $largeFile = UploadedFile::fake()->image('besar.jpg')->size(3000);
        $this->post(route('pendaftaran.store'), [
            'course_id' => $course->id,
            'name' => 'Valid Name',
            'email' => 'valid@example.com',
            'phone' => '081234567890',
            'photo' => $largeFile,
        ])->assertSessionHasErrors(['photo']);
    }

    public function test_public_registration_reuses_existing_participant_and_blocks_duplicate_enrollment(): void
    {
        $courseA = $this->createOpenCourse('WEB-101');
        $courseB = $this->createOpenCourse('PHP-102');

        $existing = Participant::create([
            'name' => 'Alya Rahma',
            'email' => 'alya@example.com',
            'phone' => '081200000001',
        ]);

        // Daftar ke courseA berhasil memakai participant yang sudah ada
        $this->post(route('pendaftaran.store'), [
            'course_id' => $courseA->id,
            'name' => 'Alya Rahma',
            'email' => 'alya@example.com',
            'phone' => '081200000001',
        ])->assertRedirect(route('pendaftaran'))->assertSessionHas('success');

        $this->assertSame(1, Participant::where('email', 'alya@example.com')->count());
        $this->assertDatabaseHas('enrollments', [
            'participant_id' => $existing->id,
            'course_id' => $courseA->id,
        ]);

        // Daftar ulang ke courseA harus ditolak
        $this->post(route('pendaftaran.store'), [
            'course_id' => $courseA->id,
            'name' => 'Alya Rahma',
            'email' => 'alya@example.com',
            'phone' => '081200000001',
        ])->assertSessionHasErrors(['email']);

        $this->assertSame(1, Enrollment::where('participant_id', $existing->id)->where('course_id', $courseA->id)->count());

        // Daftar ke courseB berhasil
        $this->post(route('pendaftaran.store'), [
            'course_id' => $courseB->id,
            'name' => 'Alya Rahma',
            'email' => 'alya@example.com',
            'phone' => '081200000001',
        ])->assertRedirect(route('pendaftaran'))->assertSessionHas('success');
    }
}

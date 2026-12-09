<?php

namespace App\Http\Controllers;

use App\Http\Requests\PublicRegistrationRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PublicRegistrationController extends Controller
{
    public function create(): View
    {
        $courses = Course::where('status', 'open')
            ->withCount('enrollments')
            ->orderBy('name')
            ->get()
            ->filter(fn (Course $course) => $course->enrollments_count < $course->quota)
            ->values();

        return view('pendaftaran.create', compact('courses'));
    }

    public function store(PublicRegistrationRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $storedPhotoPath = null;

        try {
            $result = DB::transaction(function () use ($request, $validated, &$storedPhotoPath) {
                $course = Course::whereKey($validated['course_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $course || $course->status !== 'open') {
                    throw ValidationException::withMessages([
                        'course_id' => 'Kursus yang dipilih tidak tersedia untuk pendaftaran.',
                    ]);
                }

                $enrolledCount = Enrollment::where('course_id', $course->id)->count();
                if ($enrolledCount >= (int) $course->quota) {
                    throw ValidationException::withMessages([
                        'course_id' => 'Maaf, kuota untuk kursus yang dipilih sudah penuh.',
                    ]);
                }

                $participant = Participant::whereRaw('LOWER(email) = ?', [$validated['email']])->first();

                if ($participant) {
                    $alreadyEnrolled = Enrollment::where('participant_id', $participant->id)
                        ->where('course_id', $course->id)
                        ->exists();

                    if ($alreadyEnrolled) {
                        throw ValidationException::withMessages([
                            'email' => 'Email tersebut sudah terdaftar pada kursus yang dipilih.',
                        ]);
                    }
                } else {
                    if ($request->hasFile('photo')) {
                        $storedPhotoPath = $request->file('photo')->store('participants', 'public');
                    }

                    $participant = Participant::create([
                        'name' => trim($validated['name']),
                        'email' => $validated['email'],
                        'phone' => $validated['phone'] ?? null,
                        'photo' => $storedPhotoPath,
                    ]);
                }

                Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $course->id,
                    'status' => 'registered',
                ]);

                return $course;
            });
        } catch (\Throwable $e) {
            if ($storedPhotoPath) {
                Storage::disk('public')->delete($storedPhotoPath);
            }

            throw $e;
        }

        return redirect()
            ->route('pendaftaran.create')
            ->with('success', "Pendaftaran untuk kursus {$result->name} berhasil dikirim.");
    }
}

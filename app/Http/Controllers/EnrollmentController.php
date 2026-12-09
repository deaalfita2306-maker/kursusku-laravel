<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->isStaff(), 403);

        $enrollments = Enrollment::with(['participant', 'course'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('enrollments.index', compact('enrollments'));
    }

    public function show(Request $request, Enrollment $enrollment): View
    {
        abort_unless($request->user()?->isStaff(), 403);

        $enrollment->load(['participant', 'course']);

        return view('enrollments.show', compact('enrollment'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()?->isStaff(), 403);

        $participants = Participant::orderBy('name')->get();
        $courses = Course::where('status', 'open')
            ->withCount('enrollments')
            ->orderBy('name')
            ->get();

        return view('enrollments.create', compact('participants', 'courses'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isStaff(), 403);

        $validated = $request->validate([
            'participant_id' => ['required', 'integer', 'exists:participants,id'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
        ], [
            'participant_id.required' => 'Peserta wajib dipilih.',
            'participant_id.exists' => 'Peserta yang dipilih tidak valid.',
            'course_id.required' => 'Kursus wajib dipilih.',
            'course_id.exists' => 'Kursus yang dipilih tidak valid.',
        ]);

        DB::transaction(function () use ($validated) {
            $course = Course::whereKey($validated['course_id'])->lockForUpdate()->firstOrFail();

            if ($course->status !== 'open') {
                throw ValidationException::withMessages([
                    'course_id' => 'Kursus yang dipilih sedang tidak dibuka untuk pendaftaran.',
                ]);
            }

            $alreadyEnrolled = Enrollment::where('participant_id', $validated['participant_id'])
                ->where('course_id', $course->id)
                ->exists();

            if ($alreadyEnrolled) {
                throw ValidationException::withMessages([
                    'course_id' => 'Participant ini sudah terdaftar pada course tersebut.',
                ]);
            }

            $enrolledCount = Enrollment::where('course_id', $course->id)->count();
            if ($enrolledCount >= (int) $course->quota) {
                throw ValidationException::withMessages([
                    'course_id' => 'Kuota kursus yang dipilih sudah penuh.',
                ]);
            }

            $enrollment = Enrollment::create([
                'participant_id' => $validated['participant_id'],
                'course_id' => $course->id,
                'status' => 'registered',
            ]);

            $participant = Participant::find($validated['participant_id']);
            ActivityLog::record(
                'CREATE',
                'Enrollment',
                $enrollment->id,
                "Mendaftarkan {$participant->name} ke Course {$course->name}"
            );
        });

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Enrollment berhasil ditambahkan.');
    }
}

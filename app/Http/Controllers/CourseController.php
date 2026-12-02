<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
<<<<<<< HEAD
        if (!$request->session()->has('user')) {
            return redirect()->route('login');
=======
        $search = trim((string) ($request->query('q') ?? $request->query('search') ?? ''));
        $status = strtolower(trim((string) $request->query('status', '')));

        $query = Course::query();

        if (!Auth::check() || !Auth::user()->isStaff()) {
            $query->where('status', '!=', 'draft');
>>>>>>> 2583089 (uas-pertemuan-15)
        }

        $courses = [];
        for ($i = 1; $i <= 6; $i++) {
            $courses[] = [
                'id'          => $i,
                'name'        => "Course {$i}",
                'description' => 'Deskripsi singkat tentang course ini dan materi yang diajarkan.',
                'participants'=> 24,
            ];
        }

        return view('course', compact('courses'));
    }
<<<<<<< HEAD
}
=======

    public function create()
    {
        Gate::authorize('create', Course::class);

        return view('courses.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Course::class);

        $request->merge([
            'status' => strtolower((string) $request->input('status', 'draft')),
        ]);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:courses,code'],
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'fee' => ['required', 'integer', 'min:0'],
            'quota' => ['required', 'integer', 'between:1,500'],
            'start_date' => ['required', 'date'],
            'status' => ['required', 'in:draft,open,closed'],
        ]);

        Course::create($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan!');
    }

    public function show(Course $course)
    {
        Gate::authorize('view', $course);

        $isEnrolled = false;
        if (Auth::check()) {
            $participant = Participant::where('email', Auth::user()->email)->first();
            if ($participant) {
                $isEnrolled = Enrollment::where('participant_id', $participant->id)
                    ->where('course_id', $course->id)
                    ->exists();
            }
        }

        $enrolledCount = $course->enrollments()->count();
        $remainingQuota = max(0, $course->quota - $enrolledCount);

        return view('courses.show', compact('course', 'isEnrolled', 'enrolledCount', 'remainingQuota'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('update', $course);

        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('update', $course);

        $request->merge([
            'status' => strtolower((string) $request->input('status', $course->status)),
        ]);

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('courses', 'code')->ignore($course->id),
            ],
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'fee' => ['required', 'integer', 'min:0'],
            'quota' => ['required', 'integer', 'between:1,500'],
            'start_date' => ['required', 'date'],
            'status' => ['required', 'in:draft,open,closed'],
        ]);

        $course->update($validated);

        return redirect()->route('courses.show', $course)
            ->with('success', 'Data kursus berhasil diperbarui!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('delete', $course);

        $enrolledCount = $course->enrollments()->count();
        if ($enrolledCount > 0) {
            return redirect()->route('courses.index')
                ->with('error', "Kursus '{$course->name}' tidak dapat dihapus karena masih memiliki {$enrolledCount} data enrollment peserta.");
        }

        $courseName = $course->name;
        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', "Kursus '{$courseName}' berhasil dihapus dari database!");
    }

    public function availability(string $course)
    {
        $courseModel = Course::where('id', $course)
            ->orWhere('code', $course)
            ->firstOrFail();

        $enrolledCount = $courseModel->enrollments()->count();
        $remaining = max(0, $courseModel->quota - $enrolledCount);

        return response()->json([
            'id' => $courseModel->id,
            'code' => $courseModel->code,
            'name' => $courseModel->name,
            'status' => $courseModel->status,
            'available' => $remaining > 0 && $courseModel->status === 'open',
            'quota' => $courseModel->quota,
            'enrolled' => $enrolledCount,
            'remaining' => $remaining,
        ]);
    }
}
>>>>>>> 2583089 (uas-pertemuan-15)

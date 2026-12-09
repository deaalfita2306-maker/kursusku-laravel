<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\ActivityLog;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $isStaff = (bool) $request->user()?->isStaff();
        $q = trim((string) $request->query('q', ''));
        $rawStatus = $request->query('status');
        $allowedStatuses = $isStaff ? ['open', 'closed', 'draft'] : ['open'];
        $status = in_array($rawStatus, $allowedStatuses, true) ? $rawStatus : null;

        $query = Course::query()->withCount('enrollments');

        if (! $isStaff) {
            $query->where('status', 'open');
        } elseif ($status !== null) {
            $query->where('status', $status);
        }

        if ($q !== '') {
            $query->where(function ($subQuery) use ($q) {
                $subQuery->where('code', 'like', "%{$q}%")
                    ->orWhere('name', 'like', "%{$q}%");
            });
        }

        $courses = $query->latest()->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return view('courses._table', compact('courses', 'q', 'status'));
        }

        return view('courses.index', compact('courses', 'q', 'status'));
    }

    public function create()
    {
        Gate::authorize('create', Course::class);

        return view('courses.create');
    }

    public function store(StoreCourseRequest $request)
    {
        Gate::authorize('create', Course::class);

        $course = Course::create($request->validated());

        ActivityLog::record('CREATE', 'Course', $course->id, "Menambahkan Course {$course->code} - {$course->name}");

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function show(Course $course)
    {
        Gate::authorize('view', $course);

        $course->loadCount('enrollments');

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('update', $course);

        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('update', $course);

        $course->update($request->validated());

        ActivityLog::record('UPDATE', 'Course', $course->id, "Memperbarui Course {$course->code} - {$course->name}");

        return to_route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('delete', $course);

        if ($course->enrollments()->exists()) {
            return to_route('courses.index')
                ->with('error', 'Kursus tidak dapat dihapus karena masih memiliki data enrollment peserta.');
        }

        $courseId = $course->id;
        $courseLabel = "{$course->code} - {$course->name}";
        $course->delete();

        ActivityLog::record('DELETE', 'Course', $courseId, "Menghapus Course {$courseLabel}");

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }
}

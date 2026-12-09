<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function enrollments(Request $request): View
    {
        $enrollments = $this->filterEnrollments($request)
            ->paginate(15)
            ->withQueryString();

        $courses = Course::orderBy('code')->get();

        return view('reports.enrollments', compact('enrollments', 'courses'));
    }

    public function exportEnrollmentsCsv(Request $request): StreamedResponse
    {
        $rows = $this->filterEnrollments($request)->get();
        $filename = 'laporan-enrollment-' . now()->format('Ymd-His') . '.csv';

        return $this->streamCsv($filename, [
            'No',
            'Nama Participant',
            'Email',
            'Kode Course',
            'Nama Course',
            'Start Date',
            'Status',
            'Tanggal Daftar',
        ], $rows->values()->map(function (Enrollment $item, int $index) {
            return [
                $index + 1,
                $item->participant?->name ?? '-',
                $item->participant?->email ?? '-',
                $item->course?->code ?? '-',
                $item->course?->name ?? '-',
                $item->course?->start_date ? $item->course->start_date->format('d/m/Y') : '-',
                $item->status,
                $item->created_at?->format('d/m/Y H:i') ?? '-',
            ];
        })->all());
    }

    public function exportEnrollmentsPdf(Request $request)
    {
        $rows = $this->filterEnrollments($request)->get();
        $filters = array_filter([
            'Course' => $request->filled('course_id') ? Course::find($request->integer('course_id'))?->name : null,
            'Status' => $request->filled('status') ? $request->string('status')->toString() : null,
            'Dari Tanggal' => $request->filled('date_from') ? $request->string('date_from')->toString() : null,
            'Sampai Tanggal' => $request->filled('date_to') ? $request->string('date_to')->toString() : null,
        ]);

        $pdf = Pdf::loadView('reports.pdf.enrollments', [
            'rows' => $rows,
            'filters' => $filters,
            'generatedAt' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-enrollment-' . now()->format('Ymd-His') . '.pdf');
    }

    public function courses(Request $request): View
    {
        $courses = $this->filterCourses($request)
            ->paginate(15)
            ->withQueryString();

        return view('reports.courses', compact('courses'));
    }

    public function exportCoursesCsv(Request $request): StreamedResponse
    {
        $rows = $this->filterCourses($request)->get();
        $filename = 'laporan-course-' . now()->format('Ymd-His') . '.csv';

        return $this->streamCsv($filename, [
            'No',
            'Kode',
            'Nama Course',
            'Status',
            'Kuota',
            'Terdaftar',
            'Sisa Kuota',
            'Tanggal Mulai',
        ], $rows->values()->map(function (Course $course, int $index) {
            $enrolled = (int) $course->enrollments_count;
            $remaining = max(0, (int) $course->quota - $enrolled);

            return [
                $index + 1,
                $course->code,
                $course->name,
                $course->status,
                $course->quota,
                $enrolled,
                $remaining,
                $course->start_date ? $course->start_date->format('d/m/Y') : '-',
            ];
        })->all());
    }

    public function exportCoursesPdf(Request $request)
    {
        $rows = $this->filterCourses($request)->get();
        $filters = array_filter([
            'Status' => $request->filled('status') ? $request->string('status')->toString() : null,
            'Pencarian' => $this->courseSearchTerm($request) ?: null,
        ]);

        $pdf = Pdf::loadView('reports.pdf.courses', [
            'rows' => $rows,
            'filters' => $filters,
            'generatedAt' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-course-' . now()->format('Ymd-His') . '.pdf');
    }

    public function participants(Request $request): View
    {
        $participants = $this->filterParticipants($request)
            ->paginate(15)
            ->withQueryString();

        return view('reports.participants', compact('participants'));
    }

    public function exportParticipantsCsv(Request $request): StreamedResponse
    {
        $rows = $this->filterParticipants($request)->get();
        $filename = 'laporan-participant-' . now()->format('Ymd-His') . '.csv';

        return $this->streamCsv($filename, [
            'No',
            'Nama',
            'Email',
            'No. Telepon',
            'Total Enrollment',
            'Tanggal Terdaftar',
        ], $rows->values()->map(function (Participant $participant, int $index) {
            return [
                $index + 1,
                $participant->name,
                $participant->email,
                $participant->phone ?? '-',
                $participant->enrollments_count,
                $participant->created_at?->format('d/m/Y H:i') ?? '-',
            ];
        })->all());
    }

    public function exportParticipantsPdf(Request $request)
    {
        $rows = $this->filterParticipants($request)->get();
        $filters = array_filter([
            'Pencarian' => $request->filled('search') ? $request->string('search')->toString() : null,
        ]);

        $pdf = Pdf::loadView('reports.pdf.participants', [
            'rows' => $rows,
            'filters' => $filters,
            'generatedAt' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-participant-' . now()->format('Ymd-His') . '.pdf');
    }

    private function filterEnrollments(Request $request)
    {
        $query = Enrollment::with(['participant', 'course'])->latest();

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->integer('course_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->string('date_from')->toString());
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->string('date_to')->toString());
        }

        return $query;
    }

    private function filterCourses(Request $request)
    {
        $query = Course::withCount('enrollments')->orderBy('code');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($search = $this->courseSearchTerm($request)) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    private function courseSearchTerm(Request $request): string
    {
        return trim((string) ($request->input('search') ?? $request->input('q', '')));
    }

    private function filterParticipants(Request $request)
    {
        $query = Participant::withCount('enrollments')->latest();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    private function streamCsv(string $filename, array $headers, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}

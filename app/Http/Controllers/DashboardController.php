<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return $this->admin($request);
        }

        if ($user->isOperator()) {
            return $this->operator($request);
        }

        $participant = Participant::where('email', $user->email)->first();
        $myEnrollments = $participant
            ? $participant->enrollments()->with('course')->latest()->get()
            : collect();

        $stats = [
            'totalCourses' => Course::where('status', 'open')->count(),
            'openCourses' => Course::where('status', 'open')->count(),
            'myEnrollmentsCount' => $myEnrollments->count(),
        ];

        return view('dashboard.index', compact('user', 'stats', 'myEnrollments'));
    }

    public function admin(Request $request): View
    {
        $user = $request->user();
        abort_unless($user?->isAdmin(), 403);

        $stats = [
            'totalCourses' => Course::count(),
            'openCourses' => Course::where('status', 'open')->count(),
            'closedCourses' => Course::where('status', 'closed')->count(),
            'draftCourses' => Course::where('status', 'draft')->count(),
            'totalParticipants' => Participant::count(),
            'totalEnrollments' => Enrollment::count(),
            'totalUsers' => User::count(),
            'staffUsers' => User::whereIn('role', ['admin', 'operator'])->count(),
        ];

        $recentEnrollments = Enrollment::with(['participant', 'course'])
            ->latest()
            ->limit(5)
            ->get();

        $totalQuota = (int) Course::sum('quota');
        $mostPopularCourse = Course::withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->first();

        $analytics = [
            'enrollmentsThisMonth' => Enrollment::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count(),
            'mostPopularCourse' => $mostPopularCourse && $mostPopularCourse->enrollments_count > 0
                ? $mostPopularCourse->name
                : '-',
            'avgEnrollmentPerCourse' => $stats['totalCourses'] > 0
                ? round($stats['totalEnrollments'] / $stats['totalCourses'], 1)
                : 0,
            'quotaUtilization' => $totalQuota > 0
                ? round(($stats['totalEnrollments'] / $totalQuota) * 100, 1)
                : 0,
        ];

        $courseStats = Course::withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->limit(10)
            ->get();

        $courseChartLabels = $courseStats->pluck('name')->values();
        $courseChartValues = $courseStats->pluck('enrollments_count')->values();

        $trendLabels = collect();
        $trendValues = collect();
        $rawTrend = Enrollment::select(
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as ym"),
            DB::raw('COUNT(*) as total')
        )
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('ym')
            ->pluck('total', 'ym');

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $ym = $month->format('Y-m');
            $trendLabels->push($month->translatedFormat('M Y'));
            $trendValues->push((int) ($rawTrend[$ym] ?? 0));
        }

        return view('admin.dashboard', compact(
            'user',
            'stats',
            'recentEnrollments',
            'analytics',
            'courseChartLabels',
            'courseChartValues',
            'trendLabels',
            'trendValues'
        ));
    }

    public function operator(Request $request): View
    {
        $user = $request->user();
        abort_unless($user?->isOperator(), 403);

        $stats = [
            'totalCourses' => Course::count(),
            'openCourses' => Course::where('status', 'open')->count(),
            'closedCourses' => Course::where('status', 'closed')->count(),
            'draftCourses' => Course::where('status', 'draft')->count(),
            'totalParticipants' => Participant::count(),
            'totalEnrollments' => Enrollment::count(),
        ];

        $recentEnrollments = Enrollment::with(['participant', 'course'])
            ->latest()
            ->limit(5)
            ->get();

        return view('operator.dashboard', compact('user', 'stats', 'recentEnrollments'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->session()->has('user')) {
            return redirect()->route('login');
        }

<<<<<<< HEAD
        $stats = [
            ['icon' => '📖', 'value' => '24',  'label' => 'Total Course'],
            ['icon' => '👥', 'value' => '156', 'label' => 'Total Participant'],
            ['icon' => '📋', 'value' => '89',  'label' => 'Enrollment Aktif'],
            ['icon' => '✅', 'value' => '98%', 'label' => 'Tingkat Kehadiran'],
        ];
=======
        if ($user->isOperator()) {
            return redirect()->route('operator.dashboard');
        }

        $participant = Participant::where('email', $user->email)->first();
        $myEnrollments = $participant
            ? Enrollment::with('course')
                ->where('participant_id', $participant->id)
                ->latest()
                ->get()
            : collect();
>>>>>>> 2583089 (uas-pertemuan-15)

        $activities = [
            ['icon' => '+',  'text' => 'Course baru "Pemrograman Web" ditambahkan',              'time' => '2 jam yang lalu'],
            ['icon' => '👥', 'text' => '15 mahasiswa baru enrolled ke course "Basis Data"', 'time' => '5 jam yang lalu'],
        ];

        return view('dashboard', compact('stats', 'activities'));
    }
<<<<<<< HEAD
}
=======

    public function admin()
    {
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalRegularUsers = User::where('role', 'user')->count();
        $totalCourses = Course::count();
        $openCourses = Course::where('status', 'open')->count();
        $totalParticipants = Participant::count();
        $totalEnrollments = Enrollment::count();

        $recentUsers = User::latest()->take(5)->get();
        $recentEnrollments = Enrollment::with(['participant', 'course'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAdmins',
            'totalRegularUsers',
            'totalCourses',
            'openCourses',
            'totalParticipants',
            'totalEnrollments',
            'recentUsers',
            'recentEnrollments'
        ));
    }

    public function operator()
    {
        $totalCourses = Course::count();
        $openCourses = Course::where('status', 'open')->count();
        $totalParticipants = Participant::count();
        $totalEnrollments = Enrollment::count();

        $recentCourses = Course::latest()->take(5)->get();
        $recentEnrollments = Enrollment::with(['participant', 'course'])->latest()->take(5)->get();

        return view('operator.dashboard', compact(
            'totalCourses',
            'openCourses',
            'totalParticipants',
            'totalEnrollments',
            'recentCourses',
            'recentEnrollments'
        ));
    }
}
>>>>>>> 2583089 (uas-pertemuan-15)

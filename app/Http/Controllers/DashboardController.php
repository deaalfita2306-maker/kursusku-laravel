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

        $stats = [
            ['icon' => '📖', 'value' => '24',  'label' => 'Total Course'],
            ['icon' => '👥', 'value' => '156', 'label' => 'Total Participant'],
            ['icon' => '📋', 'value' => '89',  'label' => 'Enrollment Aktif'],
            ['icon' => '✅', 'value' => '98%', 'label' => 'Tingkat Kehadiran'],
        ];

        $activities = [
            ['icon' => '+',  'text' => 'Course baru "Pemrograman Web" ditambahkan',              'time' => '2 jam yang lalu'],
            ['icon' => '👥', 'text' => '15 mahasiswa baru enrolled ke course "Basis Data"', 'time' => '5 jam yang lalu'],
        ];

        return view('dashboard', compact('stats', 'activities'));
    }
}
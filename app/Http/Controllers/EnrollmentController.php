<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->session()->has('user')) {
            return redirect()->route('login');
        }

        $dates = ['24 Nov 2026','23 Nov 2026','22 Nov 2026','21 Nov 2026','20 Nov 2026','19 Nov 2026','18 Nov 2026'];
        $enrollments = [];

        for ($i = 1; $i <= 7; $i++) {
            $enrollments[] = [
                'course' => "Course {$i}",
                'detail' => "Mahasiswa {$i} enrolled pada {$dates[$i - 1]}",
                'status' => 'Aktif',
            ];
        }

        return view('enrollment', compact('enrollments'));
    }
}
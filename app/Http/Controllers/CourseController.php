<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->session()->has('user')) {
            return redirect()->route('login');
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
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->session()->has('user')) {
            return redirect()->route('login');
        }

        $letters = ['A','B','C','D','E','F','G','H','I','J'];
        $participants = [];

        for ($i = 1; $i <= 10; $i++) {
            $participants[] = [
                'no'     => $i,
                'initial'=> $letters[$i - 1],
                'name'   => "Mahasiswa {$i}",
                'email'  => "mahasiswa{$i}@kurusku.test",
                'role'   => 'Mahasiswa',
                'status' => 'Aktif',
            ];
        }

        return view('participant', compact('participants'));
    }
}
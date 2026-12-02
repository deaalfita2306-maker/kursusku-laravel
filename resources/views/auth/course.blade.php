@extends('layouts.app')
@section('title', 'Course - KurusKu')

@section('content')
    <div class="mb-8">
        <div class="text-xs font-bold tracking-[3px] text-brand-600 uppercase mb-2">Course Management</div>
        <h1 class="text-3xl font-bold text-gray-900">Daftar Course</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola semua course dan materi pembelajaran.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($courses as $course)
            <div class="bg-white border border-brand-100 rounded-xl overflow-hidden hover:shadow-lg hover:shadow-brand-100/50 transition">
                <div class="h-36 bg-gradient-to-br from-brand-400 via-brand-500 to-brand-600 flex items-center justify-center">
                    <span class="text-5xl opacity-60">📖</span>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-gray-900 mb-2">{{ $course['name'] }}</h3>
                    <p class="text-[13px] text-gray-500 leading-relaxed mb-4">{{ $course['description'] }}</p>
                    <div class="flex justify-between items-center text-[13px]">
                        <span class="text-gray-400">{{ $course['participants'] }} Peserta</span>
                        <a href="#" class="text-brand-700 font-semibold no-underline hover:underline">Lihat Detail →</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
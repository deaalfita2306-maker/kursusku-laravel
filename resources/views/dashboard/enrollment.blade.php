@extends('layouts.app')
@section('title', 'Enrollment - KurusKu')

@section('content')
    <div class="mb-8">
        <div class="text-xs font-bold tracking-[3px] text-brand-600 uppercase mb-2">Enrollment Management</div>
        <h1 class="text-3xl font-bold text-gray-900">Daftar Enrollment</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola pendaftaran peserta ke course.</p>
    </div>

    <div class="space-y-4">
        @foreach ($enrollments as $e)
            <div class="bg-white border border-brand-100 rounded-xl p-5 flex items-center gap-4 hover:shadow-md transition">
                <div class="w-10 h-10 bg-brand-50 rounded-lg flex items-center justify-center text-lg flex-shrink-0">📖</div>
                <div class="flex-1">
                    <div class="font-bold text-gray-900">{{ $e['course'] }}</div>
                    <div class="text-xs text-gray-400 mt-0.5">{{ $e['detail'] }}</div>
                </div>
                <span class="bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">{{ $e['status'] }}</span>
                <a href="#" class="text-brand-700 text-sm font-semibold no-underline hover:underline">Detail →</a>
            </div>
        @endforeach
    </div>
@endsection
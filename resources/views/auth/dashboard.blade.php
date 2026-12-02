@extends('layouts.app')
@section('title', 'Dashboard - KurusKu')

@section('content')
    <div class="mb-8">
        <div class="text-xs font-bold tracking-[3px] text-brand-600 uppercase mb-2">Dashboard</div>
        <h1 class="text-3xl font-bold text-gray-900">Selamat Datang, {{ session('user.name', 'Administrator KurusKu') }} 👋</h1>
        <p class="text-gray-500 text-sm mt-1">Ringkasan aktivitas pembelajaran Anda hari ini.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        @foreach ($stats as $stat)
            <div class="bg-white border border-brand-100 rounded-xl p-6 hover:shadow-lg hover:shadow-brand-100/50 transition">
                <div class="w-11 h-11 bg-brand-50 rounded-xl flex items-center justify-center text-xl mb-4">{{ $stat['icon'] }}</div>
                <div class="text-3xl font-bold text-gray-900">{{ $stat['value'] }}</div>
                <div class="text-sm text-gray-500 mt-1">{{ $stat['label'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="bg-white border border-brand-100 rounded-xl p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-5">Aktivitas Terbaru</h3>
        @foreach ($activities as $activity)
            <div class="flex items-center gap-4 p-4 bg-brand-50 rounded-xl {{ !$loop->last ? 'mb-3' : '' }}">
                <div class="w-10 h-10 bg-brand-600 text-white rounded-full flex items-center justify-center text-lg font-bold flex-shrink-0">{{ $activity['icon'] }}</div>
                <div>
                    <div class="text-sm font-semibold text-gray-800">{{ $activity['text'] }}</div>
                    <div class="text-xs text-gray-400 mt-0.5">{{ $activity['time'] }}</div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
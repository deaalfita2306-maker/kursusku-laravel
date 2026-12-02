@extends('layouts.app')
@section('title', 'Participant - KurusKu')

@section('content')
    <div class="mb-8">
        <div class="text-xs font-bold tracking-[3px] text-brand-600 uppercase mb-2">Participant Management</div>
        <h1 class="text-3xl font-bold text-gray-900">Daftar Peserta</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola semua peserta dan mahasiswa yang terdaftar.</p>
    </div>

    <div class="bg-white border border-brand-100 rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-brand-50 text-left text-brand-700 text-xs font-bold uppercase tracking-wider">
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Nama</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">Role</th>
                    <th class="px-6 py-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand-50">
                @foreach ($participants as $p)
                    <tr class="hover:bg-brand-50/50 transition">
                        <td class="px-6 py-4 text-gray-500">{{ $p['no'] }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-brand-100 text-brand-700 rounded-full flex items-center justify-center font-bold text-xs">{{ $p['initial'] }}</div>
                                <span class="font-medium text-gray-800">{{ $p['name'] }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-500">{{ $p['email'] }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $p['role'] }}</td>
                        <td class="px-6 py-4">
                            <span class="bg-brand-600 text-white text-xs font-semibold px-3 py-1 rounded-full">{{ $p['status'] }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
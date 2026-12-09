<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Course - KursusKu</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #241239; }
        .header { border-bottom: 2px solid #4B247C; padding-bottom: 10px; margin-bottom: 14px; }
        .header h1 { margin: 0 0 4px 0; font-size: 16px; color: #241239; }
        .meta { font-size: 10px; color: #654D78; }
        .filters { margin-bottom: 12px; font-size: 10px; background: #FBF9FF; padding: 6px 10px; border: 1px solid #EEE7FA; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #DDD3EA; padding: 6px 8px; text-align: left; }
        th { background-color: #4B247C; color: #FFFFFF; font-weight: bold; font-size: 10px; text-transform: uppercase; }
        tr:nth-child(even) td { background-color: #FBF9FF; }
        .text-center { text-align: center; }
        .text-nowrap { white-space: nowrap; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Data Course - KursusKu</h1>
        <div class="meta">Dicetak pada: {{ $generatedAt }} | Total Data: {{ $rows->count() }}</div>
    </div>

    @if (!empty($filters))
        <div class="filters">
            <strong>Filter Aktif:</strong>
            @foreach ($filters as $label => $value)
                {{ $label }}: {{ $value }}@if (!$loop->last) | @endif
            @endforeach
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 32px;">No</th>
                <th class="text-nowrap">Kode</th>
                <th>Nama Course</th>
                <th class="text-center">Status</th>
                <th class="text-center">Kuota</th>
                <th class="text-center">Terdaftar</th>
                <th class="text-center">Sisa Kuota</th>
                <th class="text-nowrap">Tanggal Mulai</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $index => $course)
                @php
                    $enrolled = (int) $course->enrollments_count;
                    $remaining = max(0, (int) $course->quota - $enrolled);
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-nowrap">{{ $course->code }}</td>
                    <td>{{ $course->name }}</td>
                    <td class="text-center">{{ strtoupper($course->status) }}</td>
                    <td class="text-center">{{ $course->quota }}</td>
                    <td class="text-center">{{ $enrolled }}</td>
                    <td class="text-center">{{ $remaining }}</td>
                    <td class="text-nowrap">{{ $course->start_date ? $course->start_date->format('d/m/Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data course.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

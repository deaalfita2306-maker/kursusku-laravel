<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Enrollment - KursusKu</title>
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
        <h1>Laporan Data Enrollment - KursusKu</h1>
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
                <th>Participant</th>
                <th>Email</th>
                <th>Course</th>
                <th class="text-nowrap">Start Date</th>
                <th class="text-center">Status</th>
                <th class="text-nowrap">Tanggal Daftar</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->participant?->name ?? '-' }}</td>
                    <td>{{ $item->participant?->email ?? '-' }}</td>
                    <td>{{ $item->course ? "{$item->course->code} - {$item->course->name}" : '-' }}</td>
                    <td class="text-nowrap">{{ $item->course?->start_date ? $item->course->start_date->format('d/m/Y') : '-' }}</td>
                    <td class="text-center">{{ $item->status }}</td>
                    <td class="text-nowrap">{{ $item->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data enrollment.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

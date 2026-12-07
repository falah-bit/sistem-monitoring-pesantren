@props(['status'])

@php
    $label = match ($status) {
        'AKTIF' => 'Aktif',
        'NONAKTIF' => 'Nonaktif',
        'LULUS' => 'Lulus',
        'BELUM_BAYAR' => 'Belum bayar',
        'CICILAN' => 'Cicilan',
        'LUNAS' => 'Lunas',
        default => $status,
    };

    $kelas = match ($status) {
        'AKTIF', 'LUNAS' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
        default => 'bg-gray-100 text-gray-600 ring-gray-200',
    };
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $kelas }}">
    {{ $label }}
</span>

@props(['model'])

@php
    $label = match (true) {
        ! $model->is_published => 'Draf',
        $model->published_at?->isFuture() ?? false => 'Terjadwal',
        $model->is_expired ?? false => 'Berakhir',
        default => 'Terbit',
    };
@endphp

<span @class(['whitespace-nowrap rounded-sm px-2 py-1 text-sm font-semibold', 'bg-[#dff2dd] text-daun' => $label === 'Terbit', 'bg-[#e6eae0] text-teks' => $label !== 'Terbit'])>{{ $label }}</span>

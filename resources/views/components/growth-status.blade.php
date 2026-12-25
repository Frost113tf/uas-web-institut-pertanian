@props(['status'])

@php
    $color = match ($status) {
        App\Enums\GrowthStatus::Pembibitan => 'bg-[#fbe7de] text-[#6f2f1a]',
        App\Enums\GrowthStatus::Tumbuh => 'bg-[#fcefcf] text-[#5f4300]',
        App\Enums\GrowthStatus::SiapPanen => 'bg-[#dff2dd] text-daun',
        App\Enums\GrowthStatus::SelesaiPanen => 'bg-[#e6eae0] text-teks',
    };
@endphp

<span {{ $attributes->class("inline-flex items-center gap-1 whitespace-nowrap rounded-sm px-1.5 py-1 text-sm font-semibold {$color}") }}>
    <x-icon :name="$status->value" class="size-4" />
    {{ $status->label() }}
</span>

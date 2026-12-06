@props([
    'label',
    'value',
    'icon' => 'sparkles',
    'watermark' => null,
    'tone' => 'pink',
    'subtext' => null,
    'href' => null,
    'linkLabel' => null,
])

@php
    $tones = [
        'pink' => [
            'card' => 'bg-gradient-to-br from-[#FFF0F6] to-white border-[#F6A9CA]/60',
            'iconWrap' => 'bg-[#E83287] text-white shadow-sm shadow-[#E83287]/25',
            'watermark' => 'text-[#E83287]/15',
            'sub' => 'text-[#198754]',
        ],
        'amber' => [
            'card' => 'bg-gradient-to-br from-[#FFF9EC] to-white border-[#E9A23B]/30',
            'iconWrap' => 'bg-[#E9A23B] text-white shadow-sm shadow-[#E9A23B]/25',
            'watermark' => 'text-[#E9A23B]/20',
            'sub' => 'text-[#198754]',
        ],
        'violet' => [
            'card' => 'bg-gradient-to-br from-[#F7F0FF] to-white border-purple-200/70',
            'iconWrap' => 'bg-[#9333EA] text-white shadow-sm shadow-purple-500/25',
            'watermark' => 'text-purple-400/15',
            'sub' => 'text-[#85134B]',
        ],
        'emerald' => [
            'card' => 'bg-gradient-to-br from-[#EEFBF3] to-white border-[#198754]/25',
            'iconWrap' => 'bg-[#198754] text-white shadow-sm shadow-[#198754]/25',
            'watermark' => 'text-[#198754]/15',
            'sub' => 'text-[#198754]',
        ],
        'white' => [
            'card' => 'bg-white border-[#F1E3EA]',
            'iconWrap' => 'bg-[#85134B] text-white shadow-sm shadow-[#85134B]/20',
            'watermark' => 'text-[#85134B]/10',
            'sub' => 'text-[#77717A]',
        ],
    ];
    $theme = $tones[$tone] ?? $tones['pink'];
@endphp

<div {{ $attributes->merge(['class' => "relative overflow-hidden rounded-2xl border p-5 shadow-[0_2px_12px_rgba(133,19,75,0.04)] transition hover:shadow-[0_6px_20px_rgba(133,19,75,0.08)] {$theme['card']}"]) }}>
    @if($watermark)
        <div class="pointer-events-none absolute -bottom-2 right-3 {{ $theme['watermark'] }}">
            <x-admin.icon :name="$watermark" class="h-16 w-16" />
        </div>
    @endif
    <div class="relative flex items-start gap-3.5">
        <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full {{ $theme['iconWrap'] }}">
            <x-admin.icon :name="$icon" class="h-5 w-5" />
        </div>
        <div class="min-w-0 flex-1">
            <p class="truncate text-xs font-semibold text-[#77717A]">{{ $label }}</p>
            <p class="mt-1 text-2xl font-bold tracking-tight text-[#24212A] sm:text-[26px]">{{ $value }}</p>
            @if($href && $linkLabel)
                <a href="{{ $href }}" class="mt-1.5 inline-flex items-center gap-1 text-xs font-semibold text-[#85134B] transition hover:text-[#E83287]">
                    <span>{{ $linkLabel }}</span>
                    <x-admin.icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            @elseif($subtext)
                <p class="mt-1.5 text-xs font-medium {{ $theme['sub'] }}">{{ $subtext }}</p>
            @endif
        </div>
    </div>
</div>

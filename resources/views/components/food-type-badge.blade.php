@props([
    'type' => 'veg',
    'size' => 'sm',
    'showIcon' => true,
])

@php
    $normalized = match (strtolower((string) $type)) {
        'mixed' => 'mixed',
        'non_veg', 'non-veg', 'nonveg', 'chicken', 'meat', 'fish', 'mutton' => 'non_veg',
        'egg' => 'egg',
        default => 'veg',
    };

    $config = match ($normalized) {
        'non_veg' => [
            'label' => 'NON-VEG',
            'title' => 'Non-Vegetarian',
            'classes' => 'bg-[#FEE2E2] text-[#B91C1C] border-[#B91C1C]/20',
            'dot' => 'bg-[#B91C1C]',
            'box' => 'border-[#B91C1C]',
        ],
        'egg' => [
            'label' => 'EGG',
            'title' => 'Contains Egg',
            'classes' => 'bg-[#FEF3C7] text-[#B45309] border-[#B45309]/20',
            'dot' => 'bg-[#B45309]',
            'box' => 'border-[#B45309]',
        ],
        'mixed' => [
            'label' => 'MIXED',
            'title' => 'Mixed Food Types',
            'classes' => 'bg-slate-100 text-slate-700 border-slate-300/80',
            'dot' => 'bg-slate-600',
            'box' => 'border-slate-500',
        ],
        default => [
            'label' => 'VEG',
            'title' => 'Vegetarian',
            'classes' => 'bg-[#DCFCE7] text-[#15803D] border-[#15803D]/20',
            'dot' => 'bg-[#15803D]',
            'box' => 'border-[#15803D]',
        ],
    };

    $sizeClasses = $size === 'xs'
        ? 'px-2 py-0.5 text-[10px]'
        : 'px-2.5 py-0.5 text-[11px]';
@endphp

<span
    title="{{ $config['title'] }}"
    {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full border font-bold tracking-wide leading-4 whitespace-nowrap {$sizeClasses} {$config['classes']}"]) }}
>
    @if($showIcon)
        <span class="inline-flex h-2.5 w-2.5 flex-shrink-0 items-center justify-center rounded-[2px] border {{ $config['box'] }}" aria-hidden="true">
            <span class="h-1.5 w-1.5 rounded-full {{ $config['dot'] }}"></span>
        </span>
    @endif
    <span>{{ $config['label'] }}</span>
</span>

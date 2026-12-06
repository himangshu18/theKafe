@props(['variant' => 'neutral', 'dot' => false])

@php
    $styles = match ($variant) {
        'submitted', 'pending', 'warning' => 'bg-amber-50 text-amber-700 border-amber-200/80',
        'accepted', 'confirmed', 'info' => 'bg-sky-50 text-sky-700 border-sky-200/80',
        'preparing', 'orange' => 'bg-orange-50 text-orange-700 border-orange-200/80',
        'ready', 'completed', 'active', 'paid', 'success', 'veg' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
        'cancelled', 'inactive', 'unpaid', 'danger', 'chicken' => 'bg-rose-50 text-rose-700 border-rose-200/80',
        'partial', 'egg' => 'bg-amber-50 text-amber-800 border-amber-200/80',
        'pink', 'accent', 'featured' => 'bg-[#FFF0F6] text-[#A9165F] border-[#F6A9CA]/60',
        'dine_in' => 'bg-purple-50 text-purple-700 border-purple-200/80',
        'pickup' => 'bg-pink-50 text-[#85134B] border-pink-200/80',
        'delivery' => 'bg-indigo-50 text-indigo-700 border-indigo-200/80',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold leading-5 {$styles}"]) }}>
    @if($dot)
        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
    @endif
    {{ $slot }}
</span>

@props(['name', 'class' => 'h-5 w-5'])

@php
    $stroke = 'stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" fill="none"';
@endphp

@switch($name)
    @case('layout-dashboard')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <rect width="7" height="9" x="3" y="3" rx="1.5"/>
            <rect width="7" height="5" x="14" y="3" rx="1.5"/>
            <rect width="7" height="9" x="14" y="12" rx="1.5"/>
            <rect width="7" height="5" x="3" y="16" rx="1.5"/>
        </svg>
        @break
    @case('clipboard-list')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
            <path d="M12 11h4"/><path d="M12 16h4"/>
            <path d="M8 11h.01"/><path d="M8 16h.01"/>
        </svg>
        @break
    @case('calendar')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M8 2v4"/><path d="M16 2v4"/>
            <rect width="18" height="18" x="3" y="4" rx="2"/>
            <path d="M3 10h18"/>
        </svg>
        @break
    @case('utensils')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/>
            <path d="M7 2v20"/>
            <path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/>
        </svg>
        @break
    @case('layers')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/>
            <path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/>
            <path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/>
        </svg>
        @break
    @case('sliders')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <line x1="4" x2="4" y1="21" y2="14"/><line x1="4" x2="4" y1="10" y2="3"/>
            <line x1="12" x2="12" y1="21" y2="12"/><line x1="12" x2="12" y1="8" y2="3"/>
            <line x1="20" x2="20" y1="21" y2="16"/><line x1="20" x2="20" y1="12" y2="3"/>
            <line x1="2" x2="6" y1="14" y2="14"/><line x1="10" x2="14" y1="8" y2="8"/><line x1="18" x2="22" y1="16" y2="16"/>
        </svg>
        @break
    @case('sparkles')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/>
            <path d="M5 3v4"/><path d="M19 17v4"/><path d="M3 5h4"/><path d="M17 19h4"/>
        </svg>
        @break
    @case('percent')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <line x1="19" x2="5" y1="5" y2="19"/>
            <circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>
        </svg>
        @break
    @case('star')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
        </svg>
        @break
    @case('wallet')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/>
            <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>
        </svg>
        @break
    @case('bar-chart-3')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/>
        </svg>
        @break
    @case('users')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        @break
    @case('external-link')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M15 3h6v6"/><path d="M10 14 21 3"/>
            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
        </svg>
        @break
    @case('log-out')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/>
        </svg>
        @break
    @case('bell')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
        </svg>
        @break
    @case('volume-2')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/>
            <path d="M15.54 8.46a5 5 0 0 1 0 7.07"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/>
        </svg>
        @break
    @case('volume-x')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/>
            <line x1="22" x2="16" y1="9" y2="15"/><line x1="16" x2="22" y1="9" y2="15"/>
        </svg>
        @break
    @case('menu')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/>
        </svg>
        @break
    @case('x')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
        </svg>
        @break
    @case('chevron-down')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="m6 9 6 6 6-6"/>
        </svg>
        @break
    @case('chevron-right')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="m9 18 6-6-6-6"/>
        </svg>
        @break
    @case('plus')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M5 12h14"/><path d="M12 5v14"/>
        </svg>
        @break
    @case('search')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
        </svg>
        @break
    @case('eye')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
            <circle cx="12" cy="12" r="3"/>
        </svg>
        @break
    @case('edit')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
            <path d="m15 5 4 4"/>
        </svg>
        @break
    @case('trash-2')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
            <line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/>
        </svg>
        @break
    @case('check')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M20 6 9 17l-5-5"/>
        </svg>
        @break
    @case('check-circle')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>
        </svg>
        @break
    @case('clock')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
        </svg>
        @break
    @case('flame')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>
        </svg>
        @break
    @case('x-circle')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/>
        </svg>
        @break
    @case('coffee')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M10 2v2"/><path d="M14 2v2"/><path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"/><path d="M6 2v2"/>
        </svg>
        @break
    @case('hourglass')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M5 22h14"/><path d="M5 2h14"/><path d="M17 22v-4.172a2 2 0 0 0-.586-1.414L12 12l-4.414 4.414A2 2 0 0 0 7 17.828V22"/><path d="M7 2v4.172a2 2 0 0 0 .586 1.414L12 12l4.414-4.414A2 2 0 0 0 17 6.172V2"/>
        </svg>
        @break
    @case('coins')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <circle cx="8" cy="8" r="6"/><path d="M18.09 10.37A6 6 0 1 1 10.34 18"/><path d="M7 6h1v4"/><path d="m16.71 13.88.7.71-2.82 2.82"/>
        </svg>
        @break
    @case('shopping-bag')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>
        </svg>
        @break
    @case('shopping-cart')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/>
            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
        </svg>
        @break
    @case('indian-rupee')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M6 3h12"/><path d="M6 8h12"/><path d="m6 13 8.5 8"/><path d="M6 13h3"/><path d="M9 13c6.667 0 6.667-10 0-10"/>
        </svg>
        @break
    @case('trending-up')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/>
        </svg>
        @break
    @case('download')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/>
        </svg>
        @break
    @case('grid')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/>
        </svg>
        @break
    @case('list')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <line x1="8" x2="21" y1="6" y2="6"/><line x1="8" x2="21" y1="12" y2="12"/><line x1="8" x2="21" y1="18" y2="18"/>
            <line x1="3" x2="3.01" y1="6" y2="6"/><line x1="3" x2="3.01" y1="12" y2="12"/><line x1="3" x2="3.01" y1="18" y2="18"/>
        </svg>
        @break
    @case('arrow-right')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
        </svg>
        @break
    @case('arrow-left')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>
        </svg>
        @break
    @case('receipt')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/>
            <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 17.5v-11"/>
        </svg>
        @break
    @case('banknote')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/>
        </svg>
        @break
    @case('arrow-left-right')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M8 3 4 7l4 4"/><path d="M4 7h16"/><path d="m16 21 4-4-4-4"/><path d="M20 17H4"/>
        </svg>
        @break
    @case('shield-check')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
            <path d="m9 12 2 2 4-4"/>
        </svg>
        @break
    @case('tag')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/>
            <circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/>
        </svg>
        @break
    @case('refresh-cw')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/>
            <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/>
        </svg>
        @break
    @case('store')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/>
            <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/>
            <path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/>
        </svg>
        @break
    @case('image')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/>
            <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
        </svg>
        @break
    @case('copy')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
        </svg>
        @break
    @case('phone')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
        </svg>
        @break
    @case('user')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
        </svg>
        @break
    @case('package')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
            <path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>
        </svg>
        @break
    @case('file-text')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/>
        </svg>
        @break
    @case('shopping-basket')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="m15 11-1 9"/><path d="m19 11-4-7"/><path d="M2 11h20"/><path d="m3.5 11 1.6 7.4a2 2 0 0 0 2 1.6h9.8a2 2 0 0 0 2-1.6l1.7-7.4"/><path d="M4.5 15.5h15"/><path d="m5 11 4-7"/><path d="m9 11 1 9"/>
        </svg>
        @break
    @case('drumstick')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M15.4 15.63a7.875 6 135 1 1 6.23-6.23 4.5 3.43 135 0 0-6.23 6.23"/>
            <path d="m8.29 12.71-2.6 2.6a2.5 2.5 0 1 0-1.65 4.65A2.5 2.5 0 1 0 8.7 18.3l2.59-2.59"/>
        </svg>
        @break
    @case('leaf')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
        </svg>
        @break
    @case('egg')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <path d="M12 22c6.23-.05 7.87-5.57 7.5-10-.36-4.34-3.95-9.96-7.5-10-3.55.04-7.14 5.66-7.5 10-.37 4.43 1.27 9.95 7.5 10z"/>
        </svg>
        @break
    @default
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" {!! $stroke !!}>
            <circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>
        </svg>
@endswitch

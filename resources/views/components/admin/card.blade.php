@props(['title' => null, 'subtitle' => null, 'icon' => null, 'padding' => 'p-5 sm:p-6'])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-[#F1E3EA] bg-white shadow-[0_2px_12px_rgba(133,19,75,0.04)]']) }}>
    @if($title || isset($headerActions))
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#F1E3EA] px-5 py-4 sm:px-6">
            <div class="flex items-center gap-2.5">
                @if($icon)
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#FFF0F6] text-[#85134B]">
                        <x-admin.icon :name="$icon" class="h-4 w-4" />
                    </span>
                @endif
                <div>
                    @if($title)
                        <h2 class="text-base font-bold text-[#24212A]">{{ $title }}</h2>
                    @endif
                    @if($subtitle)
                        <p class="text-xs text-[#77717A]">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>
            @isset($headerActions)
                <div class="flex flex-wrap items-center gap-2">
                    {{ $headerActions }}
                </div>
            @endisset
        </div>
    @endif
    <div class="{{ $padding }}">
        {{ $slot }}
    </div>
</div>

@props(['icon' => 'coffee', 'title' => 'Nothing here yet', 'description' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-2xl border border-dashed border-[#F1E3EA] bg-white/70 px-6 py-12 text-center']) }}>
    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FFF0F6] text-[#E83287]">
        <x-admin.icon :name="$icon" class="h-6 w-6" />
    </div>
    <h3 class="mt-3 text-sm font-bold text-[#24212A]">{{ $title }}</h3>
    @if($description)
        <p class="mt-1 max-w-sm text-xs text-[#77717A]">{{ $description }}</p>
    @endif
    @if($slot->isNotEmpty())
        <div class="mt-4">
            {{ $slot }}
        </div>
    @endif
</div>

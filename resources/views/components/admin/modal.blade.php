@props(['name', 'title' => '', 'maxWidth' => 'max-w-2xl'])

<div
    x-cloak
    x-show="{{ $name }}"
    x-transition.opacity.duration.200ms
    @keydown.escape.window="{{ $name }} = false"
    class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-[#24212A]/45 p-4 backdrop-blur-[2px]"
    role="dialog"
    aria-modal="true"
>
    <div
        @click.outside="{{ $name }} = false"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 translate-y-2"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        class="w-full {{ $maxWidth }} overflow-hidden rounded-2xl border border-[#F1E3EA] bg-white shadow-2xl"
    >
        <div class="flex items-center justify-between border-b border-[#F1E3EA] px-6 py-4">
            <h3 class="text-base font-bold text-[#24212A]">{{ $title }}</h3>
            <button type="button" @click="{{ $name }} = false" class="rounded-lg p-1.5 text-[#77717A] transition hover:bg-[#FFF5F8] hover:text-[#24212A]" aria-label="Close">
                <x-admin.icon name="x" class="h-4 w-4" />
            </button>
        </div>
        <div class="max-h-[80vh] overflow-y-auto p-6">
            {{ $slot }}
        </div>
    </div>
</div>

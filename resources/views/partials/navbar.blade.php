<header
    x-data="{
        open: false,
        theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
        toggleTheme() {
            this.theme = this.theme === 'dark' ? 'light' : 'dark';
            document.documentElement.classList.toggle('dark', this.theme === 'dark');
            document.documentElement.dataset.theme = this.theme;
            try {
                localStorage.setItem('thekafe_theme', this.theme);
            } catch (e) {}
        }
    }"
    class="sticky top-0 z-50 px-3 pt-3 sm:px-6 lg:px-8"
>
    <nav class="mx-auto flex max-w-7xl items-center justify-between rounded-full border border-[#F3DCE6] bg-white/95 px-4 py-2 shadow-[0_10px_30px_rgba(133,19,75,0.08)] backdrop-blur-md dark:border-[#E83287]/25 dark:bg-[#240615]/90 dark:shadow-[0_12px_32px_rgba(0,0,0,0.45)] sm:px-6">
        <a href="{{ route('home') }}" class="group flex items-center gap-3">
            <img
                src="{{ asset(config('kafe.logo')) }}"
                alt="{{ config('kafe.name') }} logo"
                class="h-10 w-10 rounded-full border border-[#F3DCE6] bg-white object-cover shadow-sm transition group-hover:ring-2 group-hover:ring-[#E83287]/40 dark:border-white/25 sm:h-11 sm:w-11"
            >
            <div class="hidden leading-tight sm:block">
                <span class="font-display text-lg font-bold text-[#3D1B28] transition group-hover:text-[#D6336C] dark:text-white dark:group-hover:text-[#F6A9CA]">The Kafé</span>
                <span class="block text-[10px] tracking-wide text-[#9A5A72] dark:text-[#D9A7BA]">Jakhalabandha, Assam</span>
            </div>
        </a>

        <div class="hidden flex-1 items-center justify-center gap-5 md:flex lg:gap-8">
            <a href="{{ route('home') }}" class="text-[13px] font-medium transition {{ request()->routeIs('home') ? 'border-b-2 border-[#D6336C] pb-0.5 font-semibold text-[#D6336C] dark:border-[#F6A9CA] dark:text-white' : 'text-[#5C3141] hover:text-[#D6336C] dark:text-[#E7C6D4] dark:hover:text-white' }}">Home</a>
            <a href="{{ route('about') }}" class="text-[13px] font-medium transition {{ request()->routeIs('about') ? 'border-b-2 border-[#D6336C] pb-0.5 font-semibold text-[#D6336C] dark:border-[#F6A9CA] dark:text-white' : 'text-[#5C3141] hover:text-[#D6336C] dark:text-[#E7C6D4] dark:hover:text-white' }}">About</a>
            <a href="{{ route('order.index') }}" class="text-[13px] font-medium transition {{ request()->routeIs('order.*') ? 'border-b-2 border-[#D6336C] pb-0.5 font-semibold text-[#D6336C] dark:border-[#F6A9CA] dark:text-white' : 'text-[#5C3141] hover:text-[#D6336C] dark:text-[#E7C6D4] dark:hover:text-white' }}">Menu</a>
            <a href="{{ route('home') }}#gallery" class="text-[13px] font-medium text-[#5C3141] transition hover:text-[#D6336C] dark:text-[#E7C6D4] dark:hover:text-white">Gallery</a>
            <a href="{{ route('home') }}#contact" class="text-[13px] font-medium text-[#5C3141] transition hover:text-[#D6336C] dark:text-[#E7C6D4] dark:hover:text-white">Contact</a>
        </div>

        <div class="hidden items-center gap-2.5 md:flex lg:gap-3">
            <button
                type="button"
                @click="toggleTheme()"
                :aria-label="theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'"
                :title="theme === 'dark' ? 'Light theme' : 'Dark theme'"
                class="flex h-9 w-9 items-center justify-center rounded-full border border-[#F3DCE6] bg-[#FFF5F8] text-[#85134B] transition hover:border-[#E83287] hover:bg-[#FFE4EF] dark:border-[#E83287]/35 dark:bg-[#3A0C23] dark:text-[#F6A9CA] dark:hover:bg-[#4D102F]"
            >
                <svg x-show="theme === 'light'" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                </svg>
                <svg x-show="theme === 'dark'" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41"/>
                </svg>
            </button>

            <a href="{{ route('booking.create') }}" class="flex items-center gap-2 whitespace-nowrap rounded-full bg-gradient-to-r from-[#D61E63] to-[#E83287] px-5 py-2 text-xs font-semibold text-white shadow-[0_6px_18px_rgba(214,30,99,0.35)] transition hover:opacity-95">
                <svg class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Book a Party</span>
            </a>

            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1.5 whitespace-nowrap px-2 text-xs font-semibold text-[#3D1B28] transition hover:text-[#D6336C] dark:text-white dark:hover:text-[#F6A9CA]">
                        <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                        <span>Owner</span>
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="flex items-center gap-1.5 whitespace-nowrap px-2 text-xs font-semibold text-[#3D1B28] transition hover:text-[#D6336C] dark:text-white dark:hover:text-[#F6A9CA]">
                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                    <span>Owner</span>
                </a>
            @endauth
        </div>

        <div class="flex items-center gap-2 md:hidden">
            <button
                type="button"
                @click="toggleTheme()"
                :aria-label="theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'"
                class="flex h-9 w-9 items-center justify-center rounded-full border border-[#F3DCE6] bg-[#FFF5F8] text-[#85134B] dark:border-[#E83287]/35 dark:bg-[#3A0C23] dark:text-[#F6A9CA]"
            >
                <svg x-show="theme === 'light'" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                </svg>
                <svg x-show="theme === 'dark'" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41"/>
                </svg>
            </button>

            <button type="button" class="rounded-lg p-2 text-[#5C3141] dark:text-white" @click="open = !open" aria-label="Menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </nav>

    <div x-show="open" x-cloak class="mx-auto mt-2 max-w-7xl rounded-2xl border border-[#F3DCE6] bg-white/95 px-5 py-4 shadow-xl backdrop-blur-md dark:border-[#E83287]/25 dark:bg-[#240615]/95 md:hidden">
        <div class="flex flex-col gap-3.5">
            <a href="{{ route('home') }}" class="text-sm font-medium text-[#3D1B28] dark:text-white">Home</a>
            <a href="{{ route('about') }}" class="text-sm font-medium {{ request()->routeIs('about') ? 'font-semibold text-[#D6336C] dark:text-[#F6A9CA]' : 'text-[#3D1B28] dark:text-white' }}">About</a>
            <a href="{{ route('order.index') }}" class="text-sm font-medium text-[#3D1B28] dark:text-white">Menu</a>
            <a href="{{ route('home') }}#gallery" class="text-sm font-medium text-[#3D1B28] dark:text-white">Gallery</a>
            <a href="{{ route('home') }}#contact" class="text-sm font-medium text-[#3D1B28] dark:text-white">Contact</a>
            <hr class="border-[#F3DCE6] dark:border-[#E83287]/20">
            <a href="{{ route('booking.create') }}" class="rounded-full bg-gradient-to-r from-[#D61E63] to-[#E83287] py-2.5 text-center text-sm font-semibold text-white">Book a Party</a>
            <a href="{{ route('login') }}" class="flex items-center gap-2 text-sm font-medium text-[#3D1B28] dark:text-[#F6A9CA]">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                Owner login
            </a>
        </div>
    </div>
</header>

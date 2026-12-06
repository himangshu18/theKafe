@php
    $user = auth()->user();
    $isMenuRoute = request()->routeIs('admin.menu.*', 'admin.categories.*');
    $isPromoRoute = request()->routeIs('admin.combos.*', 'admin.offers.*', 'admin.specials.*');
    $isAccountingRoute = request()->routeIs('admin.accounting.*');
    $activeMenuTab = request()->query('tab');
    $activeAccountingSection = request()->query('section', 'overview');
@endphp

<div
    x-data="{
        menuOpen: {{ $isMenuRoute ? 'true' : 'false' }},
        promoOpen: {{ $isPromoRoute ? 'true' : 'false' }},
        accountingOpen: {{ $isAccountingRoute ? 'true' : 'false' }},
    }"
    class="flex h-full flex-col bg-gradient-to-b from-[#85134B] via-[#85134B] to-[#650C38] text-white"
>
    {{-- Brand Header --}}
    <div class="relative flex flex-col items-center border-b border-white/10 px-5 pb-5 pt-6">
        <button
            type="button"
            @click="sidebarOpen = false"
            class="absolute right-3 top-3 rounded-lg p-1.5 text-white/75 hover:bg-white/10 hover:text-white lg:hidden"
            aria-label="Close navigation"
        >
            <x-admin.icon name="x" class="h-5 w-5" />
        </button>

        <a href="{{ route('admin.dashboard') }}" class="group flex flex-col items-center text-center">
            <div class="relative rounded-full p-0.5 ring-2 ring-[#F6A9CA]/45 transition group-hover:ring-[#E83287]">
                <img
                    src="{{ asset(config('kafe.logo')) }}"
                    alt="{{ config('kafe.name') }}"
                    class="h-16 w-16 rounded-full bg-white object-cover shadow-md"
                >
            </div>
            <span class="mt-3 font-display text-xl font-bold tracking-tight text-white">
                {{ config('kafe.name') }}
            </span>
            <span class="mt-0.5 text-[11px] font-medium tracking-wider text-[#F6A9CA]/90">
                {{ ucfirst($user->admin_role ?? 'Owner') }} Portal
            </span>
        </a>
    </div>

    {{-- Scrollable Navigation --}}
    <nav class="flex-1 space-y-1 overflow-y-auto px-3.5 py-4 text-[13.5px] font-medium">
        <a
            href="{{ route('admin.dashboard') }}"
            class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-[#E83287] to-[#A9165F] text-white shadow-md shadow-black/15' : 'text-white/85 hover:bg-[#A9165F]/60 hover:text-white' }}"
        >
            <span class="flex items-center gap-3">
                <x-admin.icon name="layout-dashboard" class="h-[18px] w-[18px] flex-shrink-0" />
                <span>Dashboard</span>
            </span>
        </a>

        @if($user->canManageOrders())
            <a
                href="{{ route('admin.orders.index') }}"
                class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('admin.orders.*') ? 'bg-gradient-to-r from-[#E83287] to-[#A9165F] text-white shadow-md shadow-black/15' : 'text-white/85 hover:bg-[#A9165F]/60 hover:text-white' }}"
            >
                <span class="flex items-center gap-3">
                    <x-admin.icon name="clipboard-list" class="h-[18px] w-[18px] flex-shrink-0" />
                    <span>Orders</span>
                </span>
                @if(($navPendingOrdersCount ?? 0) > 0)
                    <span class="rounded-full bg-[#E83287] px-2 py-0.5 text-[11px] font-bold leading-none text-white shadow-sm">
                        {{ $navPendingOrdersCount }}
                    </span>
                @endif
            </a>
        @endif

        @if($user->canManageBookings())
            <a
                href="{{ route('admin.bookings.index') }}"
                class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('admin.bookings.*') ? 'bg-gradient-to-r from-[#E83287] to-[#A9165F] text-white shadow-md shadow-black/15' : 'text-white/85 hover:bg-[#A9165F]/60 hover:text-white' }}"
            >
                <span class="flex items-center gap-3">
                    <x-admin.icon name="calendar" class="h-[18px] w-[18px] flex-shrink-0" />
                    <span>Bookings</span>
                </span>
                @if(($navPendingBookingsCount ?? 0) > 0)
                    <span class="rounded-full bg-white/20 px-2 py-0.5 text-[11px] font-bold leading-none text-white">
                        {{ $navPendingBookingsCount }}
                    </span>
                @endif
            </a>
        @endif

        @if($user->canManageMenu())
            {{-- Menu Management --}}
            <div class="pt-1">
                <button
                    type="button"
                    @click="menuOpen = !menuOpen"
                    class="flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left transition {{ $isMenuRoute ? 'bg-[#A9165F]/80 text-white' : 'text-white/85 hover:bg-[#A9165F]/60 hover:text-white' }}"
                >
                    <span class="flex items-center gap-3">
                        <x-admin.icon name="utensils" class="h-[18px] w-[18px] flex-shrink-0" />
                        <span>Menu Management</span>
                    </span>
                    <x-admin.icon name="chevron-down" class="h-4 w-4 transition-transform duration-200" x-bind:class="menuOpen ? 'rotate-180' : ''" />
                </button>

                <div x-show="menuOpen" x-transition.duration.150ms class="mt-1 space-y-0.5 pl-4">
                    <a
                        href="{{ route('admin.menu.index') }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[13px] transition {{ request()->routeIs('admin.menu.index') && !in_array($activeMenuTab, ['variations', 'addons'], true) ? 'bg-gradient-to-r from-[#E83287] to-[#A9165F] font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('admin.menu.index') && !in_array($activeMenuTab, ['variations', 'addons'], true) ? 'bg-white' : 'bg-[#F6A9CA]/70' }}"></span>
                        <span>Menu Items</span>
                    </a>
                    <a
                        href="{{ route('admin.categories.index') }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[13px] transition {{ request()->routeIs('admin.categories.*') ? 'bg-gradient-to-r from-[#E83287] to-[#A9165F] font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('admin.categories.*') ? 'bg-white' : 'bg-[#F6A9CA]/70' }}"></span>
                        <span>Categories</span>
                    </a>
                    <a
                        href="{{ route('admin.menu.index', ['tab' => 'variations']) }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[13px] transition {{ (request()->routeIs('admin.menu.index') && $activeMenuTab === 'variations') || request()->routeIs('admin.menu.customize.*') ? 'bg-gradient-to-r from-[#E83287] to-[#A9165F] font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="h-1.5 w-1.5 rounded-full {{ (request()->routeIs('admin.menu.index') && $activeMenuTab === 'variations') || request()->routeIs('admin.menu.customize.*') ? 'bg-white' : 'bg-[#F6A9CA]/70' }}"></span>
                        <span>Variations</span>
                    </a>
                    <a
                        href="{{ route('admin.menu.index', ['tab' => 'addons']) }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[13px] transition {{ request()->routeIs('admin.menu.index') && $activeMenuTab === 'addons' ? 'bg-gradient-to-r from-[#E83287] to-[#A9165F] font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('admin.menu.index') && $activeMenuTab === 'addons' ? 'bg-white' : 'bg-[#F6A9CA]/70' }}"></span>
                        <span>Add-ons</span>
                    </a>
                </div>
            </div>

            {{-- Combos & Offers --}}
            <div class="pt-0.5">
                <button
                    type="button"
                    @click="promoOpen = !promoOpen"
                    class="flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left transition {{ $isPromoRoute ? 'bg-[#A9165F]/80 text-white' : 'text-white/85 hover:bg-[#A9165F]/60 hover:text-white' }}"
                >
                    <span class="flex items-center gap-3">
                        <x-admin.icon name="sparkles" class="h-[18px] w-[18px] flex-shrink-0" />
                        <span>Combos &amp; Offers</span>
                    </span>
                    <x-admin.icon name="chevron-down" class="h-4 w-4 transition-transform duration-200" x-bind:class="promoOpen ? 'rotate-180' : ''" />
                </button>

                <div x-show="promoOpen" x-transition.duration.150ms class="mt-1 space-y-0.5 pl-4">
                    <a
                        href="{{ route('admin.combos.index') }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[13px] transition {{ request()->routeIs('admin.combos.*') ? 'bg-gradient-to-r from-[#E83287] to-[#A9165F] font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('admin.combos.*') ? 'bg-white' : 'bg-[#F6A9CA]/70' }}"></span>
                        <span>Combos</span>
                    </a>
                    <a
                        href="{{ route('admin.offers.index') }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[13px] transition {{ request()->routeIs('admin.offers.*') ? 'bg-gradient-to-r from-[#E83287] to-[#A9165F] font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('admin.offers.*') ? 'bg-white' : 'bg-[#F6A9CA]/70' }}"></span>
                        <span>Discounts</span>
                    </a>
                    <a
                        href="{{ route('admin.specials.index') }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[13px] transition {{ request()->routeIs('admin.specials.*') ? 'bg-gradient-to-r from-[#E83287] to-[#A9165F] font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('admin.specials.*') ? 'bg-white' : 'bg-[#F6A9CA]/70' }}"></span>
                        <span>Today’s Specials</span>
                    </a>
                </div>
            </div>

            <a
                href="{{ route('admin.gallery.index') }}"
                class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('admin.gallery.*') ? 'bg-gradient-to-r from-[#E83287] to-[#A9165F] text-white shadow-md shadow-black/15' : 'text-white/85 hover:bg-[#A9165F]/60 hover:text-white' }}"
            >
                <x-admin.icon name="image" class="h-[18px] w-[18px] flex-shrink-0" />
                <span>Café Gallery</span>
            </a>
        @endif

        @if($user->canViewAccounting())
            {{-- Accounting --}}
            <div class="pt-0.5">
                <button
                    type="button"
                    @click="accountingOpen = !accountingOpen"
                    class="flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left transition {{ $isAccountingRoute ? 'bg-[#A9165F]/80 text-white' : 'text-white/85 hover:bg-[#A9165F]/60 hover:text-white' }}"
                >
                    <span class="flex items-center gap-3">
                        <x-admin.icon name="wallet" class="h-[18px] w-[18px] flex-shrink-0" />
                        <span>Accounting</span>
                    </span>
                    <x-admin.icon name="chevron-down" class="h-4 w-4 transition-transform duration-200" x-bind:class="accountingOpen ? 'rotate-180' : ''" />
                </button>

                <div x-show="accountingOpen" x-transition.duration.150ms class="mt-1 space-y-0.5 pl-4">
                    @foreach([
                        'overview' => 'Sales Overview',
                        'expenses' => 'Expenses',
                        'cash' => 'Cash Management',
                        'transactions' => 'Transactions',
                        'reports' => 'Financial Reports',
                    ] as $sectionKey => $sectionLabel)
                        <a
                            href="{{ route('admin.accounting.index', ['section' => $sectionKey]) }}"
                            class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[13px] transition {{ $isAccountingRoute && $activeAccountingSection === $sectionKey ? 'bg-gradient-to-r from-[#E83287] to-[#A9165F] font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
                        >
                            <span class="h-1.5 w-1.5 rounded-full {{ $isAccountingRoute && $activeAccountingSection === $sectionKey ? 'bg-white' : 'bg-[#F6A9CA]/70' }}"></span>
                            <span>{{ $sectionLabel }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        @if($user->hasAdminRole('owner'))
            <a
                href="{{ route('admin.staff.index') }}"
                class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('admin.staff.*') ? 'bg-gradient-to-r from-[#E83287] to-[#A9165F] text-white shadow-md shadow-black/15' : 'text-white/85 hover:bg-[#A9165F]/60 hover:text-white' }}"
            >
                <x-admin.icon name="users" class="h-[18px] w-[18px] flex-shrink-0" />
                <span>Staff Access</span>
            </a>
        @endif
    </nav>

    {{-- Bottom Links --}}
    <div class="border-t border-white/10 px-3.5 py-3.5 text-[13.5px] font-medium">
        <a
            href="{{ route('home') }}"
            class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-white/85 transition hover:bg-[#A9165F]/60 hover:text-white"
        >
            <x-admin.icon name="external-link" class="h-[18px] w-[18px] flex-shrink-0" />
            <span>View Website</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" class="mt-0.5">
            @csrf
            <button
                type="submit"
                class="flex w-full items-center gap-3 rounded-xl px-3.5 py-2.5 text-left text-white/85 transition hover:bg-rose-500/25 hover:text-white"
            >
                <x-admin.icon name="log-out" class="h-[18px] w-[18px] flex-shrink-0" />
                <span>Log Out</span>
            </button>
        </form>
    </div>
</div>

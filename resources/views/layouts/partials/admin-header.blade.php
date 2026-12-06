@php
    $user = auth()->user();
    $hour = (int) now()->format('G');
    $greeting = $hour < 12 ? 'Good Morning!' : ($hour < 17 ? 'Good Afternoon!' : 'Good Evening!');
    $isDashboard = request()->routeIs('admin.dashboard');
    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->join('') ?: 'A';
@endphp

<header class="sticky top-0 z-20 border-b border-[#F1E3EA] bg-white/95 backdrop-blur-sm">
    <div class="flex items-center justify-between gap-3 px-4 py-3.5 sm:px-6 lg:px-8">
        {{-- Left: Hamburger + Title / Breadcrumb --}}
        <div class="flex min-w-0 items-center gap-3">
            <button
                type="button"
                @click="sidebarOpen = true"
                class="inline-flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl border border-[#F1E3EA] bg-white text-[#24212A] transition hover:bg-[#FFF5F8] lg:hidden"
                aria-label="Open menu"
            >
                <x-admin.icon name="menu" class="h-5 w-5" />
            </button>

            <div class="min-w-0">
                @if($isDashboard)
                    <h1 class="truncate text-lg font-bold tracking-tight text-[#24212A] sm:text-xl">
                        {{ $greeting }} <span aria-hidden="true">👋</span>
                    </h1>
                    <p class="truncate text-xs text-[#77717A]">
                        Here’s what’s happening at {{ config('kafe.name') }} today.
                    </p>
                @else
                    <div class="flex items-center gap-1.5 text-[11px] font-medium text-[#77717A]">
                        <a href="{{ route('admin.dashboard') }}" class="transition hover:text-[#85134B]">Admin</a>
                        <span>/</span>
                        @hasSection('breadcrumb')
                            @yield('breadcrumb')
                        @else
                            <span class="truncate text-[#85134B]">@yield('heading', 'Dashboard')</span>
                        @endif
                    </div>
                    <h1 class="truncate text-lg font-bold tracking-tight text-[#24212A] sm:text-xl">
                        @yield('heading', 'Dashboard')
                    </h1>
                @endif
            </div>
        </div>

        {{-- Right: Connection Status, Unacknowledged Orders, Date, Sound Controls, Bell, Profile --}}
        <div class="flex items-center gap-2 sm:gap-2.5">
            {{-- Live Stream Indicator --}}
            <div
                class="hidden items-center gap-1.5 rounded-full border border-[#F1E3EA] bg-white px-2.5 py-1 text-[11px] font-semibold xl:inline-flex"
                :title="connectionMode === 'realtime' ? 'Real-time SSE connected' : (connectionMode === 'polling' ? 'Fallback polling active' : 'Offline — reconnecting...')"
            >
                <span
                    class="h-2 w-2 rounded-full"
                    :class="connectionMode === 'realtime' ? 'bg-[#198754]' : (connectionMode === 'polling' ? 'bg-[#E9A23B]' : 'bg-[#DC3545]')"
                ></span>
                <span class="text-[#77717A]" x-text="connectionMode === 'realtime' ? 'Live' : (connectionMode === 'polling' ? 'Sync' : 'Offline')">Live</span>
            </div>

            {{-- Unacknowledged Order Alert Trigger --}}
            <button
                type="button"
                x-cloak
                x-show="unacknowledgedOrders.length > 0"
                @click="alertMinimized = false"
                class="inline-flex h-9 items-center gap-1.5 rounded-full border border-[#E83287] bg-gradient-to-r from-[#E83287] to-[#A9165F] px-3 text-xs font-bold text-white shadow-sm transition hover:opacity-95"
                title="View unacknowledged incoming orders"
            >
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-white opacity-80"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-white"></span>
                </span>
                <span x-text="unacknowledgedOrders.length"></span>
                <span class="hidden md:inline">Unacknowledged</span>
            </button>

            <div class="hidden items-center gap-2 rounded-full border border-[#F1E3EA] bg-[#FFF5F8] px-3.5 py-1.5 text-xs font-semibold text-[#24212A] 2xl:inline-flex">
                <x-admin.icon name="calendar" class="h-3.5 w-3.5 text-[#85134B]" />
                <span>{{ now()->format('D, d M Y') }}</span>
            </div>

            {{-- Sound Status & Settings Dropdown --}}
            <div class="relative" x-data="{ soundMenuOpen: false }">
                <button
                    type="button"
                    @click="if (soundEnabled && soundNeedsActivation) { activateSound(); } else { soundMenuOpen = !soundMenuOpen; }"
                    :title="soundEnabled ? (soundNeedsActivation ? 'Click to enable notification sound' : 'Sound alerts active — click for settings') : 'Sound alerts muted — click for settings'"
                    class="inline-flex h-9 items-center gap-1.5 rounded-full border px-3 text-xs font-semibold transition"
                    :class="!soundEnabled
                        ? 'border-[#F1E3EA] bg-white text-[#77717A] hover:bg-[#FFF5F8]'
                        : (soundNeedsActivation
                            ? 'border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100'
                            : 'border-[#F6A9CA] bg-[#FFF0F6] text-[#85134B] hover:bg-[#FFE4EF]')"
                >
                    <span x-show="soundEnabled && !soundNeedsActivation"><x-admin.icon name="volume-2" class="h-4 w-4 text-[#E83287]" /></span>
                    <span x-show="soundEnabled && soundNeedsActivation" x-cloak><x-admin.icon name="volume-2" class="h-4 w-4 text-amber-600" /></span>
                    <span x-show="!soundEnabled" x-cloak><x-admin.icon name="volume-x" class="h-4 w-4" /></span>
                    <span
                        class="hidden sm:inline"
                        x-text="!soundEnabled ? 'Sound Off' : (soundNeedsActivation ? 'Enable Sound' : 'Sound On')"
                    >Sound On</span>
                </button>

                <div
                    x-cloak
                    x-show="soundMenuOpen"
                    @click.outside="soundMenuOpen = false"
                    x-transition.origin.top.right
                    class="absolute right-0 mt-2 w-72 overflow-hidden rounded-2xl border border-[#F1E3EA] bg-white p-4 shadow-xl"
                >
                    <div class="flex items-center justify-between border-b border-[#F1E3EA] pb-3">
                        <div>
                            <p class="text-xs font-bold text-[#24212A]">Alert Sound Settings</p>
                            <p class="text-[11px] text-[#77717A]" x-text="soundNeedsActivation ? 'Activation required by browser' : (soundEnabled ? 'Playback verified & ready' : 'Alerts muted')"></p>
                        </div>
                        <button
                            type="button"
                            @click="toggleSound()"
                            class="rounded-full px-3 py-1 text-xs font-bold transition"
                            :class="soundEnabled ? 'bg-[#85134B] text-white' : 'border border-[#F1E3EA] bg-[#FFF5F8] text-[#77717A]'"
                            x-text="soundEnabled ? 'ON' : 'OFF'"
                        ></button>
                    </div>

                    <div class="mt-3 space-y-3">
                        <div>
                            <div class="mb-1 flex items-center justify-between text-xs">
                                <span class="font-semibold text-[#24212A]">Volume</span>
                                <span class="font-bold text-[#85134B]" x-text="`${Math.round(soundVolume * 100)}%`"></span>
                            </div>
                            <input
                                type="range"
                                min="0.1"
                                max="1"
                                step="0.05"
                                x-model.number="soundVolume"
                                @change="savePreferences()"
                                class="h-1.5 w-full cursor-pointer accent-[#E83287]"
                            >
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#24212A]">Repeat Unacknowledged Alert</label>
                            <select x-model.number="repeatIntervalSeconds" @change="savePreferences(); syncRepeatTimer();" class="admin-select py-1.5 text-xs">
                                <option value="5">Every 5 seconds</option>
                                <option value="8">Every 8 seconds</option>
                                <option value="12">Every 12 seconds</option>
                                <option value="20">Every 20 seconds</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-between gap-2 pt-1">
                            <button type="button" @click="testSound()" class="admin-btn-primary flex-1 py-2 text-xs">
                                <x-admin.icon name="volume-2" class="h-3.5 w-3.5" />
                                <span>Test Sound</span>
                            </button>
                            <button
                                type="button"
                                @click="requestBrowserPermission()"
                                class="admin-btn-secondary py-2 text-xs"
                                :title="browserPermission === 'granted' ? 'Browser tab alerts active' : 'Enable browser tab notifications'"
                            >
                                <span x-text="browserPermission === 'granted' ? 'Tab Alerts On' : 'Tab Alerts'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Notifications Bell Dropdown --}}
            <div class="relative" x-data="{ notifOpen: false }">
                <button
                    type="button"
                    @click="notifOpen = !notifOpen"
                    class="relative inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#F1E3EA] bg-white text-[#24212A] transition hover:border-[#F6A9CA] hover:bg-[#FFF5F8]"
                    aria-label="Notifications"
                >
                    <x-admin.icon name="bell" class="h-[18px] w-[18px]" />
                    <span
                        x-cloak
                        x-show="unreadCount > 0"
                        x-text="unreadCount > 99 ? '99+' : unreadCount"
                        class="absolute -right-1 -top-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-[#E83287] px-1 text-[10px] font-bold text-white ring-2 ring-white"
                    ></span>
                </button>

                <div
                    x-cloak
                    x-show="notifOpen"
                    @click.outside="notifOpen = false"
                    x-transition.origin.top.right
                    class="absolute right-0 mt-2 w-80 overflow-hidden rounded-2xl border border-[#F1E3EA] bg-white shadow-xl sm:w-96"
                >
                    <div class="flex items-center justify-between border-b border-[#F1E3EA] px-4 py-3">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-[#24212A]">Notifications</span>
                            <span
                                x-show="unreadCount > 0"
                                x-text="unreadCount + ' unread'"
                                class="rounded-full bg-[#FFF0F6] px-2 py-0.5 text-[11px] font-semibold text-[#E83287]"
                            ></span>
                        </div>
                        <button
                            type="button"
                            x-show="unreadCount > 0"
                            @click="markAllRead()"
                            class="text-xs font-semibold text-[#85134B] hover:text-[#E83287]"
                        >
                            Mark all read
                        </button>
                    </div>

                    <div class="max-h-80 divide-y divide-[#F1E3EA] overflow-y-auto">
                        <template x-if="recentItems.length === 0">
                            <div class="px-4 py-8 text-center text-xs text-[#77717A]">
                                No notifications yet. New orders and bookings will appear here.
                            </div>
                        </template>
                        <template x-for="item in recentItems" :key="item.id">
                            <div
                                class="flex items-start gap-3 px-4 py-3 transition hover:bg-[#FFF5F8]/70"
                                :class="item.is_read ? 'opacity-70' : 'bg-[#FFF5F8]/40'"
                            >
                                <span
                                    class="mt-1 h-2 w-2 flex-shrink-0 rounded-full"
                                    :class="item.requires_acknowledgement && !item.is_acknowledged ? 'bg-[#E83287] animate-pulse' : (item.is_read ? 'bg-[#F1E3EA]' : 'bg-[#85134B]')"
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <a :href="item.url" class="truncate text-xs font-bold text-[#24212A] hover:text-[#85134B]" x-text="item.title"></a>
                                        <span x-show="item.requires_acknowledgement && !item.is_acknowledged" class="rounded-full bg-[#FFF0F6] px-1.5 py-0.5 text-[10px] font-bold text-[#E83287]">Ack</span>
                                    </div>
                                    <p class="mt-0.5 text-xs text-[#77717A]" x-text="item.message"></p>
                                    <div class="mt-1.5 flex items-center justify-between gap-2">
                                        <span class="text-[11px] text-[#77717A]/80" x-text="item.human_time"></span>
                                        <div class="flex items-center gap-2">
                                            <button
                                                type="button"
                                                x-show="item.requires_acknowledgement && !item.is_acknowledged"
                                                @click="acknowledgeOrder(item.id)"
                                                class="text-[11px] font-bold text-[#E83287] hover:underline"
                                            >
                                                Acknowledge
                                            </button>
                                            <button
                                                type="button"
                                                x-show="!item.is_read"
                                                @click="markRead(item.id)"
                                                class="text-[11px] font-semibold text-[#85134B] hover:underline"
                                            >
                                                Mark read
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="border-t border-[#F1E3EA] bg-[#FFF5F8]/50 px-4 py-2.5 text-center">
                        <a href="{{ route('admin.notifications.index') }}" class="text-xs font-semibold text-[#85134B] hover:text-[#E83287]">
                            Open Notification Centre →
                        </a>
                    </div>
                </div>
            </div>

            {{-- Admin Profile Dropdown --}}
            <div class="relative" x-data="{ profileOpen: false }">
                <button
                    type="button"
                    @click="profileOpen = !profileOpen"
                    class="flex items-center gap-2.5 rounded-full border border-[#F1E3EA] bg-white py-1 pl-1 pr-2.5 transition hover:border-[#F6A9CA] hover:bg-[#FFF5F8]"
                >
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-[#85134B] to-[#E83287] text-xs font-bold text-white">
                        {{ $initials }}
                    </span>
                    <span class="hidden text-left leading-tight sm:block">
                        <span class="block max-w-[110px] truncate text-xs font-bold text-[#24212A]">{{ $user->name }}</span>
                        <span class="block text-[10px] font-medium capitalize text-[#77717A]">{{ $user->admin_role ?? 'Owner' }}</span>
                    </span>
                    <x-admin.icon name="chevron-down" class="hidden h-3.5 w-3.5 text-[#77717A] sm:block" />
                </button>

                <div
                    x-cloak
                    x-show="profileOpen"
                    @click.outside="profileOpen = false"
                    x-transition.origin.top.right
                    class="absolute right-0 mt-2 w-52 overflow-hidden rounded-2xl border border-[#F1E3EA] bg-white py-1.5 shadow-xl"
                >
                    <div class="border-b border-[#F1E3EA] px-4 py-2.5 sm:hidden">
                        <p class="truncate text-xs font-bold text-[#24212A]">{{ $user->name }}</p>
                        <p class="text-[11px] capitalize text-[#77717A]">{{ $user->admin_role ?? 'Owner' }}</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-[#24212A] hover:bg-[#FFF5F8] hover:text-[#85134B]">
                        <x-admin.icon name="users" class="h-4 w-4 text-[#77717A]" />
                        <span>Account Profile</span>
                    </a>
                    <a href="{{ route('admin.notifications.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-[#24212A] hover:bg-[#FFF5F8] hover:text-[#85134B]">
                        <x-admin.icon name="bell" class="h-4 w-4 text-[#77717A]" />
                        <span>Notification Centre</span>
                    </a>
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-[#24212A] hover:bg-[#FFF5F8] hover:text-[#85134B]">
                        <x-admin.icon name="external-link" class="h-4 w-4 text-[#77717A]" />
                        <span>View Website</span>
                    </a>
                    <div class="my-1 border-t border-[#F1E3EA]"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2.5 px-4 py-2 text-left text-xs font-semibold text-[#DC3545] hover:bg-rose-50">
                            <x-admin.icon name="log-out" class="h-4 w-4" />
                            <span>Log Out</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

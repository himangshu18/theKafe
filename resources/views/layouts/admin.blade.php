<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Owner — '.config('kafe.name'))</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|playfair-display:600,700&display=swap" rel="stylesheet" />
    <link rel="icon" href="{{ asset(config('kafe.logo')) }}" type="image/jpeg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important}</style>
    @stack('head')
</head>
<body class="min-h-screen bg-[#FFF5F8] font-jakarta text-[#24212A] antialiased">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen lg:flex">
        {{-- Desktop Fixed Sidebar --}}
        <aside class="hidden lg:fixed lg:inset-y-0 lg:left-0 lg:z-30 lg:block lg:w-64">
            @include('layouts.partials.admin-sidebar')
        </aside>

        {{-- Mobile & Tablet Slide-Out Sidebar --}}
        <div
            x-cloak
            x-show="sidebarOpen"
            class="fixed inset-0 z-40 flex lg:hidden"
            role="dialog"
            aria-modal="true"
        >
            <div
                x-show="sidebarOpen"
                x-transition.opacity.duration.200ms
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-[#24212A]/50 backdrop-blur-[1px]"
            ></div>
            <aside
                x-show="sidebarOpen"
                x-transition:enter="transition ease-out duration-200 transform"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-150 transform"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="relative z-50 w-72 max-w-[85vw] flex-shrink-0 shadow-2xl"
            >
                @include('layouts.partials.admin-sidebar')
            </aside>
        </div>

        {{-- Main Content Shell --}}
        <div
            x-data="adminNotifications(@js(auth()->user()->notificationPreferences()))"
            x-init="startPolling()"
            class="flex min-h-screen flex-1 flex-col lg:pl-64"
        >
            @include('layouts.partials.admin-header')

            {{-- Browser Autoplay Activation Prompt Banner --}}
            <div
                x-cloak
                x-show="soundEnabled && soundNeedsActivation"
                class="border-b border-amber-200 bg-amber-50/90 px-4 py-2.5 sm:px-6 lg:px-8"
            >
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-amber-900">
                    <div class="flex items-center gap-2">
                        <x-admin.icon name="volume-2" class="h-4 w-4 text-amber-700" />
                        <span class="font-semibold">Notification sound requires one click to activate in this browser tab.</span>
                    </div>
                    <button
                        type="button"
                        @click="activateSound()"
                        class="rounded-lg bg-amber-600 px-3 py-1 font-bold text-white transition hover:bg-amber-700"
                    >
                        Enable notification sound
                    </button>
                </div>
            </div>

            <main class="flex-1 px-4 py-5 sm:px-6 lg:px-8 lg:py-6">
                @if (session('success'))
                    <div
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        class="mb-5 flex items-center justify-between gap-3 rounded-2xl border border-[#198754]/25 bg-[#EEFBF3] px-4 py-3 text-sm font-medium text-[#198754]"
                    >
                        <div class="flex items-center gap-2.5">
                            <x-admin.icon name="check-circle" class="h-4 w-4 flex-shrink-0" />
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" @click="show = false" class="rounded-lg p-1 hover:bg-[#198754]/10" aria-label="Dismiss">
                            <x-admin.icon name="x" class="h-4 w-4" />
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 flex items-center gap-2.5 rounded-2xl border border-[#DC3545]/25 bg-rose-50 px-4 py-3 text-sm font-medium text-[#DC3545]">
                        <x-admin.icon name="x-circle" class="h-4 w-4 flex-shrink-0" />
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-2xl border border-[#DC3545]/25 bg-rose-50 px-4 py-3.5 text-sm text-[#DC3545]">
                        <p class="font-bold">Please fix the following before continuing:</p>
                        <ul class="mt-1.5 list-disc space-y-0.5 pl-5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            {{-- Persistent Incoming Order Alert Modal --}}
            @include('layouts.partials.admin-order-alert-modal')

            {{-- Live Real-Time Toast Stack --}}
            <div class="pointer-events-none fixed bottom-4 right-4 z-40 flex w-full max-w-sm flex-col gap-2 px-4 sm:px-0">
                <template x-for="toast in toasts" :key="toast.id">
                    <div
                        x-transition
                        class="pointer-events-auto flex items-start gap-3 rounded-2xl border bg-white p-4 shadow-xl"
                        :class="toast.priority === 'urgent' ? 'border-[#E83287]' : 'border-[#F6A9CA]'"
                    >
                        <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-[#FFF0F6] text-[#E83287]">
                            <x-admin.icon name="bell" class="h-4 w-4" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <a :href="toast.url" class="block text-xs font-bold text-[#24212A] hover:text-[#85134B]" x-text="toast.title"></a>
                            <p class="mt-0.5 text-xs text-[#77717A]" x-text="toast.message"></p>
                        </div>
                        <button type="button" @click="dismissToast(toast.id)" class="rounded-lg p-1 text-[#77717A] hover:bg-[#FFF5F8]">
                            <x-admin.icon name="x" class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <script>
        function adminNotifications(initialPrefs = {}) {
            return {
                unreadCount: 0,
                unacknowledgedOrders: [],
                acknowledgingIds: [],
                copiedOrderRef: null,
                alertIndex: 0,
                alertMinimized: false,
                seenIds: new Set(),
                latestId: 0,
                recentItems: [],
                toasts: [],
                initialized: false,
                connectionMode: 'polling',
                eventSource: null,
                fallbackTimer: null,
                reconnectTimer: null,
                repeatTimer: null,
                soundEnabled: true,
                soundVolume: Number(initialPrefs.sound_volume ?? 0.85),
                repeatIntervalSeconds: Number(initialPrefs.repeat_interval_seconds ?? 8),
                browserNotificationsEnabled: Boolean(initialPrefs.browser_notifications_enabled ?? false),
                browserPermission: (typeof Notification !== 'undefined') ? Notification.permission : 'unsupported',
                audioContext: null,
                soundNeedsActivation: false,
                pendingSoundEvent: null,

                get activeAlert() {
                    if (this.unacknowledgedOrders.length === 0) return null;
                    const idx = Math.min(this.alertIndex, this.unacknowledgedOrders.length - 1);
                    return this.unacknowledgedOrders[idx] ?? null;
                },

                startPolling() {
                    if (typeof initialPrefs.sound_enabled === 'boolean') {
                        this.soundEnabled = initialPrefs.sound_enabled;
                    }
                    this.registerServiceWorker();
                    this.probeAudioState();

                    const unlockOnGesture = () => {
                        if (!this.soundEnabled || !this.soundNeedsActivation) {
                            window.removeEventListener('pointerdown', unlockOnGesture);
                            window.removeEventListener('keydown', unlockOnGesture);
                            return;
                        }
                        this.unlockAudio(false);
                    };
                    window.addEventListener('pointerdown', unlockOnGesture);
                    window.addEventListener('keydown', unlockOnGesture);

                    window.addEventListener('online', () => {
                        this.connectionMode = 'polling';
                        this.poll();
                        this.connectStream();
                    });
                    window.addEventListener('offline', () => {
                        this.connectionMode = 'offline';
                        this.closeStream();
                    });

                    this.poll().then(() => this.connectStream());
                },

                registerServiceWorker() {
                    if ('serviceWorker' in navigator) {
                        navigator.serviceWorker.register('/sw-notifications.js').catch(() => {});
                    }
                },

                probeAudioState() {
                    const AudioCtx = window.AudioContext || window.webkitAudioContext;
                    if (!AudioCtx) {
                        this.soundNeedsActivation = this.soundEnabled;
                        return;
                    }
                    try {
                        this.audioContext ??= new AudioCtx();
                        this.soundNeedsActivation = this.soundEnabled && this.audioContext.state !== 'running';
                    } catch (_) {
                        this.soundNeedsActivation = this.soundEnabled;
                    }
                },

                connectStream() {
                    if (typeof EventSource === 'undefined' || !navigator.onLine) {
                        this.startFallbackPolling();
                        return;
                    }
                    this.closeStream();

                    const url = new URL(@js(route('admin.notifications.stream')), window.location.origin);
                    if (this.latestId > 0) {
                        url.searchParams.set('since_id', String(this.latestId));
                    }

                    try {
                        const es = new EventSource(url.toString(), { withCredentials: true });
                        this.eventSource = es;

                        es.addEventListener('open', () => {
                            this.connectionMode = 'realtime';
                            this.stopFallbackPolling();
                        });

                        es.addEventListener('notifications', (event) => {
                            try {
                                const payload = JSON.parse(event.data);
                                this.applyPayload(payload);
                            } catch (err) {
                                console.error('Invalid SSE payload.', err);
                            }
                        });

                        es.addEventListener('error', () => {
                            this.closeStream();
                            this.connectionMode = navigator.onLine ? 'polling' : 'offline';
                            this.startFallbackPolling();
                            if (navigator.onLine && !this.reconnectTimer) {
                                this.reconnectTimer = window.setTimeout(() => {
                                    this.reconnectTimer = null;
                                    this.poll().then(() => this.connectStream());
                                }, 12000);
                            }
                        });
                    } catch (_) {
                        this.startFallbackPolling();
                    }
                },

                closeStream() {
                    if (this.eventSource) {
                        this.eventSource.close();
                        this.eventSource = null;
                    }
                },

                startFallbackPolling() {
                    if (this.fallbackTimer) return;
                    this.fallbackTimer = window.setInterval(() => {
                        if (navigator.onLine) this.poll();
                    }, 5000);
                },

                stopFallbackPolling() {
                    if (this.fallbackTimer) {
                        window.clearInterval(this.fallbackTimer);
                        this.fallbackTimer = null;
                    }
                },

                async poll() {
                    if (typeof navigator !== 'undefined' && navigator.onLine === false) {
                        this.connectionMode = 'offline';
                        return;
                    }
                    try {
                        const url = new URL(@js(route('admin.notifications.poll')), window.location.origin);
                        if (this.latestId > 0) {
                            url.searchParams.set('since_id', String(this.latestId));
                        }
                        const response = await fetch(url.toString(), {
                            headers: { 'Accept': 'application/json' },
                            credentials: 'same-origin',
                        });
                        if (!response.ok) {
                            console.error(`Notification polling failed with HTTP ${response.status}.`);
                            return;
                        }
                        const result = await response.json();
                        this.applyPayload(result);
                    } catch (error) {
                        console.error('Notification polling failed.', error);
                    }
                },

                applyPayload(result) {
                    const items = result.items ?? [];
                    const missed = result.missed_items ?? [];
                    const mergedNew = this.initialized
                        ? [...missed, ...items].filter((item, idx, arr) =>
                            !this.seenIds.has(item.id) && arr.findIndex(x => x.id === item.id) === idx
                        )
                        : [];

                    items.forEach(item => this.seenIds.add(item.id));
                    missed.forEach(item => this.seenIds.add(item.id));
                    if (result.latest_id && result.latest_id > this.latestId) {
                        this.latestId = result.latest_id;
                    }

                    this.unreadCount = result.unread_count ?? 0;
                    this.recentItems = result.recent_items ?? items;

                    const incomingAlerts = result.unacknowledged_orders ?? [];
                    const prevAlertCount = this.unacknowledgedOrders.length;
                    this.unacknowledgedOrders = incomingAlerts;
                    if (this.alertIndex >= this.unacknowledgedOrders.length) {
                        this.alertIndex = Math.max(0, this.unacknowledgedOrders.length - 1);
                    }
                    if (incomingAlerts.length > prevAlertCount) {
                        this.alertMinimized = false;
                    }

                    this.syncRepeatTimer();

                    if (mergedNew.length > 0) {
                        mergedNew.slice(0, 3).forEach(item => {
                            this.pushToast(item);
                            this.showBrowserNotification(item);
                        });
                        window.dispatchEvent(new CustomEvent('kafe:new-notifications', { detail: mergedNew }));
                        if (this.soundEnabled) {
                            const topItem = mergedNew.find(i => i.type === 'new_order') ?? mergedNew[0];
                            this.playAlert(topItem.type);
                        }
                    } else if (!this.initialized && this.unacknowledgedOrders.length > 0 && this.soundEnabled) {
                        this.playAlert('new_order');
                    }

                    this.initialized = true;
                },

                syncRepeatTimer() {
                    if (this.unacknowledgedOrders.length > 0 && this.soundEnabled) {
                        if (!this.repeatTimer) {
                            this.repeatTimer = window.setInterval(() => {
                                if (this.unacknowledgedOrders.length > 0 && this.soundEnabled) {
                                    this.playAlert('new_order');
                                } else {
                                    this.clearRepeatTimer();
                                }
                            }, Math.max(3, this.repeatIntervalSeconds) * 1000);
                        }
                    } else {
                        this.clearRepeatTimer();
                    }
                },

                clearRepeatTimer() {
                    if (this.repeatTimer) {
                        window.clearInterval(this.repeatTimer);
                        this.repeatTimer = null;
                    }
                },

                prevAlert() {
                    if (this.alertIndex > 0) this.alertIndex--;
                },

                nextAlert() {
                    if (this.alertIndex < this.unacknowledgedOrders.length - 1) this.alertIndex++;
                },

                async copyOrderRef(ref) {
                    if (!ref) return;
                    try {
                        await navigator.clipboard.writeText(ref);
                        this.copiedOrderRef = ref;
                        window.setTimeout(() => {
                            if (this.copiedOrderRef === ref) this.copiedOrderRef = null;
                        }, 2000);
                    } catch (_) {}
                },

                isAcknowledging(notificationId) {
                    return this.acknowledgingIds.includes(notificationId);
                },

                async acknowledgeOrder(notificationId) {
                    if (this.isAcknowledging(notificationId)) return;
                    this.acknowledgingIds.push(notificationId);
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        const response = await fetch(`{{ url('/admin/notifications') }}/${notificationId}/acknowledge`, {
                            method: 'PATCH',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token ?? '',
                            },
                            credentials: 'same-origin',
                        });
                        if (response.ok) {
                            const data = await response.json();
                            this.unreadCount = data.unread_count;
                            this.unacknowledgedOrders = this.unacknowledgedOrders.filter(o => o.notification_id !== notificationId);
                            this.recentItems = this.recentItems.map(item =>
                                item.id === notificationId ? { ...item, is_acknowledged: true, is_read: true } : item
                            );
                            if (this.alertIndex >= this.unacknowledgedOrders.length) {
                                this.alertIndex = Math.max(0, this.unacknowledgedOrders.length - 1);
                            }
                            this.syncRepeatTimer();
                        }
                    } catch (error) {
                        console.error('Failed to acknowledge notification.', error);
                    } finally {
                        this.acknowledgingIds = this.acknowledgingIds.filter(id => id !== notificationId);
                    }
                },

                pushToast(item) {
                    if (this.toasts.some(t => t.id === item.id)) return;
                    this.toasts.unshift(item);
                    window.setTimeout(() => this.dismissToast(item.id), 7000);
                },

                dismissToast(id) {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                },

                async markRead(id) {
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        const response = await fetch(`{{ url('/admin/notifications') }}/${id}/read`, {
                            method: 'PATCH',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token ?? '',
                            },
                            credentials: 'same-origin',
                        });
                        if (response.ok) {
                            const data = await response.json();
                            this.unreadCount = data.unread_count;
                            this.recentItems = this.recentItems.map(item =>
                                item.id === id ? { ...item, is_read: true } : item
                            );
                        }
                    } catch (error) {
                        console.error('Failed to mark notification as read.', error);
                    }
                },

                async markAllRead() {
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        const response = await fetch(@js(route('admin.notifications.read-all')), {
                            method: 'PATCH',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token ?? '',
                            },
                            credentials: 'same-origin',
                        });
                        if (response.ok) {
                            this.unreadCount = 0;
                            this.recentItems = this.recentItems.map(item => ({ ...item, is_read: true }));
                        }
                    } catch (error) {
                        console.error('Failed to mark all notifications as read.', error);
                    }
                },

                async savePreferences() {
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        await fetch(@js(route('admin.notifications.preferences')), {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token ?? '',
                            },
                            credentials: 'same-origin',
                            body: JSON.stringify({
                                sound_enabled: this.soundEnabled,
                                sound_volume: this.soundVolume,
                                repeat_interval_seconds: this.repeatIntervalSeconds,
                                browser_notifications_enabled: this.browserNotificationsEnabled,
                            }),
                        });
                    } catch (error) {
                        console.error('Failed to save sound preferences.', error);
                    }
                },

                toggleSound() {
                    this.soundEnabled = !this.soundEnabled;
                    this.savePreferences();
                    if (!this.soundEnabled) {
                        this.pendingSoundEvent = null;
                        this.soundNeedsActivation = false;
                        this.clearRepeatTimer();
                        return;
                    }
                    this.activateSound();
                    this.syncRepeatTimer();
                },

                activateSound() {
                    this.unlockAudio(true);
                },

                testSound() {
                    if (!this.soundEnabled) {
                        this.soundEnabled = true;
                        this.savePreferences();
                    }
                    this.unlockAudio(true);
                },

                unlockAudio(playConfirmation = false) {
                    const AudioContextConstructor = window.AudioContext || window.webkitAudioContext;
                    if (!this.soundEnabled || !AudioContextConstructor) {
                        this.soundNeedsActivation = this.soundEnabled;
                        return;
                    }

                    this.audioContext ??= new AudioContextConstructor();
                    const context = this.audioContext;
                    if (context.state === 'running') {
                        this.soundNeedsActivation = false;
                        if (!this.playPendingAlert() && playConfirmation) {
                            this.playToneSequence('new_order');
                        }
                        return;
                    }

                    context.resume()
                        .then(() => {
                            if (context.state === 'running') {
                                this.soundNeedsActivation = false;
                                if (!this.playPendingAlert() && playConfirmation) {
                                    this.playToneSequence('new_order');
                                }
                            } else {
                                this.soundNeedsActivation = true;
                            }
                        })
                        .catch(() => {
                            this.soundNeedsActivation = true;
                        });
                },

                playAlert(eventType = 'new_order') {
                    const AudioContextConstructor = window.AudioContext || window.webkitAudioContext;
                    if (!AudioContextConstructor) {
                        this.soundNeedsActivation = true;
                        return;
                    }

                    this.audioContext ??= new AudioContextConstructor();
                    if (this.audioContext.state !== 'running') {
                        this.soundNeedsActivation = true;
                        this.pendingSoundEvent = eventType;
                        return;
                    }

                    this.soundNeedsActivation = false;
                    this.playToneSequence(eventType);
                },

                playPendingAlert() {
                    if (!this.soundEnabled || this.pendingSoundEvent === null) return false;

                    const eventType = this.pendingSoundEvent;
                    this.pendingSoundEvent = null;
                    this.playToneSequence(eventType);
                    return true;
                },

                playToneSequence(eventType) {
                    if (!this.soundEnabled || !this.audioContext || this.audioContext.state !== 'running') return;

                    const context = this.audioContext;
                    const profiles = {
                        new_order: [784, 988, 1175, 1319],
                        new_booking: [523, 659, 784],
                        order_cancelled: [659, 494, 392],
                        booking_cancelled: [659, 494, 392],
                        order_status_changed: [587, 880],
                        booking_status_changed: [587, 880],
                        system_alert: [740, 880],
                    };
                    const notes = Object.prototype.hasOwnProperty.call(profiles, eventType)
                        ? profiles[eventType]
                        : [880, 1047];

                    const peakGain = Math.max(0.02, Math.min(0.35, 0.22 * this.soundVolume));
                    const spacing = eventType === 'new_order' ? 0.16 : 0.2;

                    notes.forEach((frequency, index) => {
                        const startAt = context.currentTime + index * spacing;
                        const oscillator = context.createOscillator();
                        const gain = context.createGain();
                        oscillator.type = eventType === 'new_order' ? 'triangle' : 'sine';
                        oscillator.connect(gain);
                        gain.connect(context.destination);
                        oscillator.frequency.value = frequency;
                        gain.gain.setValueAtTime(0.001, startAt);
                        gain.gain.linearRampToValueAtTime(peakGain, startAt + 0.02);
                        gain.gain.exponentialRampToValueAtTime(0.001, startAt + 0.18);
                        oscillator.start(startAt);
                        oscillator.stop(startAt + 0.18);
                    });
                },

                async requestBrowserPermission() {
                    if (typeof Notification === 'undefined') return;
                    try {
                        const permission = await Notification.requestPermission();
                        this.browserPermission = permission;
                        this.browserNotificationsEnabled = permission === 'granted';
                        this.savePreferences();
                    } catch (_) {}
                },

                showBrowserNotification(item) {
                    if (typeof Notification === 'undefined' || Notification.permission !== 'granted') return;
                    if (!document.hidden && !this.browserNotificationsEnabled) return;

                    try {
                        const notif = new Notification(item.title, {
                            body: item.message,
                            tag: `kafe-notif-${item.id}`,
                            icon: @js(asset(config('kafe.logo'))),
                        });
                        notif.onclick = () => {
                            window.focus();
                            if (item.url) window.location.href = item.url;
                            notif.close();
                        };
                    } catch (_) {}
                },
            };
        }
    </script>
    @stack('scripts')
</body>
</html>

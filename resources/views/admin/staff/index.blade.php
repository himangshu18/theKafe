@extends('layouts.admin')

@section('heading', 'Staff Access & Roles')

@section('content')
@php
    $rolePermissions = [
        'owner' => ['label' => 'Owner', 'badge' => 'pink', 'access' => 'Full system access, staff management, accounting, menu, orders & bookings'],
        'manager' => ['label' => 'Manager', 'badge' => 'info', 'access' => 'Menu, categories, combos, offers, specials, orders, bookings & accounting'],
        'cashier' => ['label' => 'Cashier', 'badge' => 'warning', 'access' => 'Order queue, offline payment collection & party bookings'],
        'kitchen' => ['label' => 'Kitchen', 'badge' => 'orange', 'access' => 'Order queue & kitchen status progression'],
        'accountant' => ['label' => 'Accountant', 'badge' => 'success', 'access' => 'Accounting, cash sessions, expenses & financial reports'],
    ];
@endphp

<div x-data="{ createModalOpen: {{ $errors->any() ? 'true' : 'false' }} }" class="space-y-6">
    {{-- Header Action --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-[#77717A]">Manage portal accounts and module-level role permissions for The Kafé team.</p>
        <button type="button" @click="createModalOpen = true" class="admin-btn-accent">
            <x-admin.icon name="plus" class="h-4 w-4" />
            <span>Add Staff Account</span>
        </button>
    </div>

    {{-- Role Matrix Overview --}}
    <x-admin.card title="Role Access Matrix" icon="shield-check">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            @foreach($rolePermissions as $roleKey => $meta)
                <div class="rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/50 p-3.5">
                    <x-admin.badge :variant="$meta['badge']">{{ $meta['label'] }}</x-admin.badge>
                    <p class="mt-2 text-xs leading-relaxed text-[#77717A]">{{ $meta['access'] }}</p>
                </div>
            @endforeach
        </div>
    </x-admin.card>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Staff Directory --}}
        <div class="lg:col-span-7">
            <x-admin.card title="Active Portal Staff ({{ $staff->count() }})" icon="users" padding="p-0">
                <div class="divide-y divide-[#F1E3EA]">
                    @foreach($staff as $user)
                        @php
                            $meta = $rolePermissions[$user->admin_role] ?? ['label' => ucfirst($user->admin_role), 'badge' => 'neutral'];
                        @endphp
                        <div class="flex flex-wrap items-center justify-between gap-4 px-5 py-4 transition hover:bg-[#FFF5F8]/40">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#85134B] to-[#E83287] text-xs font-bold text-white">
                                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                </span>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="text-sm font-bold text-[#24212A]">{{ $user->name }}</p>
                                        <x-admin.badge :variant="$meta['badge']">{{ $meta['label'] }}</x-admin.badge>
                                    </div>
                                    <p class="text-xs text-[#77717A]">{{ $user->email }}</p>
                                </div>
                            </div>

                            @if($user->admin_role !== 'owner' && $user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.staff.update', $user) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="admin_role" class="admin-select py-1.5 text-xs">
                                        @foreach(['manager', 'cashier', 'kitchen', 'accountant', 'customer'] as $role)
                                            <option value="{{ $role }}" @selected($role === $user->admin_role)>
                                                {{ $role === 'customer' ? 'Revoke Admin Access' : ucfirst($role) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="admin-btn-secondary py-1.5 text-xs">Save</button>
                                </form>
                            @else
                                <span class="text-xs font-semibold text-[#77717A]">Protected</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </x-admin.card>
        </div>

        {{-- Recent Staff Activity History --}}
        <div class="lg:col-span-5">
            <x-admin.card title="Recent Staff Activity" icon="clock" padding="p-0">
                @if($recentActivity->isEmpty())
                    <div class="p-6 text-center text-xs text-[#77717A]">Order status updates by staff members will appear here.</div>
                @else
                    <div class="divide-y divide-[#F1E3EA]">
                        @foreach($recentActivity as $entry)
                            <div class="px-5 py-3.5 text-xs">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-[#24212A]">{{ $entry->user?->name ?? 'System' }}</span>
                                    <span class="text-[#77717A]">{{ $entry->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="mt-1 text-[#77717A]">
                                    Moved order
                                    @if($entry->order)
                                        <a href="{{ route('admin.orders.show', $entry->order) }}" class="font-semibold text-[#85134B] hover:underline">{{ $entry->order->public_ref }}</a>
                                    @endif
                                    to <span class="font-semibold capitalize text-[#24212A]">{{ str_replace('_', ' ', $entry->new_status) }}</span>
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-admin.card>
        </div>
    </div>

    {{-- Create Staff Account Modal --}}
    <x-admin.modal name="createModalOpen" title="Create Staff Account" maxWidth="max-w-lg">
        <p class="mb-4 text-xs text-[#77717A]">Share the initial password securely with the staff member. Public registration remains disabled.</p>
        <form method="POST" action="{{ route('admin.staff.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="admin-label">Full Name</label>
                <input name="name" required maxlength="120" value="{{ old('name') }}" placeholder="e.g., Riya Sharma" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Email Address</label>
                <input name="email" type="email" required maxlength="255" value="{{ old('email') }}" placeholder="riya@thekafe.com" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Assigned Role</label>
                <select name="admin_role" required class="admin-select">
                    @foreach(['manager', 'cashier', 'kitchen', 'accountant'] as $role)
                        <option value="{{ $role }}" @selected(old('admin_role') === $role)>{{ ucfirst($role) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Initial Password (12+ characters)</label>
                <input name="password" type="password" required minlength="12" placeholder="Minimum 12 characters" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Confirm Password</label>
                <input name="password_confirmation" type="password" required minlength="12" placeholder="Re-enter password" class="admin-input">
            </div>
            <div class="flex justify-end gap-2 border-t border-[#F1E3EA] pt-4">
                <button type="button" @click="createModalOpen = false" class="admin-btn-secondary">Cancel</button>
                <button type="submit" class="admin-btn-accent">Create Account</button>
            </div>
        </form>
    </x-admin.modal>
</div>
@endsection

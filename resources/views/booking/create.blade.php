@extends('layouts.kafe')

@section('title', 'Book a Party — '.config('kafe.name'))

@section('content')
<div class="mx-auto max-w-2xl px-4 py-12 sm:px-6 lg:px-8">
    <h1 class="section-title">Book a celebration</h1>
    <p class="mt-2 text-kafe-700">Birthdays, anniversaries, or a quiet family dinner — send your request and the café team will follow up.</p>

    @if ($errors->any())
        <div class="mt-6 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('booking.store') }}"
        x-data="{
            customerPhone: @js(preg_replace('/\D+/', '', (string) old('customer_phone', ''))),
            phoneTouched: false,
            phoneSubmitted: false,
            get isPhoneValid() {
                return /^[6-9]\d{9}$/.test(this.customerPhone);
            },
            normalizePhone() {
                let digits = String(this.customerPhone || '').replace(/\D+/g, '');
                if (digits.length > 10 && digits.startsWith('91') && /^[6-9]/.test(digits.slice(2))) {
                    digits = digits.slice(2);
                } else if (digits.length > 10 && digits.startsWith('0') && /^[6-9]/.test(digits.slice(1))) {
                    digits = digits.slice(1);
                }
                this.customerPhone = digits.slice(0, 10);
            }
        }"
        @submit="phoneSubmitted = true; normalizePhone(); if (!isPhoneValid) { $event.preventDefault(); }"
        class="mt-8 space-y-5 rounded-2xl border border-kafe-200 bg-white p-6 shadow-sm"
    >
        @csrf

        <div>
            <label class="block text-sm font-medium text-kafe-800">Your name</label>
            <input type="text" name="customer_name" value="{{ old('customer_name') }}" required class="mt-1 w-full rounded-lg border-kafe-200 focus:border-kafe-500 focus:ring-kafe-500">
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-kafe-800">Mobile number (India)</label>
                <div class="mt-1 flex items-center">
                    <span class="inline-flex h-[42px] items-center rounded-l-lg border border-r-0 border-kafe-200 bg-kafe-50 px-3 text-sm font-semibold text-kafe-700">+91</span>
                    <input
                        type="tel"
                        inputmode="numeric"
                        name="customer_phone"
                        x-model="customerPhone"
                        @input="normalizePhone()"
                        @blur="phoneTouched = true"
                        required
                        minlength="10"
                        maxlength="10"
                        pattern="[6-9][0-9]{9}"
                        title="Enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9"
                        placeholder="10-digit mobile"
                        class="w-full rounded-r-lg border-kafe-200 focus:border-kafe-500 focus:ring-kafe-500"
                    >
                </div>
                <p x-show="(phoneTouched || phoneSubmitted) && !isPhoneValid" x-cloak class="mt-1 text-xs font-medium text-red-600">
                    Enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9.
                </p>
                @error('customer_phone')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-kafe-800">Email (optional)</label>
                <input type="email" name="customer_email" value="{{ old('customer_email') }}" class="mt-1 w-full rounded-lg border-kafe-200 focus:border-kafe-500 focus:ring-kafe-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-kafe-800">Occasion</label>
            <select name="party_type" required class="mt-1 w-full rounded-lg border-kafe-200 focus:border-kafe-500 focus:ring-kafe-500">
                @foreach($partyTypes as $value => $label)
                    <option value="{{ $value }}" @selected(old('party_type') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-kafe-800">Date</label>
                <input type="date" name="event_date" value="{{ old('event_date') }}" min="{{ now()->format('Y-m-d') }}" required class="mt-1 w-full rounded-lg border-kafe-200 focus:border-kafe-500 focus:ring-kafe-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-kafe-800">Preferred time</label>
                <select name="event_time" required class="mt-1 w-full rounded-lg border-kafe-200 focus:border-kafe-500 focus:ring-kafe-500">
                    @foreach($timeSlots as $value => $label)
                        <option value="{{ $value }}" @selected(old('event_time') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-kafe-800">Number of guests</label>
            <input type="number" name="guest_count" value="{{ old('guest_count', 10) }}" min="1" max="200" required class="mt-1 w-full rounded-lg border-kafe-200 focus:border-kafe-500 focus:ring-kafe-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-kafe-800">Special requests</label>
            <textarea name="message" rows="3" class="mt-1 w-full rounded-lg border-kafe-200 focus:border-kafe-500 focus:ring-kafe-500" placeholder="Cake, décor, menu preferences…">{{ old('message') }}</textarea>
        </div>

        <button type="submit" class="btn-primary w-full">Submit booking request</button>
    </form>
</div>
@endsection

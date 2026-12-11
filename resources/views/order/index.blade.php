@extends('layouts.kafe')

@section('title', 'Order — '.config('kafe.name'))

@section('content')
<div
    x-data="orderCart(
        @js($categories->map(fn ($category) => [
            'id' => $category->id,
            'name' => $category->name,
            'items' => $category->availableItems->map(fn ($item) => [
                'id' => $item->id,
                'name' => $item->name,
                'description' => $item->description,
                'food_type' => \App\Models\MenuItem::normalizeFoodType($item->food_type),
                'price' => (string) $item->price,
                'discounted_price' => $item->discounted_price,
                'special_title' => $item->special_title,
                'image' => $item->imageUrl(),
                'variations' => $item->variations->where('is_available', true)->map(fn ($variation) => [
                    'id' => $variation->id,
                    'name' => $variation->name,
                    'price' => (string) $variation->price,
                    'discounted_price' => $variation->discounted_price,
                ])->values(),
                'addonGroups' => $item->addonGroups->where('is_active', true)->map(fn ($group) => [
                    'id' => $group->id,
                    'name' => $group->name,
                    'min_select' => $group->min_select,
                    'max_select' => $group->max_select,
                    'is_required' => $group->is_required,
                    'options' => $group->options->where('is_available', true)->map(fn ($option) => [
                        'id' => $option->id,
                        'name' => $option->name,
                        'price_delta' => (string) $option->price_delta,
                    ])->values(),
                ])->values(),
            ])->values(),
        ])->values()),
        @js($combos->map(fn ($combo) => [
            'id' => $combo->id,
            'name' => $combo->name,
            'description' => $combo->description,
            'price' => (string) $combo->price,
            'food_classification' => $combo->foodTypeSummary()['classification'],
            'groups' => $combo->groups->map(fn ($group) => [
                'id' => $group->id,
                'name' => $group->name,
                'min_select' => $group->min_select,
                'max_select' => $group->max_select,
                'included_quantity' => $group->included_quantity,
                'items' => $group->eligibleItems->where('is_available', true)->map(fn ($item) => [
                    'id' => $item->id,
                    'name' => $item->name,
                    'food_type' => \App\Models\MenuItem::normalizeFoodType($item->food_type),
                    'price_adjustment' => (string) $item->pivot->price_adjustment,
                ])->values(),
            ])->values(),
        ])->values())
    )"
    class="relative isolate min-h-[calc(100vh-88px)] overflow-clip bg-[#FFF7FA] text-[#4A1C2C] transition-colors dark:bg-[#250615] dark:text-white"
>
    <div class="pointer-events-none absolute -left-28 top-32 h-72 w-72 rounded-full bg-[#F8A9C7]/30 blur-3xl dark:bg-[#B4155D]/20" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-20 bottom-[-90px] h-80 w-80 rounded-[48%] bg-[#FCE0EC]/70 blur-xl dark:bg-[#A5165A]/25" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-[1240px] px-4 pb-14 pt-8 sm:px-6 lg:px-8 lg:pb-16 lg:pt-9">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex min-w-0 items-start gap-4">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-[#E83287]/20 bg-[#FFF0F6] text-[#E83287] shadow-[0_8px_24px_rgba(232,50,135,0.12)] dark:border-[#F78DBA]/25 dark:bg-[#F08FB8]/15 dark:text-[#FF9BC5] dark:shadow-[0_10px_28px_rgba(232,50,135,0.38)]">
                    <svg class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 8V6a6 6 0 0112 0v2M3.7 8h16.6l-1.1 12H4.8L3.7 8z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="font-display text-[38px] font-bold leading-[1.05] tracking-tight text-[#4A1C2C] dark:text-white sm:text-[42px]">
                        Order for <span class="text-[#D62D73] dark:text-[#F67DAF]">Pickup</span>
                    </h1>
                    <p class="mt-2 text-sm font-medium text-[#704858] dark:text-[#E9CBD7] sm:text-[15px]">
                        Choose your items, customize your order, and submit it to the café.
                    </p>
                    <div class="mt-3 h-[3px] w-20 rounded-full bg-[#E83287]"></div>
                </div>
            </div>

            <div class="flex max-w-full gap-2.5 overflow-x-auto pb-1 lg:shrink-0" aria-label="Filter menu by dietary type">
                <button type="button" @click="foodFilter = ''" class="shrink-0 rounded-full border px-5 py-2 text-sm font-bold transition"
                    :class="foodFilter === '' ? 'border-[#E83287] bg-[#E83287] text-white shadow-[0_6px_18px_rgba(232,50,135,0.28)] dark:border-[#F05A9B] dark:bg-[#E83287] dark:shadow-[0_8px_22px_rgba(232,50,135,0.42)]' : 'border-[#E9C6D3] bg-white/80 text-[#4A1C2C] hover:border-[#E83287] dark:border-[#F05A9B]/50 dark:bg-transparent dark:text-[#F7C8DA]'">
                    All
                </button>
                <button type="button" @click="foodFilter = 'veg'" class="inline-flex shrink-0 items-center gap-1.5 rounded-full border px-4 py-2 text-sm font-bold transition"
                    :class="foodFilter === 'veg' ? 'border-[#15803D] bg-[#15803D] text-white shadow-[0_6px_16px_rgba(21,128,61,0.18)] dark:border-[#35D070]/60 dark:bg-[#15803D]/35 dark:text-[#73E39A]' : 'border-[#B7DCC4] bg-[#ECF9F0] text-[#15803D] dark:border-[#35D070]/45 dark:bg-transparent dark:text-[#73E39A]'">
                    <span aria-hidden="true">🌿</span> Veg
                </button>
                <button type="button" @click="foodFilter = 'non_veg'" class="inline-flex shrink-0 items-center gap-1.5 rounded-full border px-4 py-2 text-sm font-bold transition"
                    :class="foodFilter === 'non_veg' ? 'border-[#B91C1C] bg-[#B91C1C] text-white shadow-[0_6px_16px_rgba(185,28,28,0.18)] dark:border-[#C95B73]/60 dark:bg-[#A42C42]/35 dark:text-[#FF9CA8]' : 'border-[#F0C1C7] bg-[#FFF0F1] text-[#B91C1C] dark:border-[#B94B68]/55 dark:bg-transparent dark:text-[#FF9CAA]'">
                    <span aria-hidden="true">🍗</span> Non-Veg
                </button>
                <button type="button" @click="foodFilter = 'egg'" class="inline-flex shrink-0 items-center gap-1.5 rounded-full border px-4 py-2 text-sm font-bold transition"
                    :class="foodFilter === 'egg' ? 'border-[#B45309] bg-[#B45309] text-white shadow-[0_6px_16px_rgba(180,83,9,0.18)] dark:border-[#E3A124]/60 dark:bg-[#A56B10]/35 dark:text-[#FFD36A]' : 'border-[#EBD99A] bg-[#FFF8DD] text-[#B45309] dark:border-[#C69A35]/55 dark:bg-transparent dark:text-[#FFD36A]'">
                    <span aria-hidden="true">🥚</span> Egg
                </button>
            </div>
        </div>

        @if ($errors->any())
            <div class="mt-5 rounded-2xl bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200 dark:bg-red-950/70 dark:text-red-200 dark:ring-red-800/60">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-7 grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(360px,1fr)] xl:grid-cols-[minmax(0,760px)_minmax(360px,440px)]">
            <div class="min-w-0 space-y-7">
                <template x-for="category in categories" :key="category.id">
                    <section x-show="!foodFilter || category.items.some(i => i.food_type === foodFilter)">
                        <div class="flex items-center gap-3">
                            <svg class="h-5 w-5 shrink-0 text-[#D62D73] dark:text-[#F67DAF]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 3v8m4-8v8M7 7h4M9 11v10m6-18v8m0 0c0 2.2-1.8 4-4 4m4-4V3m0 8v10"/>
                            </svg>
                            <h2 class="font-display text-[24px] font-bold text-[#4A1C2C] dark:text-[#FFF5FA]" x-text="category.name"></h2>
                            <div class="h-px flex-1 bg-[#E83287]/25"></div>
                        </div>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <template x-for="item in category.items" :key="item.id">
                                <article x-show="!foodFilter || item.food_type === foodFilter" x-data="{ variationId: null, addonIds: [] }"
                                    class="group overflow-hidden rounded-[18px] border border-[#F1CFDD] bg-white shadow-[0_8px_22px_rgba(133,19,75,0.12)] dark:border-[#F16BA8]/45 dark:shadow-[0_10px_26px_rgba(232,50,135,0.15)]">
                                    <div class="relative h-[168px] overflow-hidden bg-[#F8DDE8] sm:h-[190px]">
                                        <template x-if="item.image">
                                            <img :src="item.image" :alt="item.name" loading="lazy" decoding="async" width="400" height="240" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.02]">
                                        </template>
                                        <template x-if="!item.image">
                                            <div class="flex h-full items-center justify-center text-[#C2186B]/40">
                                                <svg class="h-14 w-14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4"><path stroke-linecap="round" stroke-linejoin="round" d="M3 11h18M5 11l1 9h12l1-9M8 7a4 4 0 018 0"/></svg>
                                            </div>
                                        </template>
                                        <button type="button" aria-label="Add to wishlist" class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-full border border-white/60 bg-[#4A1C2C]/20 text-white shadow-sm backdrop-blur-sm">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-4.35-7-11a4 4 0 017-2.65A4 4 0 0119 10c0 6.65-7 11-7 11z"/></svg>
                                        </button>
                                    </div>

                                    <div class="px-4 pb-4 pt-3">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <h3 class="line-clamp-2 font-display text-[16px] font-bold leading-[1.25] text-[#4A1C2C]" x-text="item.name"></h3>
                                                <span x-show="item.special_title" class="mt-1 inline-flex rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-bold text-rose-700" x-text="item.special_title"></span>
                                            </div>
                                            <div class="shrink-0">
                                                <x-food-type-badge type="veg" size="xs" x-show="item.food_type === 'veg'" />
                                                <x-food-type-badge type="non_veg" size="xs" x-show="item.food_type === 'non_veg'" />
                                                <x-food-type-badge type="egg" size="xs" x-show="item.food_type === 'egg'" />
                                            </div>
                                        </div>
                                        <p x-show="item.description" class="mt-1 line-clamp-1 text-xs text-[#856476]" x-text="item.description || ''"></p>

                                        <div x-show="item.variations.length > 0" class="mt-2">
                                            <select x-model.number="variationId" class="w-full rounded-lg border-[#E7C9D5] py-1.5 text-xs text-[#4A1C2C] focus:border-[#E83287] focus:ring-[#E83287]">
                                                <option value="" x-text="`Regular · {{ config('kafe.currency') }}${Number(item.discounted_price).toFixed(2)}`"></option>
                                                <template x-for="variation in item.variations" :key="variation.id">
                                                    <option :value="variation.id" x-text="`${variation.name} · {{ config('kafe.currency') }}${Number(variation.discounted_price).toFixed(2)}`"></option>
                                                </template>
                                            </select>
                                        </div>

                                        <template x-for="group in item.addonGroups" :key="group.id">
                                            <fieldset class="mt-2">
                                                <legend class="text-[10px] font-bold text-[#704858]">
                                                    <span x-text="group.name"></span>
                                                    <span x-show="group.is_required || group.min_select > 0" class="text-red-600"> · required</span>
                                                </legend>
                                                <template x-for="option in group.options" :key="option.id">
                                                    <label class="mt-1 flex items-center gap-2 text-xs text-[#704858]">
                                                        <input type="checkbox" x-model.number="addonIds" :value="option.id" class="h-3.5 w-3.5 rounded border-[#DDAFC2] text-[#D62D73]">
                                                        <span x-text="`${option.name} (+{{ config('kafe.currency') }}${Number(option.price_delta).toFixed(2)})`"></span>
                                                    </label>
                                                </template>
                                            </fieldset>
                                        </template>

                                        <div class="mt-3 flex items-center justify-between gap-3">
                                            <span class="text-[17px] font-bold text-[#D62D73] dark:text-[#C2186B]">
                                                <span x-show="Number(item.discounted_price) < Number(item.price)" class="mr-1 text-xs font-normal text-gray-500 line-through" x-text="`{{ config('kafe.currency') }}${Number(item.price).toFixed(2)}`"></span>
                                                {{ config('kafe.currency') }}<span x-text="Number(item.discounted_price).toFixed(2)"></span>
                                            </span>
                                            <button type="button" aria-label="Add item to order" class="inline-flex h-9 items-center gap-1.5 rounded-full bg-[#E83287] px-5 text-sm font-bold text-white shadow-[0_6px_16px_rgba(232,50,135,0.28)] transition hover:bg-[#C2186B] disabled:cursor-not-allowed disabled:opacity-50"
                                                :disabled="!canAddItem(item, addonIds)" @click="addItem(item, variationId, addonIds)">
                                                <span>Add</span>
                                                <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-white/25 px-1 text-xs leading-none"
                                                    x-text="itemQuantity(item.id) || '+'"></span>
                                            </button>
                                        </div>
                                    </div>
                                </article>
                            </template>
                        </div>
                    </section>
                </template>

                <section x-show="combos.length > 0">
                    <div class="flex items-center gap-3">
                        <h2 class="font-display text-[24px] font-bold text-[#4A1C2C] dark:text-white">Combos &amp; meals</h2>
                        <div class="h-px flex-1 bg-[#E83287]/25"></div>
                    </div>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <template x-for="combo in combos" :key="combo.id">
                            <article x-show="!foodFilter || combo.food_classification === foodFilter || (combo.food_classification === 'mixed' && combo.groups.some(g => g.items.some(i => i.food_type === foodFilter)))" x-data="comboBuilder(combo.groups)"
                                class="rounded-[18px] border border-[#F1CFDD] bg-white p-4 shadow-[0_8px_22px_rgba(133,19,75,0.12)] dark:border-[#F16BA8]/45">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="font-display text-base font-bold text-[#4A1C2C]" x-text="combo.name"></h3>
                                    <div x-show="combo.food_classification" class="shrink-0">
                                        <x-food-type-badge type="veg" size="xs" x-show="combo.food_classification === 'veg'" />
                                        <x-food-type-badge type="non_veg" size="xs" x-show="combo.food_classification === 'non_veg'" />
                                        <x-food-type-badge type="egg" size="xs" x-show="combo.food_classification === 'egg'" />
                                        <x-food-type-badge type="mixed" size="xs" x-show="combo.food_classification === 'mixed'" />
                                    </div>
                                </div>
                                <p class="mt-1 text-xs text-[#856476]" x-text="combo.description || ''"></p>
                                <template x-for="group in combo.groups" :key="group.id">
                                    <fieldset class="mt-3">
                                        <legend class="text-xs font-bold text-[#704858]">
                                            <span x-text="group.name"></span>
                                            <span class="font-normal" x-text="` · choose ${group.min_select}–${group.max_select}`"></span>
                                        </legend>
                                        <template x-for="item in group.items" :key="item.id">
                                            <label class="mt-1 flex items-center gap-2 text-xs text-[#704858]">
                                                <input type="checkbox" x-model.number="selected[group.id]" :value="item.id" class="h-3.5 w-3.5 rounded border-[#DDAFC2] text-[#D62D73]">
                                                <span x-text="item.name"></span>
                                            </label>
                                        </template>
                                    </fieldset>
                                </template>
                                <div class="mt-3 flex items-center justify-between">
                                    <span class="font-bold text-[#D62D73]">{{ config('kafe.currency') }}<span x-text="Number(combo.price).toFixed(2)"></span></span>
                                    <button type="button" class="rounded-full bg-[#E83287] px-4 py-2 text-sm font-bold text-white disabled:opacity-50" :disabled="!canAdd" @click="addCombo(combo, selected)">Add +</button>
                                </div>
                            </article>
                        </template>
                    </div>
                </section>

                @if($categories->isEmpty() && $combos->isEmpty())
                    <p class="text-[#704858] dark:text-[#E9CBD7]">Menu is being updated. Please check back soon.</p>
                @endif
            </div>

            <aside class="lg:sticky lg:top-24 lg:self-start">
                <div class="relative rounded-[20px] border border-[#F1CFDD] bg-white px-5 py-5 shadow-[0_12px_32px_rgba(133,19,75,0.12)] dark:border-[#F16BA8]/20 dark:shadow-[0_14px_34px_rgba(232,50,135,0.16)] sm:px-6">
                    <div class="absolute right-5 top-4 text-[#F2A2C2]" aria-hidden="true">
                        <svg class="h-14 w-14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 8V6a6 6 0 0112 0v2M3.7 8h16.6l-1.1 12H4.8L3.7 8z"/>
                        </svg>
                    </div>
                    <div class="flex items-center gap-3 pr-16">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#E83287] text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2.2 11h9.7l2.1-7H6.2M9 20a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-display text-[21px] font-bold text-[#4A1C2C]">
                                <span class="dark:hidden">Your Cart</span>
                                <span class="hidden dark:inline">Your Order</span>
                            </h2>
                            <p class="text-xs text-[#856476]">Add your details and place your pickup order.</p>
                        </div>
                    </div>

                    <template x-if="cart.length === 0">
                        <div class="mt-4 rounded-xl border border-dashed border-[#EBD1DC] px-3 py-4 text-center text-xs text-[#856476]">
                            No items yet. Browse the menu and tap Add.
                        </div>
                    </template>

                    <ul class="mt-4 space-y-2" x-show="cart.length > 0">
                        <template x-for="line in cart" :key="line.key">
                            <li class="flex items-center gap-3 rounded-xl">
                                <div class="flex h-10 w-12 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-[#F7DDE8] text-[#C2186B]">
                                    <template x-if="line.image">
                                        <img :src="line.image" :alt="line.name" class="h-full w-full object-cover">
                                    </template>
                                    <template x-if="!line.image">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 11h18M5 11l1 9h12l1-9M8 7a4 4 0 018 0"/></svg>
                                    </template>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <span class="block truncate text-xs font-bold text-[#4A1C2C]" x-text="line.name"></span>
                                    <span x-show="line.details" class="block truncate text-[10px] text-[#856476]" x-text="line.details"></span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" aria-label="Decrease quantity" class="flex h-7 w-7 items-center justify-center rounded-full bg-[#FFF0F6] text-base font-bold text-[#C2186B]" @click="changeQty(line.key, -1)">−</button>
                                    <span class="min-w-4 text-center text-xs font-bold text-[#4A1C2C]" x-text="line.qty"></span>
                                    <button type="button" aria-label="Increase quantity" class="flex h-7 w-7 items-center justify-center rounded-full bg-[#FFF0F6] text-base font-bold text-[#C2186B]" @click="changeQty(line.key, 1)">+</button>
                                </div>
                                <span class="shrink-0 text-xs font-bold text-[#4A1C2C]">{{ config('kafe.currency') }}<span x-text="(line.price * line.qty).toFixed(2)"></span></span>
                            </li>
                        </template>
                    </ul>

                    <div class="mt-4 flex items-center justify-between rounded-xl bg-[#FFEAF3] px-4 py-3.5 text-[#4A1C2C] dark:bg-[#F8E4ED]" x-show="cart.length > 0">
                        <span class="text-sm font-bold">Total Amount</span>
                        <span class="text-[17px] font-bold text-[#C2186B]">{{ config('kafe.currency') }}<span x-text="total.toFixed(2)"></span></span>
                    </div>

                    <form method="POST" action="{{ route('order.store') }}" class="mt-4 space-y-3" @submit="prepareForm">
                        @csrf
                        <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', \Illuminate\Support\Str::random(64)) }}">
                        <div id="order-items-container"></div>
                        <div>
                            <label for="customer_name" class="mb-1.5 block text-xs font-bold text-[#4A1C2C]">Your name <span class="text-[#D62D73]">*</span></label>
                            <div class="relative">
                                <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#D62D73]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                                <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" required maxlength="120"
                                    class="h-11 w-full rounded-[10px] border-[#E4CDD7] pl-10 pr-3 text-sm text-[#4A1C2C] placeholder-[#A78A96] focus:border-[#E83287] focus:ring-[#E83287]/20"
                                    placeholder="Enter your name">
                            </div>
                        </div>
                        <div>
                            <label for="customer_phone" class="mb-1.5 block text-xs font-bold text-[#4A1C2C]">Mobile number (India) <span class="text-[#D62D73]">*</span></label>
                            <div class="flex items-center">
                                <span class="inline-flex h-11 shrink-0 items-center gap-1.5 rounded-l-[10px] border border-r-0 border-[#E4CDD7] bg-[#FFF5F8] px-2.5 text-xs font-bold text-[#C2186B]">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg>
                                    +91
                                </span>
                                <input id="customer_phone" type="tel" inputmode="numeric" name="customer_phone" x-model="customerPhone"
                                    @input="normalizePhone()" @blur="phoneTouched = true" required minlength="10" maxlength="10"
                                    pattern="[6-9][0-9]{9}" title="Enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9"
                                    class="h-11 w-full rounded-r-[10px] border-[#E4CDD7] px-3 text-sm text-[#4A1C2C] placeholder-[#A78A96] focus:border-[#E83287] focus:ring-[#E83287]/20"
                                    placeholder="10-digit mobile (e.g. 9876543210)">
                            </div>
                            <p x-show="(phoneTouched || phoneSubmitted) && !isPhoneValid" x-cloak class="mt-1 text-xs font-medium text-red-600">
                                Enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9.
                            </p>
                            @error('customer_phone')
                                <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="customer_note" class="mb-1.5 block text-xs font-bold text-[#4A1C2C]">Note (optional)</label>
                            <textarea id="customer_note" name="customer_note" rows="2" maxlength="500"
                                class="min-h-[70px] w-full rounded-[10px] border-[#E4CDD7] px-3 py-2.5 text-sm text-[#4A1C2C] placeholder-[#A78A96] focus:border-[#E83287] focus:ring-[#E83287]/20"
                                placeholder="Any special request? (e.g. less spicy, no onion, etc.)">{{ old('customer_note') }}</textarea>
                        </div>
                        <button type="submit" class="flex h-12 w-full items-center justify-center gap-2 rounded-full bg-[#E83287] text-[15px] font-bold text-white shadow-[0_8px_20px_rgba(232,50,135,0.25)] transition hover:bg-[#C2186B] disabled:cursor-not-allowed disabled:opacity-50"
                            :disabled="cart.length === 0">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M21.44 11.05l-9.19 9.19a6 6 0 01-8.49-8.49l9.19-9.19a4 4 0 015.66 5.66l-9.2 9.19a2 2 0 11-2.83-2.83l8.49-8.48-1.42-1.42-8.48 8.49a4 4 0 105.66 5.66l9.19-9.19 1.42 1.41z"/></svg>
                            Submit order
                        </button>
                        <p class="flex items-center justify-center gap-1.5 text-center text-[10px] leading-4 text-[#856476]">
                            <svg class="h-3.5 w-3.5 shrink-0 text-[#D62D73]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                            Payment is made directly at the café. No online payment is required.
                        </p>
                    </form>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function orderCart(categories, combos) {
    return {
        categories,
        combos,
        foodFilter: '',
        cart: [],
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
        },
        get total() {
            return this.cart.reduce((sum, line) => sum + line.price * line.qty, 0);
        },
        itemQuantity(itemId) {
            return this.cart
                .filter(line => line.menuItemId === itemId)
                .reduce((quantity, line) => quantity + line.qty, 0);
        },
        addItem(item, variationId, addonIds) {
            const variation = item.variations.find(candidate => Number(candidate.id) === Number(variationId));
            const addonOptions = item.addonGroups.flatMap(group => group.options).filter(option => addonIds.includes(Number(option.id)));
            const price = Number(variation?.discounted_price ?? item.discounted_price) + addonOptions.reduce((sum, option) => sum + Number(option.price_delta), 0);
            const key = `item-${item.id}-${variation?.id ?? 'base'}-${[...addonIds].sort((a, b) => a - b).join(',')}`;
            const existing = this.cart.find(line => line.key === key);
            if (existing) {
                existing.qty++;
            } else {
                this.cart.push({
                    key,
                    name: item.name + (variation ? ` · ${variation.name}` : ''),
                    price,
                    qty: 1,
                    image: item.image,
                    menuItemId: item.id,
                    variationId: variation?.id ?? null,
                    addonIds: [...addonIds],
                });
            }
        },
        canAddItem(item, addonIds) {
            return item.addonGroups.every(group => {
                const count = group.options.filter(option => addonIds.includes(Number(option.id))).length;
                const minimum = Math.max(group.min_select, group.is_required ? 1 : 0);
                return count >= minimum && count <= group.max_select;
            });
        },
        addCombo(combo, selected) {
            const selections = Object.fromEntries(Object.entries(selected).map(([groupId, itemIds]) => [groupId, [...itemIds]]));
            const selectedItems = combo.groups.flatMap(group => group.items
                .filter(item => selections[group.id]?.includes(Number(item.id)))
                .map(item => ({ item, group }))
            );
            const details = selectedItems.flatMap(selection => Array(selection.group.included_quantity).fill(selection.item.name)).join(', ');
            const price = Number(combo.price) + selectedItems.reduce(
                (sum, selection) => sum + Number(selection.item.price_adjustment) * selection.group.included_quantity,
                0
            );
            const key = `combo-${combo.id}-${JSON.stringify(selections)}`;
            const existing = this.cart.find(line => line.key === key);
            if (existing) {
                existing.qty++;
            } else {
                this.cart.push({
                    key,
                    name: combo.name,
                    details,
                    price,
                    qty: 1,
                    image: null,
                    comboId: combo.id,
                    comboSelections: selections,
                });
            }
        },
        changeQty(key, delta) {
            const line = this.cart.find(candidate => candidate.key === key);
            if (!line) return;
            line.qty += delta;
            if (line.qty <= 0) this.cart = this.cart.filter(candidate => candidate.key !== key);
        },
        prepareForm(event) {
            this.phoneSubmitted = true;
            this.normalizePhone();
            if (this.cart.length === 0 || !this.isPhoneValid) {
                event.preventDefault();
                return;
            }
            const container = document.getElementById('order-items-container');
            container.replaceChildren();
            const addInput = (name, value) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = value;
                container.appendChild(input);
            };
            this.cart.forEach((line, index) => {
                addInput(`items[${index}][quantity]`, line.qty);
                if (line.menuItemId) {
                    addInput(`items[${index}][menu_item_id]`, line.menuItemId);
                    if (line.variationId) addInput(`items[${index}][menu_variation_id]`, line.variationId);
                    line.addonIds.forEach((id, optionIndex) => addInput(`items[${index}][addon_option_ids][${optionIndex}]`, id));
                }
                if (line.comboId) {
                    addInput(`items[${index}][combo_id]`, line.comboId);
                    Object.entries(line.comboSelections).forEach(([groupId, itemIds]) => {
                        itemIds.forEach((id, itemIndex) => addInput(`items[${index}][combo_selections][${groupId}][${itemIndex}]`, id));
                    });
                }
            });
        },
    };
}

function comboBuilder(groups) {
    return {
        selected: Object.fromEntries(groups.map(group => [group.id, []])),
        get canAdd() {
            return groups.every(group => {
                const count = this.selected[group.id]?.length ?? 0;
                return count >= group.min_select && count <= group.max_select;
            });
        },
    };
}
</script>
@endpush

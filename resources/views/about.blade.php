@extends('layouts.kafe')

@section('title', 'About Us — '.config('kafe.name'))

@section('content')
    {{-- Story Hero --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-[#FFF5F8] via-[#FFF0F6] to-[#FCE4EE] py-16 lg:py-24">
        <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-[#F6A9CA]/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/4 h-72 w-72 rounded-full bg-[#E83287]/10 blur-3xl"></div>

        <div class="relative z-10 mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-[1.15fr_1fr] lg:px-8">
            <div class="max-w-xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.25em] text-[#D6336C]">Our Story · {{ config('kafe.location') }}</p>
                <h1 class="mt-4 font-display text-4xl font-bold leading-[1.12] text-[#3D1B28] sm:text-5xl lg:text-[3.5rem]">
                    Brewing joy and <span class="text-[#D6336C]">serving memories</span> every single day.
                </h1>
                <p class="mt-6 text-[15px] leading-relaxed text-kafe-900/90">
                    Born right on the <strong>Jakhalabandha Highway</strong> in Assam, <strong>The Kafé</strong> was built as a cheerful pink-hued sanctuary where highway travellers, friends, and families can slow down over steaming masala chai, freshly brewed coffee, handmade momos, stone-baked pizzas, and indulgent shakes.
                </p>
                <p class="mt-4 text-[15px] leading-relaxed text-kafe-800">
                    From our illuminated pink signage welcoming evening visitors to sunlit rose-accented window tables and warm sunburst wall sconces inside, every corner is crafted for easy conversation and comforting food made fresh to order.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('order.index') }}" class="btn-primary rounded-full !bg-[#D6336C] px-7 py-3 text-sm font-semibold text-white shadow-lg shadow-[#D6336C]/25 hover:!bg-[#bd2a5e]">
                        Explore full menu &rarr;
                    </a>
                    <a href="{{ route('booking.create') }}" class="btn-outline rounded-full !border-[1.5px] !border-[#D6336C] px-7 py-3 text-sm font-semibold !text-[#D6336C] hover:!bg-[#fff0f5]">
                        Book a celebration
                    </a>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-md lg:max-w-none">
                <div class="relative rounded-sm bg-white p-3.5 pb-5 shadow-[0_20px_50px_-14px_rgba(61,27,40,0.24)] ring-1 ring-[#F1E3EA] sm:rotate-[1.25deg] sm:p-4 sm:pb-6">
                    <span aria-hidden="true" class="pointer-events-none absolute -top-2.5 left-1/2 z-10 h-5 w-16 -translate-x-1/2 -rotate-2 rounded-[2px] bg-[#F6A9CA]/60 shadow-sm"></span>
                    <div class="aspect-[1080/961] w-full overflow-hidden rounded-[2px] bg-[#24212A]">
                        <x-responsive-picture
                            :sources="$storefrontVisual"
                            alt="The Kafé evening storefront in Jakhalabandha glowing with pink signboard and warm lanterns"
                            sizes="(max-width: 1024px) 100vw, 44vw"
                            loading="eager"
                            decoding="sync"
                            fetchpriority="high"
                            class="block h-full w-full"
                            imgClass="h-full w-full object-cover object-center"
                        />
                    </div>
                    <div class="flex items-center justify-between pt-4">
                        <p class="font-cursive text-2xl font-semibold text-[#3D1B28]">Our Jakhalabandha Home</p>
                        <span class="rounded-full bg-[#FFF0F6] px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#85134B]">Open Daily</span>
                    </div>
                </div>

                <div class="absolute -bottom-5 -left-3 z-20 hidden h-24 w-24 items-center justify-center rounded-full border-4 border-white bg-white shadow-xl sm:flex">
                    <img src="{{ asset('images/logo-pink.png') }}" alt="The Kafé emblem" width="96" height="96" class="h-full w-full rounded-full object-cover">
                </div>
            </div>
        </div>
    </section>

    {{-- Live Cafe Metrics Strip --}}
    <section class="border-y border-[#F1E3EA] bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-2 divide-y divide-[#F1E3EA] sm:grid-cols-4 sm:divide-x sm:divide-y-0">
            <div class="px-6 py-8 text-center">
                <p class="font-display text-3xl font-bold text-[#D6336C] sm:text-4xl">{{ $menuItemsCount > 0 ? $menuItemsCount : '95+' }}</p>
                <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-kafe-700">Fresh Menu Items</p>
            </div>
            <div class="px-6 py-8 text-center">
                <p class="font-display text-3xl font-bold text-[#3D1B28] sm:text-4xl">{{ $categoriesCount > 0 ? $categoriesCount : '18' }}</p>
                <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-kafe-700">Curated Categories</p>
            </div>
            <div class="px-6 py-8 text-center">
                <p class="font-display text-3xl font-bold text-[#D6336C] sm:text-4xl">{{ $combosCount > 0 ? $combosCount : '11' }}</p>
                <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-kafe-700">Value Meals &amp; Combos</p>
            </div>
            <div class="px-6 py-8 text-center">
                <p class="font-display text-3xl font-bold text-[#3D1B28] sm:text-4xl">100%</p>
                <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-kafe-700">Made to Order</p>
            </div>
        </div>
    </section>

    {{-- Warmth, Pink Decor & Friendly Hospitality --}}
    <section class="relative overflow-hidden bg-[#FFF9FB] py-20">
        <div class="mx-auto grid max-w-7xl items-center gap-14 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
            <div class="order-2 grid grid-cols-2 gap-4 sm:gap-6 lg:order-1">
                <div class="rounded-sm bg-white p-3 pb-4 shadow-[0_14px_30px_-10px_rgba(61,27,40,0.18)] ring-1 ring-[#F1E3EA] sm:-rotate-[1.5deg]">
                    <div class="aspect-[3/4] w-full overflow-hidden rounded-[2px]">
                        <x-responsive-picture
                            :sources="$neonVisual"
                            alt="Glowing neon Brewing Joy The Kafé Serving Memories sign inside the cafe beside our golden retriever"
                            sizes="(max-width: 1024px) 45vw, 260px"
                            loading="lazy"
                            class="block h-full w-full"
                            imgClass="h-full w-full object-cover object-center"
                        />
                    </div>
                    <p class="mt-3 text-center font-cursive text-xl font-semibold text-[#3D1B28]">Glowing Neon Charm</p>
                </div>
                <div class="mt-8 rounded-sm bg-white p-3 pb-4 shadow-[0_14px_30px_-10px_rgba(61,27,40,0.18)] ring-1 ring-[#F1E3EA] sm:rotate-[1.5deg]">
                    <div class="aspect-[3/4] w-full overflow-hidden rounded-[2px]">
                        <x-responsive-picture
                            :sources="$seatingVisual"
                            alt="Pink accent interior seating with wooden dining tables, white chairs, sunburst sconces, and high barstools"
                            sizes="(max-width: 1024px) 45vw, 260px"
                            loading="lazy"
                            class="block h-full w-full"
                            imgClass="h-full w-full object-cover object-center"
                        />
                    </div>
                    <p class="mt-3 text-center font-cursive text-xl font-semibold text-[#3D1B28]">Relaxed Café Seating</p>
                </div>
            </div>

            <div class="order-1 lg:order-2">
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6336C]">Atmosphere &amp; Hospitality</p>
                <h2 class="section-title mt-2">Designed for conversations, comfort &amp; celebration</h2>
                <p class="mt-5 text-[15px] leading-relaxed text-kafe-800">
                    Walk through our glass doors and you are greeted by soft blush walls, warm patterned sconces, cheerful floral touches, and our iconic neon motto: <em>Brewing Joy · Serving Memories</em>.
                </p>
                <div class="mt-8 space-y-5">
                    <div class="flex items-start gap-4 rounded-2xl border border-[#F1E3EA] bg-white p-4 shadow-sm">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FFF0F6] text-[#D6336C]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-[#3D1B28]">Warm Local Welcome</h3>
                            <p class="mt-0.5 text-xs leading-relaxed text-kafe-700">Whether you are stopping mid-journey on the highway or catching up with college friends, you never feel rushed.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 rounded-2xl border border-[#F1E3EA] bg-white p-4 shadow-sm">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FFF0F6] text-[#D6336C]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-[#3D1B28]">Clear Food Classification</h3>
                            <p class="mt-0.5 text-xs leading-relaxed text-kafe-700">Every item and combo on our menu clearly displays <strong>VEG</strong>, <strong>NON-VEG</strong>, or <strong>EGG</strong> labels so everyone orders with confidence.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 rounded-2xl border border-[#F1E3EA] bg-white p-4 shadow-sm">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FFF0F6] text-[#D6336C]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-[#3D1B28]">Tailored Celebrations</h3>
                            <p class="mt-0.5 text-xs leading-relaxed text-kafe-700">Reserve our pink-walled interior for birthdays, anniversaries, family dinners, and milestone get-togethers.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Kitchen Craft & Signature Food --}}
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6336C]">From Our Kitchen</p>
                    <h2 class="section-title mt-2">Crafted fresh for every craving</h2>
                </div>
                <a href="{{ route('order.index') }}" class="text-sm font-semibold text-[#D6336C] hover:text-[#bd2a5e]">Browse full menu &rarr;</a>
            </div>

            <div class="mt-10 grid items-center gap-10 lg:grid-cols-[1fr_1.35fr]">
                <div class="mx-auto w-full max-w-sm rounded-sm bg-white p-3.5 pb-5 shadow-[0_14px_34px_-10px_rgba(61,27,40,0.2)] ring-1 ring-[#F1E3EA] sm:-rotate-1">
                    <div class="aspect-[4/5] w-full overflow-hidden rounded-[2px]">
                        <x-responsive-picture
                            :sources="$momoVisual"
                            alt="Signature steamed momos served on a matte black plate with red chili chutney and creamy dip at The Kafé"
                            sizes="(max-width: 1024px) 100vw, 360px"
                            loading="lazy"
                            class="block h-full w-full"
                            imgClass="h-full w-full object-cover object-center"
                        />
                    </div>
                    <div class="pt-4 text-center">
                        <p class="font-cursive text-2xl font-semibold text-[#3D1B28]">Hand-Pleated Steamed Momos</p>
                        <p class="mt-1 text-xs text-kafe-700">Served piping hot with house red chili chutney &amp; signature creamy dip</p>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="rounded-2xl border border-[#F1E3EA] bg-[#FFF9FB] p-6">
                        <span class="inline-flex rounded-full bg-[#DCFCE7] px-2.5 py-0.5 text-[10px] font-bold text-[#15803D]">FAVOURITES</span>
                        <h3 class="mt-3 font-display text-xl font-bold text-[#3D1B28]">Momos &amp; Kulhad Specials</h3>
                        <p class="mt-2 text-xs leading-relaxed text-kafe-700">Delicately steamed, crispy Kurkure, and molten-cheese momos alongside our signature Melt-in Kulhad Pizza and Kulhad Maggi.</p>
                    </div>
                    <div class="rounded-2xl border border-[#F1E3EA] bg-[#FFF9FB] p-6">
                        <span class="inline-flex rounded-full bg-[#FEE2E2] px-2.5 py-0.5 text-[10px] font-bold text-[#B91C1C]">KITCHEN CLASSICS</span>
                        <h3 class="mt-3 font-display text-xl font-bold text-[#3D1B28]">Pizzas, Burgers &amp; Wraps</h3>
                        <p class="mt-2 text-xs leading-relaxed text-kafe-700">Margherita, Paneer Barbeque, and Tandoori Chicken pizzas paired with loaded fries, garlic toasties, and gourmet wraps.</p>
                    </div>
                    <div class="rounded-2xl border border-[#F1E3EA] bg-[#FFF9FB] p-6">
                        <span class="inline-flex rounded-full bg-[#FEF3C7] px-2.5 py-0.5 text-[10px] font-bold text-[#B45309]">CHILL &amp; BREW</span>
                        <h3 class="mt-3 font-display text-xl font-bold text-[#3D1B28]">Coffee, Shakes &amp; Mojitos</h3>
                        <p class="mt-2 text-xs leading-relaxed text-kafe-700">Cutting Masala Chai and Hot Chocolate through to Elite Cold Coffee, Oreo Shakes, and 12 refreshing Mojito flavours.</p>
                    </div>
                    <div class="rounded-2xl border border-[#F1E3EA] bg-[#FFF9FB] p-6">
                        <span class="inline-flex rounded-full bg-[#FFF0F6] px-2.5 py-0.5 text-[10px] font-bold text-[#85134B]">GROUP COMBOS</span>
                        <h3 class="mt-3 font-display text-xl font-bold text-[#3D1B28]">Meal Deals for Friends</h3>
                        <p class="mt-2 text-xs leading-relaxed text-kafe-700">Curated combos for two, three, or families with mix-and-match pizzas, wraps, fries, and chilled mojitos at pocket-friendly prices.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Signature Interior Corners --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-white via-[#FFF7FA]/80 to-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6336C]">Step Inside</p>
                    <h2 class="section-title mt-2">Corners our guests love</h2>
                </div>
                <a href="{{ route('home') }}#gallery" class="text-sm font-semibold text-[#D6336C] hover:text-[#bd2a5e]">Open full Polaroid gallery &rarr;</a>
            </div>

            <div class="mt-10 grid gap-8 sm:grid-cols-3">
                <article class="rounded-sm bg-white p-3.5 pb-5 shadow-[0_12px_30px_-10px_rgba(61,27,40,0.16)] ring-1 ring-[#F1E3EA]">
                    <div class="aspect-[4/5] w-full overflow-hidden rounded-[2px]">
                        <x-responsive-picture
                            :sources="$decorVisual"
                            alt="Pink brick wall and bougainvillea tree with window planter box inside The Kafé"
                            sizes="(max-width: 640px) 100vw, 33vw"
                            loading="lazy"
                            class="block h-full w-full"
                            imgClass="h-full w-full object-cover object-center"
                        />
                    </div>
                    <h3 class="mt-4 font-cursive text-2xl font-semibold text-[#3D1B28]">Pink Brick &amp; Blossoms</h3>
                    <p class="mt-1 text-xs text-kafe-700">Our signature pink wall, lit window planter box, and blooming indoor tree — a guest photo favourite.</p>
                </article>

                <article class="rounded-sm bg-white p-3.5 pb-5 shadow-[0_12px_30px_-10px_rgba(61,27,40,0.16)] ring-1 ring-[#F1E3EA]">
                    <div class="aspect-[4/5] w-full overflow-hidden rounded-[2px]">
                        <x-responsive-picture
                            :sources="$windowTableVisual"
                            alt="Wooden window table topped with pink rose flowers and sheer curtains"
                            sizes="(max-width: 640px) 100vw, 33vw"
                            loading="lazy"
                            class="block h-full w-full"
                            imgClass="h-full w-full object-cover object-center"
                        />
                    </div>
                    <h3 class="mt-4 font-cursive text-2xl font-semibold text-[#3D1B28]">Window-Side Rose Tables</h3>
                    <p class="mt-1 text-xs text-kafe-700">Warm natural wood tables accented with pastel floral vases for peaceful coffee dates and solo breaks.</p>
                </article>

                <article class="rounded-sm bg-white p-3.5 pb-5 shadow-[0_12px_30px_-10px_rgba(61,27,40,0.16)] ring-1 ring-[#F1E3EA]">
                    <div class="aspect-[4/5] w-full overflow-hidden rounded-[2px]">
                        <x-responsive-picture
                            :sources="$barCounterVisual"
                            alt="High barstool counter seating along pink wall with sunburst lights"
                            sizes="(max-width: 640px) 100vw, 33vw"
                            loading="lazy"
                            class="block h-full w-full"
                            imgClass="h-full w-full object-cover object-center"
                        />
                    </div>
                    <h3 class="mt-4 font-cursive text-2xl font-semibold text-[#3D1B28]">Warm Counter Seating</h3>
                    <p class="mt-1 text-xs text-kafe-700">High barstools beneath glowing sunburst sconces and framed café wall art for quick bites and shakes.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- Visit & CTA Banner --}}
    <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-[2rem] bg-gradient-to-r from-[#85134B] via-[#A9165F] to-[#D6336C] px-6 py-12 text-white shadow-2xl sm:px-12 lg:flex lg:items-center lg:justify-between lg:gap-10">
            <div class="max-w-2xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.25em] text-[#F6A9CA]">Visit The Kafé</p>
                <h2 class="mt-2 font-display text-3xl font-bold sm:text-4xl">Stop by in Jakhalabandha or order ahead for pickup</h2>
                <p class="mt-3 text-sm leading-relaxed text-white/90">
                    Located right along the Jakhalabandha Highway in Assam · Open daily for chai, coffee, snacks, and celebrations. Follow <a href="{{ config('kafe.instagram') }}" target="_blank" rel="noopener" class="font-semibold underline decoration-[#F6A9CA] underline-offset-4">@the_kafe_jakhalabandha</a> for seasonal specials.
                </p>
            </div>
            <div class="mt-8 flex flex-wrap gap-3 lg:mt-0 lg:shrink-0">
                <a href="{{ route('order.index') }}" class="rounded-full bg-white px-7 py-3 text-sm font-bold text-[#85134B] shadow-md transition hover:bg-[#FFF5F8]">
                    Order now
                </a>
                <a href="{{ route('booking.create') }}" class="rounded-full border border-white/40 bg-white/10 px-7 py-3 text-sm font-bold text-white backdrop-blur-sm transition hover:bg-white/20">
                    Book a party
                </a>
            </div>
        </div>
    </section>
@endsection

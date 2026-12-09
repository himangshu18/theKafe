@extends('layouts.kafe')

@section('title', config('kafe.name').' — Home')

@section('content')
    {{-- HERO SECTION (Bled cleanly underneath sticky pill header) --}}
    <section class="relative -mt-[76px] overflow-hidden bg-gradient-to-br from-[#FFF6F9] via-[#FDE6F0] to-[#F7C6DA] pt-[84px] dark:from-[#16030C] dark:via-[#290617] dark:to-[#3A0A22]">
        {{-- Ambient glowing aura --}}
        <div class="pointer-events-none absolute -left-24 top-20 h-96 w-96 rounded-full bg-white/70 blur-3xl dark:bg-[#E83287]/15"></div>
        <div class="pointer-events-none absolute bottom-10 left-1/3 h-72 w-72 rounded-full bg-[#F6A9CA]/35 blur-3xl dark:bg-[#A9165F]/20"></div>

        {{-- Shared SVG ClipPath for sweeping concave curve on desktop hero photo --}}
        <svg class="pointer-events-none absolute h-0 w-0" aria-hidden="true">
            <defs>
                <clipPath id="hero-curve-clip" clipPathUnits="objectBoundingBox">
                    <path d="M 0.24 0 C 0.02 0.28, 0.01 0.72, 0.24 1 L 1 1 L 1 0 Z" />
                </clipPath>
            </defs>
        </svg>

        {{-- Right Curved Café Interior Photo (Desktop full-bleed arched half) --}}
        <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-[55%] lg:block">
            <div class="relative h-full w-full" style="clip-path: url(#hero-curve-clip);">
                <x-responsive-picture
                    :sources="$heroVisual"
                    alt="Pink counter barstools and warm sunburst lighting inside The Kafé"
                    sizes="55vw"
                    loading="eager"
                    decoding="sync"
                    fetchpriority="high"
                    class="block h-full w-full"
                    imgClass="h-full w-full object-cover object-center"
                />
                <div class="absolute inset-0 bg-gradient-to-l from-transparent via-transparent to-[#F7C6DA]/25 dark:to-[#290617]/40"></div>
            </div>

            {{-- Luminous curve stroke hugging the left contour --}}
            <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="pointer-events-none absolute inset-0 h-full w-full" aria-hidden="true">
                <path
                    d="M 24 0 C 2 28, 1 72, 24 100"
                    fill="none"
                    class="stroke-white/85 dark:stroke-[#F6A9CA]/55"
                    stroke-width="0.7"
                    vector-effect="non-scaling-stroke"
                />
            </svg>
        </div>

        {{-- Light-mode decorative cherry blossom floral sprigs matching reference --}}
        <div class="pointer-events-none absolute left-0 top-1/3 z-10 hidden opacity-85 dark:hidden lg:block" aria-hidden="true">
            <svg class="h-36 w-20 text-[#E86D9C]" viewBox="0 0 80 140" fill="none">
                <path d="M0 110 C25 85, 30 55, 18 20" stroke="#A65E76" stroke-width="1.5" stroke-linecap="round"/>
                <circle cx="18" cy="24" r="9" fill="#F9B4CE" opacity="0.85"/><circle cx="18" cy="24" r="3" fill="#D6336C"/>
                <circle cx="32" cy="54" r="11" fill="#F6A9CA" opacity="0.9"/><circle cx="32" cy="54" r="3.5" fill="#C2186B"/>
                <circle cx="10" cy="76" r="7" fill="#FDE0EC"/><circle cx="10" cy="76" r="2.5" fill="#D6336C"/>
                <path d="M25 65 C42 60, 46 72, 30 76 Z" fill="#88A878" opacity="0.75"/>
            </svg>
        </div>

        <div class="relative z-20 mx-auto max-w-7xl px-4 pb-20 pt-10 sm:px-6 lg:px-8 lg:pb-28 lg:pt-14">
            <div class="grid items-center gap-10 lg:grid-cols-12">
                {{-- Left Typography Column --}}
                <div class="max-w-xl lg:col-span-6">
                    <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-[#9A4266] dark:text-[#E5B8C8]">
                        Brewing joy · Serving memories
                    </p>
                    <h1 class="mt-3 font-display text-5xl font-bold leading-[1.03] tracking-tight text-[#3D1B28] dark:text-white sm:text-6xl lg:text-[4.25rem]">
                        Pink-hued<br>comfort,<br>
                        <span class="text-[#C81D5D] dark:text-[#E83287]">The Kafé</span><br>
                        moments.
                    </h1>
                    <p class="mt-5 max-w-[30rem] text-[14px] leading-relaxed text-[#522838] dark:text-[#EAD0DC]">
                        Your neighbourhood stop in <strong>Jakhalabandha</strong> — masala chai, <strong>filter coffee</strong>, <strong>kachori</strong>, and <strong>homestyle thalis</strong>. Order for pickup or celebrate your next birthday with us.
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3.5">
                        <a href="{{ route('order.index') }}" class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#D81B60] to-[#B0104E] px-7 py-3 text-xs font-semibold text-white shadow-[0_10px_25px_rgba(216,27,96,0.38)] transition hover:opacity-95 dark:from-[#F43F8E] dark:to-[#C81B5D] dark:shadow-[0_10px_28px_rgba(244,63,142,0.45)] sm:text-sm">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <span>Order Now</span>
                        </a>
                        <a href="{{ route('booking.create') }}" class="inline-flex items-center gap-2 rounded-full border border-[#D81B60]/35 bg-white/85 px-7 py-3 text-xs font-semibold text-[#3D1B28] shadow-sm transition hover:bg-white dark:border-[#E83287]/45 dark:bg-[#2A0818]/75 dark:text-white dark:hover:bg-[#3A0C23] sm:text-sm">
                            <svg class="h-4 w-4 text-[#D81B60] dark:text-[#F6A9CA]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Book a Party</span>
                        </a>
                    </div>

                    {{-- 5 Feature Badges Row --}}
                    <div class="mt-10 flex flex-wrap items-center gap-4 sm:gap-6">
                        @foreach([
                            ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>', 'label' => 'Veg & Non-Veg'],
                            ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M6 13.87A4 4 0 0 1 7.41 6a5.11 5.11 0 0 1 1.05-1.54 5 5 0 0 1 7.08 0A5.11 5.11 0 0 1 16.59 6 4 4 0 0 1 18 13.87V21H6Z"/><line x1="6" y1="17" x2="18" y2="17" stroke-width="1.6"/>', 'label' => 'Freshly Prepared'],
                            ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>', 'label' => 'Homely Taste'],
                            ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>', 'label' => 'Party Bookings'],
                            ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>', 'label' => 'Local Flavours'],
                        ] as $badge)
                            <div class="flex flex-col items-center gap-1.5 text-center">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full border border-[#E6B8CA] bg-white/85 text-[#C81D5D] shadow-sm dark:border-[#E83287]/40 dark:bg-[#2C091A]/85 dark:text-[#F6A9CA]">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $badge['icon'] !!}</svg>
                                </div>
                                <span class="text-[10px] font-semibold text-[#5C3141] dark:text-[#E5C3D2]">{{ $badge['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Mobile/Tablet Framed Café Photo --}}
                <div class="lg:hidden">
                    <div class="overflow-hidden rounded-[2rem] border-4 border-white/90 shadow-2xl dark:border-[#E83287]/35">
                        <x-responsive-picture
                            :sources="$heroVisual"
                            alt="Pink counter barstools and warm sunburst lighting inside The Kafé"
                            sizes="100vw"
                            loading="eager"
                            decoding="sync"
                            fetchpriority="high"
                            class="block w-full"
                            imgClass="aspect-[4/3] h-auto w-full object-cover object-center"
                        />
                    </div>
                </div>
            </div>
        </div>

        {{-- Glowing Ribbon Wave Bottom Divider --}}
        <div class="pointer-events-none relative z-20 -mb-1 w-full overflow-hidden leading-none">
            <svg viewBox="0 0 1440 72" preserveAspectRatio="none" class="h-10 w-full sm:h-14" aria-hidden="true">
                <path
                    d="M0,48 C360,8 920,72 1440,18 L1440,72 L0,72 Z"
                    class="fill-[#FFF7FA] dark:fill-[#1D0411]"
                />
                <path
                    d="M0,48 C360,8 920,72 1440,18"
                    fill="none"
                    class="stroke-white/90 dark:stroke-[#E83287]/75"
                    stroke-width="2.5"
                />
            </svg>
        </div>
    </section>

    {{-- ROOTED IN JAKHALABANDHA --}}
    <section id="about" class="relative overflow-hidden bg-gradient-to-b from-[#FFF7FA] to-[#FDEEF4] py-16 dark:from-[#1D0411] dark:to-[#280717] lg:py-20">
        <div class="pointer-events-none absolute -right-24 top-10 h-80 w-80 rounded-full bg-[#F6A9CA]/25 blur-3xl dark:bg-[#E83287]/15"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-5">
                <h2 class="font-display text-4xl font-bold tracking-tight text-[#3D1B28] dark:text-white sm:text-[2.75rem] lg:text-[3rem] lg:leading-[1.1]">
                    Rooted in Jakhalabandha
                </h2>
                <p class="mt-5 max-w-xl text-base leading-relaxed text-[#5C3141] dark:text-[#DFC0CE] sm:text-[17px]">
                    Inspired by the vibe of <a href="{{ config('kafe.instagram') }}" target="_blank" rel="noopener" class="font-semibold text-[#C81D5D] hover:underline dark:text-[#F6A9CA]">@the_kafe_jakhalabandha</a> — earthy tones, friendly service, and café favourites for travellers and locals alike.
                </p>

                <ul class="mt-7 space-y-3.5 text-[15px] text-[#3D1B28] dark:text-[#F4DCE6] sm:text-base">
                    <li class="flex items-center gap-3.5">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#D81B60] text-white dark:bg-[#E83287]">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span>Vegetarian &amp; non-vegetarian favourites</span>
                    </li>
                    <li class="flex items-center gap-3.5">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#D81B60] text-white dark:bg-[#E83287]">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span>Party bookings for birthdays &amp; gatherings</span>
                    </li>
                    <li class="flex items-center gap-3.5">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#D81B60] text-white dark:bg-[#E83287]">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span>Direct order submission to the café</span>
                    </li>
                </ul>

                <div class="mt-8">
                    <a href="{{ route('about') }}" class="inline-flex items-center gap-2 rounded-full border border-[#D81B60]/40 bg-white px-7 py-3 text-sm font-semibold text-[#3D1B28] shadow-sm transition hover:border-[#D81B60] hover:bg-[#FFF0F6] dark:border-[#F6A9CA]/40 dark:bg-[#2F091D] dark:text-white dark:hover:bg-[#3F0D27]">
                        <span>Know More About Us</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>

            {{-- Overlapping Dual White-Framed Authentic Café Cards + Pink Doodle Hearts --}}
            <div class="relative flex items-center justify-center pt-4 lg:col-span-7 lg:justify-end">
                {{-- Floating Sketch Hearts Top-Right --}}
                <div class="pointer-events-none absolute -top-2 right-3 z-20 flex items-center gap-1.5 text-[#D81B60] dark:text-[#F6A9CA] sm:right-6" aria-hidden="true">
                    <svg class="h-8 w-8 rotate-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.5-7 10-7 10Z"/></svg>
                    <svg class="mt-3 h-5 w-5 -rotate-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.5-7 10-7 10Z"/></svg>
                </div>

                <div class="relative flex w-full max-w-2xl items-center justify-center sm:justify-end">
                    {{-- Primary Neon Logo & Golden Retriever Card --}}
                    <div class="relative z-10 w-[60%] -rotate-2 overflow-hidden rounded-2xl border-[5px] border-white bg-white shadow-[0_22px_48px_-12px_rgba(61,27,40,0.3)] dark:border-[#F8DCE7]/90">
                        <x-responsive-picture
                            :sources="$aboutNeonVisual"
                            alt="Glowing neon Brewing Joy The Kafé Serving Memories emblem wall beside our golden retriever"
                            sizes="(max-width: 640px) 58vw, 400px"
                            loading="lazy"
                            class="block w-full"
                            imgClass="aspect-[4/3.6] h-auto w-full object-cover object-center"
                        />
                    </div>

                    {{-- Overlapping Pink Brick Window Card --}}
                    <div class="relative z-20 -ml-10 mt-8 w-[48%] rotate-3 overflow-hidden rounded-2xl border-[5px] border-white bg-white shadow-[0_22px_48px_-12px_rgba(61,27,40,0.32)] dark:border-[#F8DCE7]/90">
                        <x-responsive-picture
                            :sources="$aboutDecorVisual"
                            alt="Signature pink brick wall and lit flower window box inside The Kafé"
                            sizes="(max-width: 640px) 46vw, 320px"
                            loading="lazy"
                            class="block w-full"
                            imgClass="aspect-[4/4.3] h-auto w-full object-cover object-center"
                        />
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- GUEST FAVOURITES (6-COLUMN ROW) --}}
    @if($featuredItems->isNotEmpty())
        <section class="relative overflow-hidden bg-gradient-to-b from-[#FDEEF4] via-[#FFF6F9] to-[#FFF6F9] py-16 dark:from-[#280717] dark:via-[#210513] dark:to-[#1B0410]">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-[10.5px] font-bold uppercase tracking-[0.22em] text-[#9A4266] dark:text-[#D9A7BA]">
                            Our Signature Picks
                        </p>
                        <h2 class="mt-1 font-display text-3xl font-bold tracking-tight text-[#3D1B28] dark:text-white sm:text-4xl">
                            Guest Favourites
                        </h2>
                    </div>
                    <a href="{{ route('order.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#C81D5D] transition hover:text-[#9A1044] dark:text-[#F6A9CA] dark:hover:text-white">
                        <span>View Full Menu</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-3.5 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6">
                    @foreach($featuredItems as $item)
                        @php
                            $foodType = $item->normalizedFoodType();
                        @endphp
                        <article class="flex flex-col justify-between rounded-2xl border border-[#F3DCE6] bg-white p-2.5 shadow-[0_8px_22px_rgba(133,19,75,0.06)] transition hover:-translate-y-1 hover:shadow-lg dark:border-[#E83287]/25 dark:bg-[#2C091B]/95 dark:shadow-[0_12px_28px_rgba(0,0,0,0.45)]">
                            <div>
                                @if($item->image_path)
                                    <div class="aspect-[4/3] w-full overflow-hidden rounded-xl bg-[#FFF0F6] dark:bg-[#1A040F]">
                                        <x-responsive-picture
                                            :sources="$item->pictureSources()"
                                            :alt="$item->name"
                                            sizes="(max-width: 640px) 100vw, (max-width: 1024px) 33vw, 18vw"
                                            loading="lazy"
                                            class="block h-full w-full"
                                            imgClass="h-full w-full object-cover object-center"
                                        />
                                    </div>
                                @endif

                                <div class="mt-2.5 px-1">
                                    <div class="flex items-center justify-between gap-1.5">
                                        <p class="truncate text-[9px] font-bold uppercase tracking-wider text-[#9A5A72] dark:text-[#D9A7BA]">
                                            {{ $item->category->name }}
                                        </p>
                                        @if($foodType === 'veg')
                                            <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-[#16A34A] px-2 py-0.5 text-[8.5px] font-bold uppercase tracking-wide text-white">
                                                <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                                VEG
                                            </span>
                                        @elseif($foodType === 'egg')
                                            <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-[#D97706] px-2 py-0.5 text-[8.5px] font-bold uppercase tracking-wide text-white">
                                                <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                                EGG
                                            </span>
                                        @else
                                            <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-[#E11D48] px-2 py-0.5 text-[8.5px] font-bold uppercase tracking-wide text-white">
                                                <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                                NON-VEG
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="mt-1.5 text-[14.5px] font-bold leading-snug text-[#24212A] dark:text-white">
                                        {{ $item->name }}
                                    </h3>

                                    @if($item->description)
                                        <p class="mt-0.5 line-clamp-1 text-[11px] text-[#77717A] dark:text-[#D8A8BA]">
                                            {{ $item->description }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-3 flex items-center justify-between px-1 pb-0.5">
                                <span class="text-base font-extrabold text-[#24212A] dark:text-white">
                                    {{ config('kafe.currency') }}{{ number_format((float) $item->price, 0) }}
                                </span>
                                <a
                                    href="{{ route('order.index') }}"
                                    aria-label="Order {{ $item->name }}"
                                    class="flex h-7 w-7 items-center justify-center rounded-full bg-[#E83287] text-white shadow-[0_4px_12px_rgba(232,50,135,0.4)] transition hover:scale-105 hover:bg-[#C81D5D]"
                                >
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/></svg>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- CAFÉ MOOD & GALLERY SECTION --}}
    @php
        $galleryPayload = $galleryPhotos->map(function ($photo) {
            $sources = $photo->pictureSources();

            return [
                'id' => $photo->id,
                'title' => $photo->title,
                'caption' => $photo->caption,
                'alt' => $photo->alt_text,
                'category' => $photo->category,
                'url' => $sources['fallback'],
            ];
        })->values();
    @endphp

    <section
        id="gallery"
        x-data="{
            lightboxOpen: false,
            activeIndex: 0,
            photos: @js($galleryPayload),
            openLightboxById(id) {
                const idx = this.photos.findIndex(p => p.id === id);
                this.activeIndex = idx >= 0 ? idx : 0;
                if (this.photos.length > 0) {
                    this.lightboxOpen = true;
                }
            },
            openFirst() {
                if (this.photos.length > 0) {
                    this.activeIndex = 0;
                    this.lightboxOpen = true;
                }
            },
            closeLightbox() {
                this.lightboxOpen = false;
            },
            prev() {
                if (this.photos.length === 0) {
                    return;
                }
                this.activeIndex = (this.activeIndex - 1 + this.photos.length) % this.photos.length;
            },
            next() {
                if (this.photos.length === 0) {
                    return;
                }
                this.activeIndex = (this.activeIndex + 1) % this.photos.length;
            }
        }"
        @keydown.escape.window="if (lightboxOpen) { closeLightbox(); }"
        @keydown.arrow-left.window="if (lightboxOpen) { prev(); }"
        @keydown.arrow-right.window="if (lightboxOpen) { next(); }"
        class="relative overflow-hidden bg-gradient-to-b from-[#FFF6F9] to-[#FDEBF3] py-16 dark:from-[#1B0410] dark:to-[#240615]"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-8 lg:grid-cols-12">
                <div class="lg:col-span-3">
                    <p class="text-[10.5px] font-bold uppercase tracking-[0.22em] text-[#9A4266] dark:text-[#D9A7BA]">
                        The Kafé Experience
                    </p>
                    <h2 class="mt-1 font-display text-3xl font-bold tracking-tight text-[#3D1B28] dark:text-white sm:text-4xl">
                        Café Mood
                    </h2>
                    <p class="mt-3 text-[13px] leading-relaxed text-[#5C3141] dark:text-[#DFC0CE]">
                        A glimpse of good food, warm conversations and beautiful moments at The Kafé.
                    </p>
                    <button
                        type="button"
                        @click="openFirst()"
                        class="mt-6 inline-flex items-center gap-2 rounded-full border border-[#D81B60]/40 bg-white px-5 py-2 text-xs font-semibold text-[#3D1B28] shadow-sm transition hover:border-[#D81B60] hover:bg-[#FFF0F6] dark:border-[#F6A9CA]/40 dark:bg-[#2F091D] dark:text-white dark:hover:bg-[#3F0D27]"
                    >
                        <span>View Gallery</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </div>

                <div class="lg:col-span-9">
                    @if($moodPhotos->isEmpty())
                        <div class="rounded-2xl border border-dashed border-[#F1E3EA] bg-white/70 px-6 py-10 text-center text-sm text-[#5C3141] dark:border-[#E83287]/30 dark:bg-[#2C091B]/60 dark:text-[#DFC0CE]">
                            Fresh café photographs will appear here soon.
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-3.5 lg:grid-cols-[1fr_1fr_1fr_1.45fr]">
                            @foreach($moodPhotos as $photo)
                                <figure class="group relative overflow-hidden rounded-2xl border-2 border-white bg-white shadow-[0_10px_28px_rgba(61,27,40,0.12)] transition duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-[#E83287]/35 dark:bg-[#240615] {{ $loop->last ? 'col-span-2 sm:col-span-1 lg:col-span-1' : '' }}">
                                    <button
                                        type="button"
                                        @click="openLightboxById({{ $photo->id }})"
                                        aria-label="Preview photo: {{ $photo->title }}"
                                        class="block h-44 w-full cursor-zoom-in overflow-hidden focus:outline-none focus:ring-2 focus:ring-[#E83287] sm:h-48"
                                    >
                                        <x-responsive-picture
                                            :sources="$photo->pictureSources()"
                                            :alt="$photo->alt_text"
                                            sizes="(max-width: 640px) 50vw, (max-width: 1024px) 25vw, 22vw"
                                            loading="lazy"
                                            decoding="async"
                                            class="block h-full w-full"
                                            imgClass="h-full w-full object-cover object-center transition duration-500 group-hover:scale-105"
                                        />
                                    </button>
                                </figure>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Interactive Gallery Lightbox (All active GalleryPhoto entries) --}}
        <div
            x-show="lightboxOpen"
            x-cloak
            x-transition.opacity.duration.200ms
            role="dialog"
            aria-modal="true"
            aria-label="Gallery image preview"
            class="fixed inset-0 z-[100] flex items-center justify-center bg-[#17040E]/90 p-4 backdrop-blur-sm sm:p-8"
            @click.self="closeLightbox()"
        >
            <div class="relative flex max-h-[92vh] w-full max-w-4xl flex-col items-center">
                <div class="mb-3 flex w-full items-center justify-between text-white">
                    <div class="flex items-center gap-2.5">
                        <span class="rounded-full bg-[#E83287] px-3 py-1 text-[11px] font-bold uppercase tracking-wider" x-text="photos[activeIndex]?.category || ''"></span>
                        <span class="text-xs font-medium text-white/80" x-text="photos.length ? `${activeIndex + 1} of ${photos.length}` : ''"></span>
                    </div>
                    <button
                        type="button"
                        @click="closeLightbox()"
                        aria-label="Close lightbox"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-white/25"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="relative flex w-full items-center justify-center">
                    <button
                        type="button"
                        x-show="photos.length > 1"
                        @click="prev()"
                        aria-label="Previous photo"
                        class="absolute left-2 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-black/55 text-white backdrop-blur-sm transition hover:bg-[#E83287] sm:left-4"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>

                    <template x-if="photos[activeIndex]">
                        <div class="flex max-w-2xl flex-col rounded-2xl border border-white/20 bg-white p-3 pb-4 shadow-2xl dark:border-[#E83287]/35 dark:bg-[#240615] sm:p-4 sm:pb-5">
                            <img
                                :src="photos[activeIndex].url"
                                :alt="photos[activeIndex].alt"
                                class="max-h-[65vh] w-auto max-w-full rounded-xl object-contain"
                            >
                            <div class="pt-3 text-center">
                                <h3 class="font-display text-lg font-bold text-[#3D1B28] dark:text-white" x-text="photos[activeIndex]?.title || ''"></h3>
                                <p class="mt-1 text-xs text-[#5C3141] dark:text-[#DFC0CE]" x-text="photos[activeIndex]?.caption || ''"></p>
                            </div>
                        </div>
                    </template>

                    <button
                        type="button"
                        x-show="photos.length > 1"
                        @click="next()"
                        aria-label="Next photo"
                        class="absolute right-2 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-black/55 text-white backdrop-blur-sm transition hover:bg-[#E83287] sm:right-4"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- PARTY / CELEBRATION BANNER --}}
    <section class="bg-[#FDEBF3] pb-16 pt-2 dark:bg-[#240615]">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-[24px] border border-[#F6A9CA]/50 bg-gradient-to-r from-[#5B0E2E] via-[#C22563] to-[#DA3C7A] text-white shadow-2xl dark:border-[#E83287]/35 dark:from-[#280617] dark:via-[#7A1243] dark:to-[#460926] dark:shadow-[0_20px_50px_rgba(232,50,135,0.2)]">
                <div class="grid items-center lg:grid-cols-[1fr_1.4fr_1fr]">
                    {{-- Left Cupcakes Image fading seamlessly into gradient --}}
                    <div class="relative h-48 overflow-hidden lg:h-full lg:min-h-[210px]">
                        <x-responsive-picture
                            :sources="$celebrationCupcake"
                            alt="Celebration cupcakes at The Kafé"
                            sizes="(max-width: 1024px) 100vw, 33vw"
                            loading="lazy"
                            class="block h-full w-full"
                            imgClass="h-full w-full object-cover object-center"
                        />
                        <div class="absolute inset-0 bg-gradient-to-b from-transparent to-[#7A143D]/95 lg:bg-gradient-to-r lg:from-transparent lg:via-[#8F1948]/40 lg:to-[#A81E56]"></div>
                        <div class="hidden dark:block dark:absolute dark:inset-0 dark:bg-gradient-to-b dark:from-transparent dark:to-[#3E0822]/95 lg:dark:bg-gradient-to-r lg:dark:from-transparent lg:dark:to-[#590D31]"></div>
                    </div>

                    {{-- Center Text & CTA --}}
                    <div class="relative z-10 flex flex-col items-center px-6 py-8 text-center lg:py-10">
                        <h2 class="font-display text-2xl font-bold italic leading-tight sm:text-3xl">
                            Planning a<br>Birthday or Family Party?
                        </h2>
                        <p class="mt-2.5 max-w-sm text-xs leading-relaxed text-white/90">
                            Pick your date, guest count, and occasion — our team will receive your request.
                        </p>
                        <a href="{{ route('booking.create') }}" class="mt-5 inline-flex items-center gap-2 rounded-full bg-white px-6 py-2.5 text-xs font-bold text-[#85134B] shadow-lg transition hover:bg-[#FFF5F8]">
                            <svg class="h-3.5 w-3.5 text-[#D6336C]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Reserve Your Slot</span>
                        </a>
                    </div>

                    {{-- Right Highlights + Stylized Gift Box Decoration --}}
                    <div class="relative z-10 flex flex-col gap-3 px-8 pb-10 pt-2 text-xs font-medium text-white/95 lg:py-10 lg:pl-4 lg:pr-10">
                        <div class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0 text-[#F6A9CA]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"/></svg>
                            <span>Birthday parties</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0 text-[#F6A9CA]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Family gatherings</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0 text-[#F6A9CA]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Custom arrangements</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0 text-[#F6A9CA]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Hassle-free booking</span>
                        </div>

                        {{-- Stylized Pink Gift Box with Ribbon Bow --}}
                        <svg class="pointer-events-none absolute -bottom-1 right-3 h-20 w-20 opacity-95 drop-shadow-xl" viewBox="0 0 96 96" fill="none" aria-hidden="true">
                            <rect x="16" y="42" width="64" height="44" rx="5" fill="#EC4899"/>
                            <rect x="48" y="42" width="32" height="44" rx="4" fill="#DB2777"/>
                            <rect x="12" y="32" width="72" height="14" rx="4" fill="#F472B6"/>
                            <rect x="48" y="32" width="36" height="14" rx="4" fill="#EC4899"/>
                            <rect x="43" y="32" width="10" height="54" fill="#FDE8F2"/>
                            <path d="M48 32 C38 18, 22 22, 28 31 C33 35, 44 33, 48 32 Z" fill="#FDE8F2"/>
                            <path d="M48 32 C58 18, 74 22, 68 31 C63 35, 52 33, 48 32 Z" fill="#FBCFE8"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

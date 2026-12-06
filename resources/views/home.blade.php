@extends('layouts.kafe')

@section('title', config('kafe.name').' — Home')

@section('content')
    <section class="relative w-full overflow-hidden bg-gradient-to-br from-[#FFF5F8] via-[#FFF0F6] to-[#FCE4EE]">
        <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-[#F6A9CA]/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/4 h-72 w-72 rounded-full bg-[#E83287]/10 blur-3xl"></div>

        <div class="relative z-10 mx-auto grid max-w-7xl items-center gap-12 px-4 pb-20 pt-12 sm:px-6 lg:grid-cols-[1.15fr_1fr] lg:gap-10 lg:px-8 lg:pb-28 lg:pt-16">
            <!-- Left Side Text & Icons -->
            <div class="max-w-[38rem]">
                <p class="text-[11px] font-bold uppercase tracking-[0.25em] text-[#D6336C]">Brewing joy · Serving memories</p>
                <h1 class="mt-4 font-display text-5xl font-bold leading-[1.1] text-[#3D1B28] sm:text-6xl lg:text-[4.5rem]">
                    Pink-hued comfort,<br><span class="text-[#D6336C]">The Kafé</span> moments.
                </h1>
                <p class="mt-6 text-[15px] leading-relaxed text-[#3D1B28]">
                    Your neighbourhood stop in <strong>Jakhalabandha</strong> — masala chai, <strong>filter coffee</strong>, <strong>momos</strong>, and <strong>freshly made café favourites</strong>. Order for pickup or celebrate your next birthday with us.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('order.index') }}" class="btn-primary flex items-center gap-2 rounded-full !bg-[#D6336C] px-8 py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#D6336C]/30 hover:!bg-[#bd2a5e]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Order now
                    </a>
                    <a href="{{ route('booking.create') }}" class="btn-outline flex items-center gap-2 rounded-full !border-[1.5px] !border-[#D6336C] !text-[#D6336C] px-8 py-3.5 text-sm font-semibold transition hover:!bg-[#fff0f5]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Book a party
                    </a>
                </div>

                <div class="mt-14 flex flex-wrap items-center gap-4 sm:gap-7">
                    @foreach([
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>', 'label' => 'Veg & Non-Veg'],
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>', 'label' => 'Freshly Prepared'],
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>', 'label' => 'Homely Taste'],
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>', 'label' => 'Party Bookings'],
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>', 'label' => 'Local Favourite']
                    ] as $badge)
                        <div class="flex flex-col items-center gap-2.5 text-center">
                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-white text-[#D6336C] shadow-[0_4px_10px_rgba(214,51,108,0.1)] ring-1 ring-[#ffe8f2]">
                                <svg class="h-[22px] w-[22px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $badge['icon'] !!}</svg>
                            </div>
                            <span class="text-[10px] font-bold text-[#3D1B28]">{{ $badge['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Right Side Real Café Storefront Visual & Seal -->
            <div class="relative mx-auto w-full max-w-lg pb-10 pt-4 lg:max-w-none lg:pb-8 lg:pt-0">
                <div class="relative overflow-hidden rounded-[2rem] border-4 border-white bg-[#24212A] shadow-2xl ring-1 ring-[#F6A9CA]/50">
                    <x-responsive-picture
                        :sources="$heroVisual"
                        alt="The Kafé evening storefront in Jakhalabandha with illuminated pink signage and glowing entrance lights"
                        sizes="(max-width: 1024px) 100vw, 44vw"
                        loading="eager"
                        decoding="sync"
                        fetchpriority="high"
                        class="block w-full"
                        imgClass="aspect-[1080/961] h-auto w-full object-cover object-center"
                    />
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#24212A]/85 via-[#24212A]/30 to-transparent px-6 pb-5 pt-14 text-white">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-[11px] font-semibold tracking-wide backdrop-blur-md">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#F6A9CA]"></span>
                            Jakhalabandha Highway · Assam
                        </span>
                    </div>
                </div>

                <!-- Circular "Brewing Joy / The Kafé" seal badge -->
                <div class="absolute -left-2 -top-2 z-20 flex h-24 w-24 items-center justify-center rounded-full border-4 border-white bg-white shadow-xl sm:-left-5 sm:-top-5 sm:h-28 sm:w-28">
                    <img
                        src="{{ asset('images/logo-pink.png') }}"
                        alt="The Kafé Brewing Joy seal"
                        width="112"
                        height="112"
                        class="h-full w-full rounded-full object-cover"
                    >
                </div>

                <!-- "Good Food Brighter Days" text -->
                <div class="pointer-events-none absolute -right-1 -top-4 z-20 hidden rotate-6 rounded-2xl bg-white/85 px-4 py-2 font-cursive text-2xl leading-[1.05] text-[#713144] shadow-md backdrop-blur-sm sm:block lg:-right-4 lg:-top-5 lg:text-[2.1rem]">
                    Good Food, Brighter Days <span class="text-[#a01558]">♥</span>
                </div>

                <!-- Open daily widget -->
                <div class="relative z-20 mx-auto -mt-7 flex w-fit flex-col items-center rounded-2xl border border-[#F1E3EA] bg-white/95 px-7 py-3.5 shadow-xl backdrop-blur-md lg:ml-auto lg:mr-6">
                    <div class="flex items-center gap-2 text-[#3D1B28]">
                        <svg class="h-[18px] w-[18px] text-[#D6336C]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="font-display text-[15px] font-bold">Find us in Jakhalabandha</p>
                    </div>
                    <p class="mt-1 text-[11px] tracking-wide text-[#a01558]">Chai &amp; coffee · Momos &amp; Pizza · Celebrations</p>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="relative mx-auto max-w-7xl overflow-hidden px-4 py-20 sm:px-6 lg:px-8">
        <div class="grid gap-16 lg:grid-cols-2 lg:items-center">
            <div class="relative z-10">
                <h2 class="section-title">Rooted in Jakhalabandha</h2>
                <p class="mt-6 text-[15px] leading-relaxed text-kafe-800">
                    Inspired by the vibe of <a href="{{ config('kafe.instagram') }}" class="font-medium text-[#D6336C]" target="_blank" rel="noopener">@the_kafe_jakhalabandha</a> — warm pink accents, glowing neon warmth, friendly service, and café favourites for travellers and locals alike.
                </p>
                <ul class="mt-8 space-y-4 text-[15px] text-kafe-800">
                    <li class="flex items-center gap-3">
                        <div class="flex h-5 w-5 items-center justify-center rounded-full bg-[#D6336C] text-white"><svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></div>
                        Vegetarian, egg &amp; non-vegetarian favourites
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="flex h-5 w-5 items-center justify-center rounded-full bg-[#D6336C] text-white"><svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></div>
                        Party bookings for birthdays &amp; gatherings
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="flex h-5 w-5 items-center justify-center rounded-full bg-[#D6336C] text-white"><svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></div>
                        Direct order submission to the café
                    </li>
                </ul>
                <div class="mt-10 flex flex-wrap items-center gap-4">
                    <a href="{{ route('about') }}" class="btn-primary !bg-[#D6336C] hover:!bg-[#bd2a5e]">Read our story &rarr;</a>
                    <a href="{{ route('home') }}#gallery" class="text-sm font-semibold text-[#D6336C] hover:text-[#bd2a5e]">Explore gallery &rarr;</a>
                </div>
            </div>

            <div class="relative flex justify-end pb-12 pr-2 sm:pr-6">
                <!-- Decorative background shapes -->
                <div class="absolute -bottom-8 right-10 h-72 w-80 rounded-[3rem] bg-gradient-to-tr from-[#ffe8f2] to-transparent"></div>
                <svg class="absolute -right-4 top-10 h-32 w-32 text-kafe-200 opacity-60" fill="currentColor" viewBox="0 0 100 100"><path d="M50 0C50 27.614 27.614 50 0 50c27.614 0 50 22.386 50 50 0-27.614 22.386-50 50-50-27.614 0-50-22.386-50-50z"/></svg>

                <div class="relative z-10 flex w-full max-w-md items-end justify-end gap-4">
                    <div class="w-48 overflow-hidden rounded-3xl border-[6px] border-white bg-white shadow-2xl sm:w-56">
                        <x-responsive-picture
                            :sources="$aboutNeonVisual"
                            alt="Glowing neon sign reading Brewing Joy The Kafé Serving Memories inside the café alongside our resident golden retriever"
                            sizes="(max-width: 640px) 45vw, 224px"
                            loading="lazy"
                            imgClass="aspect-[3/4] h-auto w-full object-cover object-center"
                        />
                    </div>
                    <div class="-ml-10 mb-8 w-44 overflow-hidden rounded-3xl border-[6px] border-white bg-white shadow-2xl sm:-ml-12 sm:w-52">
                        <x-responsive-picture
                            :sources="$aboutTableVisual"
                            alt="Wooden café window table at The Kafé with a pink rose flower vase and cosy seating"
                            sizes="(max-width: 640px) 42vw, 208px"
                            loading="lazy"
                            imgClass="aspect-[3/4] h-auto w-full object-cover object-center"
                        />
                    </div>
                </div>

                <div class="absolute bottom-0 right-12 -rotate-6 font-cursive text-[1.75rem] leading-tight text-[#b88c83] sm:right-16 sm:text-[2rem]">
                    Chai Conversations<br>&amp; Good Food Always ♥
                </div>
            </div>
        </div>
    </section>

    @if($featuredItems->isNotEmpty())
        <section class="relative overflow-hidden bg-white py-24">
            <!-- Decorative background elements -->
            <div class="absolute right-10 top-1/2 hidden -translate-y-1/2 rotate-[-5deg] font-cursive text-[3.5rem] leading-tight text-[#e8c6c0] opacity-70 lg:block">
                <span class="pl-8">Simple</span><br>
                <span class="pl-4">Food</span><br>
                <span class="pl-12">Happy</span><br>
                <span class="pl-16">People</span> <span class="text-[#e8c6c0]">♥</span>
            </div>
            <div class="absolute -right-10 top-20 h-40 w-40 rounded-full border-[1px] border-[#ffe8f2] opacity-50"></div>
            <div class="absolute -right-20 top-40 h-64 w-64 rounded-full border-[1px] border-[#ffe8f2] opacity-50"></div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between gap-4 border-b border-kafe-100 pb-4">
                    <h2 class="section-title relative inline-block">
                        Guest favourites
                        <div class="absolute -bottom-4 left-0 h-[2px] w-12 bg-[#D6336C]"></div>
                    </h2>
                    <a href="{{ route('order.index') }}" class="text-sm font-semibold text-[#D6336C] hover:text-[#bd2a5e]">View full menu &rarr;</a>
                </div>
                <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3 lg:pr-40">
                    @foreach($featuredItems as $item)
                        <article class="flex flex-col overflow-hidden rounded-2xl border border-[#ffe8f2] bg-white shadow-sm transition hover:shadow-md">
                            @if($item->image_path)
                                <x-responsive-picture
                                    :sources="$item->pictureSources()"
                                    :alt="$item->name"
                                    sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw"
                                    loading="lazy"
                                    imgClass="h-48 w-full object-cover"
                                />
                            @endif
                            <div class="flex flex-1 flex-col p-6">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-[#D6336C]">{{ $item->category->name }}</p>
                                <div class="mt-1 flex flex-wrap items-center justify-between gap-2">
                                    <h3 class="font-display text-2xl font-bold text-kafe-950">{{ $item->name }}</h3>
                                    <x-food-type-badge :type="$item->food_type" />
                                </div>
                                @if($item->description)
                                    <p class="mt-1 text-sm text-kafe-600 line-clamp-2">{{ $item->description }}</p>
                                @endif
                                <div class="mt-auto flex items-center justify-between pt-6">
                                    <p class="text-xl font-bold text-[#D6336C]">{{ config('kafe.currency') }}{{ number_format($item->price, 0) }}</p>
                                    <a href="{{ route('order.index') }}" class="btn-primary !bg-[#D6336C] !px-5 !py-1.5 !text-[13px] hover:!bg-[#bd2a5e]">Order now</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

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
                'width' => $sources['width'],
                'height' => $sources['height'],
            ];
        })->values();
        $galleryCategories = $galleryPhotos->pluck('category')->filter()->unique()->values();
    @endphp

    <section
        id="gallery"
        x-data="{
            activeCategory: 'All',
            lightboxOpen: false,
            activeIndex: 0,
            photos: @js($galleryPayload),
            get filteredPhotos() {
                if (this.activeCategory === 'All') {
                    return this.photos;
                }

                return this.photos.filter(p => p.category === this.activeCategory);
            },
            openLightboxById(id) {
                const idx = this.filteredPhotos.findIndex(p => p.id === id);
                if (idx >= 0) {
                    this.activeIndex = idx;
                    this.lightboxOpen = true;
                }
            },
            closeLightbox() {
                this.lightboxOpen = false;
            },
            prev() {
                if (this.filteredPhotos.length === 0) {
                    return;
                }
                this.activeIndex = (this.activeIndex - 1 + this.filteredPhotos.length) % this.filteredPhotos.length;
            },
            next() {
                if (this.filteredPhotos.length === 0) {
                    return;
                }
                this.activeIndex = (this.activeIndex + 1) % this.filteredPhotos.length;
            }
        }"
        @keydown.escape.window="if (lightboxOpen) { closeLightbox(); }"
        @keydown.arrow-left.window="if (lightboxOpen) { prev(); }"
        @keydown.arrow-right.window="if (lightboxOpen) { next(); }"
        class="relative overflow-hidden bg-gradient-to-b from-white via-[#FFF7FA]/80 to-white py-20"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h2 class="section-title">Inside The Kafé</h2>
                <div class="mt-2 flex items-center gap-3">
                    <div class="h-[2px] w-8 bg-[#D6336C]"></div>
                    <p class="text-[13px] text-kafe-600">Real moments, pink-hued corners, glowing lights, and warm hospitality at our Jakhalabandha café.</p>
                </div>
            </div>

            @if($galleryCategories->count() > 1)
                <div class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        @click="activeCategory = 'All'"
                        :class="activeCategory === 'All' ? 'border-[#D6336C] bg-[#D6336C] text-white shadow-sm' : 'border-[#F1E3EA] bg-white text-kafe-800 hover:border-[#F6A9CA] hover:bg-[#FFF5F8]'"
                        class="rounded-full border px-3.5 py-1.5 text-xs font-semibold transition"
                    >
                        All ({{ $galleryPhotos->count() }})
                    </button>
                    @foreach($galleryCategories as $cat)
                        <button
                            type="button"
                            @click="activeCategory = @js($cat)"
                            :class="activeCategory === @js($cat) ? 'border-[#D6336C] bg-[#D6336C] text-white shadow-sm' : 'border-[#F1E3EA] bg-white text-kafe-800 hover:border-[#F6A9CA] hover:bg-[#FFF5F8]'"
                            class="rounded-full border px-3.5 py-1.5 text-xs font-semibold transition"
                        >
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mt-10">
        @if($galleryPhotos->isEmpty())
            <div class="rounded-3xl border border-dashed border-[#F1E3EA] bg-[#FFF5F8]/60 px-6 py-12 text-center text-sm text-kafe-700">
                Fresh café photographs will appear here soon.
            </div>
        @else
            @php
                $polaroidTilts = [
                    'sm:-rotate-[1.5deg]',
                    'sm:rotate-[1.25deg]',
                    'sm:-rotate-[1deg]',
                    'sm:rotate-[1.5deg]',
                    'sm:-rotate-[1.25deg]',
                    'sm:rotate-[1deg]',
                ];
                $tapeTilts = [
                    '-rotate-2 bg-[#F6A9CA]/55',
                    'rotate-2 bg-[#FDE2EE]/80',
                    '-rotate-1 bg-[#F6A9CA]/45',
                    'rotate-1 bg-[#FCE4EE]/75',
                ];
            @endphp
            <div class="grid grid-cols-1 gap-9 px-2 py-4 sm:grid-cols-2 sm:gap-10 lg:grid-cols-3 lg:gap-11">
                @foreach($galleryPhotos as $photo)
                    @php
                        $cardTilt = $polaroidTilts[$loop->index % count($polaroidTilts)];
                        $tapeStyle = $tapeTilts[$loop->index % count($tapeTilts)];
                    @endphp
                    <figure
                        x-show="activeCategory === 'All' || activeCategory === @js($photo->category)"
                        x-transition.opacity.duration.200ms
                        class="group relative flex flex-col rounded-sm bg-white p-3.5 pb-5 shadow-[0_14px_34px_-10px_rgba(61,27,40,0.18),0_4px_10px_-2px_rgba(61,27,40,0.08)] ring-1 ring-[#F1E3EA] transition-all duration-300 ease-out hover:z-10 hover:-translate-y-1.5 hover:rotate-0 hover:scale-[1.02] hover:shadow-[0_24px_48px_-12px_rgba(133,19,75,0.24)] sm:p-4 sm:pb-6 {{ $cardTilt }}"
                    >
                        <!-- Washi tape pin -->
                        <span
                            aria-hidden="true"
                            class="pointer-events-none absolute -top-2.5 left-1/2 z-10 h-5 w-16 -translate-x-1/2 rounded-[2px] shadow-sm backdrop-blur-[1px] {{ $tapeStyle }}"
                        ></span>

                        <button
                            type="button"
                            @click="openLightboxById({{ $photo->id }})"
                            aria-label="Preview photo: {{ $photo->title }}"
                            class="flex flex-1 cursor-zoom-in flex-col text-left focus:outline-none focus:ring-2 focus:ring-[#D6336C] focus:ring-offset-4"
                        >
                            <div class="relative aspect-[4/5] w-full overflow-hidden rounded-[2px] bg-[#24212A]/5 ring-1 ring-black/5">
                                <x-responsive-picture
                                    :sources="$photo->pictureSources()"
                                    :alt="$photo->alt_text"
                                    sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw"
                                    loading="lazy"
                                    decoding="async"
                                    class="block h-full w-full"
                                    imgClass="h-full w-full object-cover object-center transition duration-500 group-hover:scale-[1.03]"
                                />

                                <span class="pointer-events-none absolute right-2.5 top-2.5 flex h-8 w-8 items-center justify-center rounded-full bg-[#24212A]/60 text-white opacity-0 backdrop-blur-sm transition group-hover:opacity-100">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zm0-11v6m-3-3h6"/></svg>
                                </span>
                            </div>

                            <!-- Classic Polaroid white bottom chin -->
                            <figcaption class="flex flex-1 flex-col justify-between pt-4">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="font-cursive text-[1.55rem] font-semibold leading-tight text-[#3D1B28]">{{ $photo->title }}</p>
                                        <span class="mt-1 shrink-0 rounded-full bg-[#FFF0F6] px-2.5 py-0.5 text-[9.5px] font-bold uppercase tracking-wider text-[#85134B]">
                                            {{ $photo->category }}
                                        </span>
                                    </div>
                                    @if($photo->caption)
                                        <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-kafe-700/85">{{ $photo->caption }}</p>
                                    @endif
                                </div>
                                <div class="mt-3 flex items-center justify-between border-t border-[#F1E3EA]/70 pt-2.5 text-[10px] font-medium tracking-wider text-[#a01558]/80">
                                    <span>THE KAFÉ · JAKHALABANDHA</span>
                                    <span class="transition group-hover:text-[#D6336C]">Tap to view &rarr;</span>
                                </div>
                            </figcaption>
                        </button>
                    </figure>
                @endforeach
            </div>
        @endif
        </div>

        </div>
        <!-- Lightbox Modal -->
        <div
            x-show="lightboxOpen"
            x-cloak
            x-transition.opacity.duration.200ms
            role="dialog"
            aria-modal="true"
            aria-label="Gallery image preview"
            class="fixed inset-0 z-[100] flex items-center justify-center bg-[#24212A]/90 p-4 backdrop-blur-sm sm:p-8"
            @click.self="closeLightbox()"
        >
            <div class="relative flex max-h-[92vh] w-full max-w-4xl flex-col items-center">
                <div class="mb-3 flex w-full items-center justify-between text-white">
                    <div class="flex items-center gap-2.5">
                        <span
                            class="rounded-full bg-[#D6336C] px-3 py-1 text-[11px] font-bold uppercase tracking-wider"
                            x-text="filteredPhotos[activeIndex]?.category || ''"
                        ></span>
                        <span
                            class="text-xs font-medium text-white/75"
                            x-text="filteredPhotos.length ? `${activeIndex + 1} of ${filteredPhotos.length}` : ''"
                        ></span>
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
                        x-show="filteredPhotos.length > 1"
                        @click="prev()"
                        aria-label="Previous photo"
                        class="absolute left-2 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-black/50 text-white backdrop-blur-sm transition hover:bg-[#D6336C] sm:left-4"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>

                    <template x-if="filteredPhotos[activeIndex]">
                        <div class="flex max-w-2xl flex-col rounded-sm bg-white p-3 pb-5 shadow-2xl sm:p-4 sm:pb-6">
                            <img
                                :src="filteredPhotos[activeIndex].url"
                                :alt="filteredPhotos[activeIndex].alt"
                                class="max-h-[65vh] w-auto max-w-full rounded-[2px] object-contain"
                            >
                            <div class="pt-4 text-center">
                                <h3 class="font-cursive text-2xl font-semibold text-[#3D1B28] sm:text-3xl" x-text="filteredPhotos[activeIndex]?.title || ''"></h3>
                                <p class="mt-1 text-xs text-kafe-700 sm:text-sm" x-text="filteredPhotos[activeIndex]?.caption || ''"></p>
                            </div>
                        </div>
                    </template>

                    <button
                        type="button"
                        x-show="filteredPhotos.length > 1"
                        @click="next()"
                        aria-label="Next photo"
                        class="absolute right-2 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-black/50 text-white backdrop-blur-sm transition hover:bg-[#D6336C] sm:right-4"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-[#D6336C] to-[#8a1c43] text-white shadow-2xl">
            <div class="grid items-center gap-8 lg:grid-cols-3 lg:gap-12">
                <!-- Left: Real Café Celebration Backdrop -->
                <div class="relative h-64 overflow-hidden lg:h-full">
                    <x-responsive-picture
                        :sources="$celebrationVisual"
                        alt="Signature pink brick accent wall and flowering decor inside The Kafé"
                        sizes="(max-width: 1024px) 100vw, 33vw"
                        loading="lazy"
                        class="block h-full w-full"
                        imgClass="absolute inset-0 h-full w-full object-cover object-center"
                    />
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent to-[#D6336C]/95"></div>
                </div>

                <!-- Center: Text and button -->
                <div class="flex flex-col items-center p-8 text-center lg:py-16">
                    <h2 class="font-display text-3xl font-bold lg:text-4xl">Planning a birthday or family party?</h2>
                    <p class="mt-3 text-[13px] text-white/90">Pick your date, guest count, and occasion — our team will receive your request.</p>
                    <a href="{{ route('booking.create') }}" class="mt-8 flex items-center gap-2 rounded-full bg-white px-8 py-3 text-sm font-bold text-[#D6336C] transition hover:bg-kafe-50">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Reserve your slot
                    </a>
                </div>

                <!-- Right: Features -->
                <div class="flex flex-col gap-5 p-8 lg:py-16 lg:pr-12">
                    <div class="flex items-center gap-3">
                        <svg class="h-5 w-5 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"/></svg>
                        <span class="text-sm font-medium">Birthday parties</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="h-5 w-5 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span class="text-sm font-medium">Family gatherings</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="h-5 w-5 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-sm font-medium">Custom arrangements</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="h-5 w-5 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-sm font-medium">Hassle-free booking</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

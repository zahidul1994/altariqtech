@extends('frontend.layouts.app')

@push('css')
    <style>
        /* ── Carousel ── */
        .carousel-slide { display: none; }
        .carousel-slide.active { display: block; }

        /* ── Gradient text ── */
        .gradient-text {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 50%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ── Parallax hero layer ── */
        #heroParallaxBg {
            will-change: transform;
            transition: transform 0.05s linear;
        }

        /* ── Blob ── */
        @keyframes blobMove {
            0%,100% { transform: translate(0,0) scale(1); }
            33%      { transform: translate(30px,-20px) scale(1.05); }
            66%      { transform: translate(-20px,10px) scale(0.97); }
        }
        .blob       { animation: blobMove 8s ease-in-out infinite; }
        .blob-delay { animation-delay: 3s; }

        /* ── Service card ── */
        .service-card { transition: transform 0.35s ease, box-shadow 0.35s ease; }
        .service-card:hover { transform: translateY(-8px); }

        /* ── Stats glass card ── */
        .stat-card {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 1rem;
            padding: 1.25rem 0.75rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.25);
        }

        /* ── Counter number ── */
        @keyframes countFadeIn {
            from { opacity:0; transform:translateY(10px); }
            to   { opacity:1; transform:translateY(0); }
        }
        .counter-num { animation: countFadeIn 0.6s ease forwards; }

        /* ── Shimmer button ── */
        @keyframes shimmer {
            0%   { background-position: -200% center; }
            100% { background-position:  200% center; }
        }
        .shimmer-btn {
            background: linear-gradient(90deg,#3b82f6,#8b5cf6,#ec4899,#3b82f6);
            background-size: 200% auto;
            animation: shimmer 3s linear infinite;
        }

        /* ── Reveal on scroll ── */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ── Mobile: add bottom padding so content isn't behind bottom nav ── */
        @media (max-width: 1023px) {
            body { padding-bottom: 4.5rem; }
        }

        /* ── Mobile hero min-height fix ── */
        @media (max-width: 640px) {
            #hero { min-height: unset !important; }
            #heroCarousel {
                height: 56vw !important;
                min-height: 200px !important;
                max-height: 260px !important;
            }
        }

        /* ── Feature icon hover ── */
        .feature-icon {
            transition: transform 0.35s cubic-bezier(0.34,1.56,0.64,1);
        }
        .group:hover .feature-icon { transform: scale(1.18) rotate(-6deg); }
    </style>
@endpush

@section('content')

    <section id="hero" class="relative w-full overflow-hidden bg-gray-950">

        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="blob absolute -left-32 -top-32 h-96 w-96 rounded-full bg-blue-600/20 blur-3xl"></div>
            <div class="blob blob-delay absolute -bottom-32 -right-32 h-96 w-96 rounded-full bg-purple-600/20 blur-3xl">
            </div>
        </div>

        <div id="heroCarousel" class="relative h-[55vw] max-h-[620px] min-h-[300px] w-full">

            @forelse ($sliders as $i => $slider)
                <div class="carousel-slide {{ $i === 0 ? 'active' : '' }} absolute inset-0" data-index="{{ $i }}">
                    <img src="{{ $slider->image }}" alt="{{ $slider->title ?? __('home.slide_label', ['num' => $i + 1]) }}"
                        class="h-full w-full object-cover" loading="{{ $i === 0 ? 'eager' : 'lazy' }}" />
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-950 via-gray-950/40 to-transparent"></div>
                    @if (!empty($slider->title))
                        <div class="absolute bottom-0 left-0 right-0 p-6 md:p-12 lg:p-16">
                            <div class="max-w-3xl">
                                <h1
                                    class="mb-3 font-display text-2xl font-bold leading-tight text-white drop-shadow-lg md:text-4xl lg:text-5xl">
                                    {{ $slider->title }}
                                </h1>
                                @if (!empty($slider->description))
                                    <p class="line-clamp-2 max-w-xl text-sm text-gray-300 md:text-lg">
                                        {{ $slider->description }}</p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="absolute inset-0 flex flex-col items-center justify-center px-6 text-center">
                    <h1 class="mb-4 font-display text-3xl font-bold leading-tight text-white md:text-5xl lg:text-6xl">
                        <span class="gradient-text">{{ @Helper::setting()->website_name }}</span>
                    </h1>
                    <p class="max-w-xl text-lg text-gray-400 md:text-xl">
                        {{ __('home.hero_fallback_tagline') }}
                    </p>
                </div>
            @endforelse

            @if ($sliders->count() > 1)
                <button id="heroPrev"
                    class="absolute left-3 top-1/2 z-20 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white backdrop-blur-sm transition-all duration-200 hover:bg-white/25 focus:outline-none focus:ring-2 focus:ring-blue-500 md:left-6 md:h-12 md:w-12"
                    aria-label="{{ __('home.prev_slide') }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button id="heroNext"
                    class="absolute right-3 top-1/2 z-20 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white backdrop-blur-sm transition-all duration-200 hover:bg-white/25 focus:outline-none focus:ring-2 focus:ring-blue-500 md:right-6 md:h-12 md:w-12"
                    aria-label="{{ __('home.next_slide') }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </button>

                <div id="heroDots" class="absolute bottom-5 left-1/2 z-20 flex -translate-x-1/2 gap-2">
                    @foreach ($sliders as $i => $slider)
                        <button data-dot="{{ $i }}"
                            class="dot {{ $i === 0 ? 'bg-white scale-125' : 'bg-white/40 hover:bg-white/70' }} h-2 w-2 rounded-full transition-all duration-300 md:h-2.5 md:w-2.5"
                            aria-label="{{ __('home.go_to_slide', ['num' => $i + 1]) }}">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ═══ Stats / Counter Section ═══ --}}
    <section id="statsSection" class="relative bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 px-4 py-12 overflow-hidden">
        {{-- decorative orbs --}}
        <div class="pointer-events-none absolute -top-16 -left-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-16 -right-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>

        <div class="relative mx-auto max-w-5xl">
            <div class="grid grid-cols-2 gap-4 text-center text-white md:grid-cols-4 md:gap-6">
                @php
                    $stats = [
                        ['num' => 5,   'suffix' => '+',   'label' => __('home.stat_years'),    'icon' => '🏆'],
                        ['num' => 200, 'suffix' => '+',   'label' => __('home.stat_projects'),  'icon' => '🚀'],
                        ['num' => 50,  'suffix' => '+',   'label' => __('home.stat_clients'),   'icon' => '😊'],
                        ['num' => 0,   'suffix' => '24/7','label' => __('home.stat_support'),   'icon' => '🛡️'],
                    ];
                @endphp
                @foreach ($stats as $stat)
                    <div class="stat-card">
                        <div class="mb-2 text-3xl">{{ $stat['icon'] }}</div>
                        <div class="counter-num font-display text-3xl font-black tracking-tight md:text-4xl"
                             data-target="{{ $stat['num'] }}"
                             data-suffix="{{ $stat['suffix'] }}">{{ $stat['num'] > 0 ? '0' : $stat['suffix'] }}</div>
                        <div class="mt-1 text-xs font-semibold uppercase tracking-wider text-white/75">{{ $stat['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="services" class="bg-white px-4 py-20 dark:bg-gray-950">
        <div class="mx-auto max-w-7xl">

            <div class="reveal mb-14 text-center">
                <span
                    class="mb-4 inline-block rounded-full bg-blue-100 px-4 py-1.5 text-sm font-semibold uppercase tracking-wide text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                    {{ __('home.services_badge') }}
                </span>
                <h2
                    class="font-display text-3xl font-bold leading-tight text-gray-900 dark:text-white md:text-4xl lg:text-5xl">
                    {{ __('home.services_heading') }} <span
                        class="gradient-text">{{ __('home.services_heading_span') }}</span>
                </h2>
                <p class="mx-auto mt-4 max-w-2xl text-lg text-gray-500 dark:text-gray-400">
                    {{ __('home.services_subtext') }}
                </p>
                <div class="mt-5 flex justify-center gap-2">
                    <span class="block h-1 w-10 rounded-full bg-blue-500"></span>
                    <span class="block h-1 w-4 rounded-full bg-purple-500"></span>
                    <span class="block h-1 w-2 rounded-full bg-pink-500"></span>
                </div>
            </div>

            @forelse ($services as $service)
                @if ($loop->first)
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-8">
                @endif

                <div
                    class="service-card reveal group flex flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-md hover:shadow-2xl hover:shadow-blue-500/10 dark:border-gray-800 dark:bg-gray-900">
                    <a href="{{ url('service/' . ($service->slug)) }}">
                        <div class="relative h-52 flex-shrink-0 overflow-hidden">
                            <img src="{{ $service->photo }}" alt="{{ $service->service_name }}"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110"
                                loading="lazy" />
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-900/60 via-transparent to-transparent">
                            </div>
                            <div class="absolute left-3 top-3">
                                <span class="rounded-full bg-blue-600 px-3 py-1 text-xs font-bold text-white shadow">
                                    {{ $service->service_name }}
                                </span>
                            </div>
                        </div>
                    </a>
                    <div class="flex flex-1 flex-col p-5">
                        <a href="{{ url('service/' . ($service->slug)) }}">
                            <h3
                                class="mb-2 line-clamp-1 font-display text-lg font-bold text-gray-900 transition-colors group-hover:text-blue-600 dark:text-white dark:group-hover:text-blue-400">
                                {{ $service->service_name }}
                            </h3>
                            <p class="mb-5 line-clamp-3 flex-1 text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                                {!! strip_tags($service->description) !!}
                            </p>
                        </a>
                        <div class="mt-auto flex gap-3">
                            @php
                                $waMsg = $service->service_name;
                                $waBase = @Helper::setting()->whatsapp ?? 'https://wa.me/';
                                $waLink = $waBase . '?text=' . urlencode($waMsg);
                            @endphp
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-green-500 px-3 py-2.5 text-center text-xs font-semibold leading-tight text-white shadow-sm transition-all duration-200 hover:bg-green-600 hover:shadow-green-500/30">
                                <svg class="h-4 w-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                                    <path
                                        d="M12.004 2.003C6.465 2.003 2 6.468 2 12.007c0 1.76.455 3.442 1.243 4.914L2 22l5.236-1.208A9.978 9.978 0 0012.004 22c5.539 0 10.004-4.465 10.004-10.003S17.543 2.003 12.004 2.003zm0 18.33a8.297 8.297 0 01-4.232-1.158l-.303-.18-3.106.816.83-3.037-.197-.312A8.3 8.3 0 013.7 12.007c0-4.584 3.72-8.307 8.304-8.307 4.582 0 8.303 3.723 8.303 8.307 0 4.586-3.721 8.326-8.303 8.326z" />
                                </svg>
                                {{ __('home.btn_whatsapp') }}
                            </a>

                        </div>
                    </div>
                </div>

                @if ($loop->last)
        </div>
        @endif

    @empty
        <div class="py-20 text-center">
            <div
                class="mx-auto mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900/30">
                <svg class="h-12 w-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
            <p class="text-lg text-gray-500 dark:text-gray-400">{{ __('home.services_empty') }}</p>
        </div>
        @endforelse

        </div>
    </section>

    <section class="bg-gray-50 px-4 py-20 dark:bg-gray-900">
        <div class="mx-auto max-w-7xl">
            <div class="reveal mb-14 text-center">
                <span
                    class="mb-4 inline-block rounded-full bg-purple-100 px-4 py-1.5 text-sm font-semibold uppercase tracking-wide text-purple-700 dark:bg-purple-900/40 dark:text-purple-300">
                    {{ __('home.why_badge') }}
                </span>
                <h2 class="font-display text-3xl font-bold text-gray-900 dark:text-white md:text-4xl">
                    {{ __('home.why_heading') }} <span
                        class="gradient-text">{{ __('home.why_heading_span') }}</span>{{ __('home.why_heading_suffix') }}
                </h2>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @php
                    $features = [
                        [
                            'icon' => '💡',
                            'title' => __('home.feature_innovative'),
                            'desc' => __('home.feature_innovative_desc'),
                            'color' => 'from-blue-500 to-cyan-500',
                        ],
                        [
                            'icon' => '⚡',
                            'title' => __('home.feature_fast'),
                            'desc' => __('home.feature_fast_desc'),
                            'color' => 'from-yellow-500 to-orange-500',
                        ],
                        [
                            'icon' => '🔒',
                            'title' => __('home.feature_secure'),
                            'desc' => __('home.feature_secure_desc'),
                            'color' => 'from-green-500 to-emerald-500',
                        ],
                        [
                            'icon' => '🤝',
                            'title' => __('home.feature_support'),
                            'desc' => __('home.feature_support_desc'),
                            'color' => 'from-purple-500 to-pink-500',
                        ],
                    ];
                @endphp
                @foreach ($features as $f)
                    <div
                        class="reveal group rounded-2xl border border-gray-100 bg-white p-7 text-center shadow-sm transition-all duration-300 hover:shadow-xl dark:border-gray-700 dark:bg-gray-800">
                        <div
                            class="{{ $f['color'] }} mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br text-2xl shadow-lg transition-transform duration-300 group-hover:scale-110">
                            {{ $f['icon'] }}
                        </div>
                        <h3 class="mb-2 font-display text-lg font-bold text-gray-900 dark:text-white">{{ $f['title'] }}
                        </h3>
                        <p class="text-sm leading-relaxed text-gray-500 dark:text-gray-400">{{ $f['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

 <section class="bg-gray-50 px-4 py-20 dark:bg-gray-900">
        <div class="mx-auto max-w-7xl">
            <div class="reveal mb-14 text-center">
                <span
                    class="mb-4 inline-block rounded-full bg-pink-100 px-4 py-1.5 text-sm font-semibold uppercase tracking-wide text-pink-700 dark:bg-pink-900/40 dark:text-pink-300">
                    {{ __('home.latest_works_badge') }}
                </span>
                <h2 class="font-display text-3xl font-bold text-gray-900 dark:text-white md:text-4xl">
                    {{ __('home.latest_works_heading') }} <span
                        class="gradient-text">{{ __('home.latest_works_heading_span') }}</span>
                </h2>
            </div>

            @if($latestWorks->count())
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($latestWorks as $work)
                        <a href="{{ url('gallery/' . $work->slug) }}"
                           class="reveal group rounded-lg border border-gray-200 bg-white p-5 shadow-sm transition-all duration-300 hover:shadow-lg dark:border-gray-700 dark:bg-gray-800">
                            <div class="relative mb-4 h-48 overflow-hidden rounded-md">
                                <img src="{{ $work->photo }}" alt="{{ $work->title }}"
                                     class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                     loading="lazy" />
                                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/60 via-transparent to-transparent"></div>
                            </div>
                            <h3 class="mb-1 font-display text-lg font-bold text-gray-900 transition-colors group-hover:text-pink-600 dark:text-white dark:group-hover:text-pink-400">
                                {{ $work->title }}
                            </h3>
                            <p class="text-sm leading-relaxed text-gray-500 dark:text-gray-400 line-clamp-3">
                                {!! strip_tags($work->description) !!}
                            </p>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="py-20 text-center">
                    <div
                        class="mx-auto mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-pink-100 dark:bg-pink-900/30">
                        <svg class="h-12 w-12 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <p class="text-lg text-gray-500 dark:text-gray-400">{{ __('home.latest_works_empty') }}</p>
                </div>
            @endif
        </div>
    </section>

    {{-- ═══ Testimonials Section ═══ --}}
    <section class="bg-gray-50 px-4 py-20 dark:bg-gray-900">
        <div class="mx-auto max-w-7xl">
            <div class="reveal mb-14 text-center">
                <span class="mb-4 inline-block rounded-full bg-blue-100 px-4 py-1.5 text-sm font-semibold uppercase tracking-wide text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                   Our Clients Say
                </span>
                <h2 class="font-display text-3xl font-bold leading-tight text-gray-900 dark:text-white md:text-4xl">
                    our clients 
                    <span class="gradient-text">latest review</span>
                </h2>
            </div>

            @if($latestReviews->count())
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($latestReviews as $review)
                        <div class="reveal rounded-2xl border border-gray-100 bg-white p-7 shadow-sm transition-all duration-300 hover:shadow-xl dark:border-gray-700 dark:bg-gray-800 text-center">
                            <img loading="lazy"
                                 src="https://ui-avatars.com/api/?name={{ urlencode($review->customer->name) }}&background=random&color=fff&size=128"
                                 class="w-16 h-16 rounded-full object-cover shadow mx-auto mb-4 ring-4 ring-blue-500/20"
                                 alt="{{ $review->customer->name }}" />
                            <h3 class="font-display text-lg font-bold text-gray-900 dark:text-white">{{ $review->customer->name }}</h3>
                            <h4 class="text-sm font-medium text-blue-600 dark:text-blue-400 mb-3">{{ $review->customer->position }}</h4>
                            <div class="flex justify-center gap-1 mb-4">
                                @for($i = 0; $i < $review->rating; $i++)
                                    <svg class="w-5 h-5 text-yellow-400 fill-current" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                @endfor
                            </div>
                            <p class="text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                                <span class="text-blue-500 text-2xl font-serif leading-none">"</span>
                                {{ $review->comment }}
                                <span class="text-blue-500 text-2xl font-serif leading-none">"</span>
                            </p>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-20 text-center">
                    <div class="mx-auto mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900/30">
                        <svg class="h-12 w-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <p class="text-lg text-gray-500 dark:text-gray-400">{{ __('home.testimonials_empty') }}</p>
                </div>
            @endif
        </div>
    </section>

    <section id="ctaSection" class="relative overflow-hidden bg-gray-950 px-4 py-24">

        <div class="pointer-events-none absolute inset-0">
            <div class="blob absolute right-0 top-0 h-80 w-80 rounded-full bg-blue-600/20 blur-3xl"></div>
            <div class="blob blob-delay absolute bottom-0 left-0 h-80 w-80 rounded-full bg-purple-600/20 blur-3xl"></div>
        </div>

        <div class="reveal relative z-10 mx-auto max-w-4xl text-center">
            <span
                class="mb-5 inline-block rounded-full border border-white/10 bg-white/10 px-5 py-2 text-sm font-semibold text-white/80 backdrop-blur-sm">
                {{ __('home.cta_badge') }}
            </span>

            <h2 class="mb-5 font-display text-3xl font-black leading-tight text-white md:text-5xl">
                {{ __('home.cta_heading') }} <span class="gradient-text">{{ __('home.cta_heading_span') }}</span>
                {{ __('home.cta_heading_suffix') }}
            </h2>
            <p class="mx-auto mb-10 max-w-2xl text-lg text-gray-400 md:text-xl">
                {{ __('home.cta_subtext') }}
            </p>

            <div class="flex flex-col items-center justify-center gap-4 sm:flex-row">
                <a href="{{ url('/service') }}"
                    class="inline-flex items-center gap-2 rounded-xl border-2 border-white/20 px-8 py-4 text-lg font-semibold text-white transition-colors duration-200 hover:bg-white/10 focus:outline-none focus:ring-4 focus:ring-white/20">
                    {{ __('home.cta_btn_services') }}
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

@endsection

@push('js')
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        /* ── 1. Reveal on scroll ── */
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.12 });
        document.querySelectorAll('.reveal').forEach(el => io.observe(el));

        /* ── 2. Animated Number Counter ── */
        function animateCounter(el) {
            const target = parseInt(el.dataset.target);
            const suffix = el.dataset.suffix || '';
            if (!target) { el.textContent = suffix; return; }
            const duration = 1800;
            const step = Math.ceil(target / (duration / 16));
            let current = 0;
            const tick = setInterval(() => {
                current = Math.min(current + step, target);
                el.textContent = current + suffix;
                if (current >= target) clearInterval(tick);
            }, 16);
        }
        const counterIO = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    animateCounter(e.target);
                    counterIO.unobserve(e.target);
                }
            });
        }, { threshold: 0.4 });
        document.querySelectorAll('.counter-num[data-target]').forEach(el => counterIO.observe(el));

        /* ── 3. Hero Parallax ── */
        const heroSection = document.getElementById('hero');
        const activeSlideImg = () => document.querySelector('.carousel-slide.active img');
        let ticking = false;
        window.addEventListener('scroll', () => {
            if (!heroSection) return;
            if (!ticking) {
                requestAnimationFrame(() => {
                    const scrolled = window.scrollY;
                    const img = activeSlideImg();
                    if (img && scrolled < heroSection.offsetHeight) {
                        img.style.transform = 'translateY(' + (scrolled * 0.35) + 'px) scale(1.05)';
                    }
                    ticking = false;
                });
                ticking = true;
            }
        }, { passive: true });

        /* ── 4. Hero Carousel ── */
        const slides = document.querySelectorAll('.carousel-slide');
        const dots   = document.querySelectorAll('.dot');
        const prevBtn = document.getElementById('heroPrev');
        const nextBtn = document.getElementById('heroNext');
        if (!slides.length) return;
        let current = 0, timer;

        function goTo(n) {
            // reset parallax on previous slide
            const prevImg = slides[current].querySelector('img');
            if (prevImg) prevImg.style.transform = '';
            slides[current].classList.remove('active');
            dots[current]?.classList.replace('bg-white', 'bg-white/40');
            dots[current]?.classList.remove('scale-125');
            current = (n + slides.length) % slides.length;
            slides[current].classList.add('active');
            dots[current]?.classList.replace('bg-white/40', 'bg-white');
            dots[current]?.classList.add('scale-125');
        }

        function startAuto() { timer = setInterval(() => goTo(current + 1), 5000); }
        function resetAuto()  { clearInterval(timer); startAuto(); }

        prevBtn?.addEventListener('click', () => { goTo(current - 1); resetAuto(); });
        nextBtn?.addEventListener('click', () => { goTo(current + 1); resetAuto(); });
        dots.forEach(d => d.addEventListener('click', () => { goTo(+d.dataset.dot); resetAuto(); }));
        startAuto();
    });
    </script>
@endpush

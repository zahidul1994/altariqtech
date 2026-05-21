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

    {{-- ═══ Latest Reviews Section ═══ --}}
    <section id="reviewsSection" class="relative overflow-hidden bg-white px-4 py-20 dark:bg-gray-950">

        {{-- Decorative blobs --}}
        <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-blue-100/60 blur-3xl dark:bg-blue-900/20"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-24 h-72 w-72 rounded-full bg-purple-100/60 blur-3xl dark:bg-purple-900/20"></div>

        <div class="relative mx-auto max-w-7xl">

            {{-- Section header --}}
            <div class="reveal mb-14 text-center">
                <span class="mb-4 inline-block rounded-full bg-blue-100 px-4 py-1.5 text-sm font-semibold uppercase tracking-widest text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                    {{ __('home.reviews_badge') }}
                </span>
                <h2 class="font-display text-3xl font-bold leading-tight text-gray-900 dark:text-white md:text-4xl lg:text-5xl">
                    {{ __('home.reviews_heading') }}
                    <span class="gradient-text">{{ __('home.reviews_heading_span') }}</span>
                </h2>
                <p class="mx-auto mt-4 max-w-xl text-base text-gray-500 dark:text-gray-400">
                    {{ __('home.reviews_subtext') }}
                </p>
                <div class="mt-5 flex justify-center gap-2">
                    <span class="block h-1 w-10 rounded-full bg-blue-500"></span>
                    <span class="block h-1 w-4 rounded-full bg-purple-500"></span>
                    <span class="block h-1 w-2 rounded-full bg-pink-500"></span>
                </div>
            </div>

            @if($latestReviews->count())
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($latestReviews as $review)
                        <div class="reveal group relative flex flex-col rounded-2xl border border-gray-100 bg-white p-7 shadow-md transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-blue-500/10 dark:border-gray-700 dark:bg-gray-800">

                            {{-- Quote decoration --}}
                            <div class="pointer-events-none absolute right-5 top-5 text-6xl font-serif leading-none text-blue-100 dark:text-blue-900/40 select-none">&rdquo;</div>

                            {{-- Stars --}}
                            <div class="mb-4 flex gap-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="h-4 w-4 flex-shrink-0 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200 dark:text-gray-600' }} fill-current" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                @endfor
                                <span class="ml-1 text-xs font-semibold text-yellow-500">{{ number_format($review->rating, 1) }}/5</span>
                            </div>

                            {{-- Comment --}}
                            <p class="mb-6 flex-1 text-sm leading-relaxed text-gray-600 dark:text-gray-400 italic">
                                &ldquo;{{ $review->comment }}&rdquo;
                            </p>

                            {{-- Divider --}}
                            <div class="mb-5 h-px bg-gradient-to-r from-transparent via-gray-200 to-transparent dark:via-gray-700"></div>

                            {{-- Reviewer info --}}
                            <div class="flex items-center gap-3">
                                <img loading="lazy"
                                     src="https://ui-avatars.com/api/?name={{ urlencode($review->customer->name ?? 'User') }}&background=3b82f6&color=fff&size=128&bold=true"
                                     class="h-11 w-11 flex-shrink-0 rounded-full object-cover ring-2 ring-blue-500/30 transition-transform duration-300 group-hover:scale-105"
                                     alt="{{ $review->customer->name ?? 'Customer' }}" />
                                <div class="min-w-0">
                                    <p class="truncate font-display text-sm font-bold text-gray-900 dark:text-white">{{ $review->customer->name ?? 'Anonymous' }}</p>
                                    @if(!empty($review->customer->position))
                                        <p class="truncate text-xs text-blue-600 dark:text-blue-400">{{ $review->customer->position }}</p>
                                    @endif
                                    <p class="text-xs text-gray-400 dark:text-gray-500">{{ $review->created_at->diffForHumans() }}</p>
                                </div>
                                {{-- Verified badge --}}
                                <div class="ml-auto flex-shrink-0">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2 py-0.5 text-[10px] font-semibold text-green-700 dark:bg-green-900/30 dark:text-green-400">
                                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Verified
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-20 text-center">
                    <div
                        class="mx-auto mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900/30">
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

    {{-- ═══ FAQ Section ═══ --}}
    <section id="faqSection" class="relative overflow-hidden bg-gray-50 px-4 py-20 dark:bg-gray-900">

        {{-- Background pattern --}}
        <div class="pointer-events-none absolute inset-0 opacity-[0.03] dark:opacity-[0.06]" aria-hidden="true">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="faqGrid" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M 40 0 L 0 0 0 40" fill="none" stroke="currentColor" stroke-width="1"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#faqGrid)" />
            </svg>
        </div>

        <div class="relative mx-auto max-w-3xl">

            {{-- Section header --}}
            <div class="reveal mb-12 text-center">
                <span class="mb-4 inline-block rounded-full bg-purple-100 px-4 py-1.5 text-sm font-semibold uppercase tracking-widest text-purple-700 dark:bg-purple-900/40 dark:text-purple-300">
                    {{ __('home.faq_badge') }}
                </span>
                <h2 class="font-display text-3xl font-bold leading-tight text-gray-900 dark:text-white md:text-4xl">
                    {{ __('home.faq_heading') }}
                    <span class="gradient-text">{{ __('home.faq_heading_span') }}</span>
                </h2>
                <p class="mx-auto mt-4 max-w-xl text-base text-gray-500 dark:text-gray-400">
                    {{ __('home.faq_subtext') }}
                </p>
                <div class="mt-5 flex justify-center gap-2">
                    <span class="block h-1 w-10 rounded-full bg-purple-500"></span>
                    <span class="block h-1 w-4 rounded-full bg-blue-500"></span>
                    <span class="block h-1 w-2 rounded-full bg-pink-500"></span>
                </div>
            </div>

            {{-- FAQ Accordion --}}
            <div class="reveal space-y-3" id="faqAccordion">
                @php
                    $faqs = [
                        [
                            'q' => __('home.faq_q1'),
                            'a' => __('home.faq_a1'),
                            'icon' => '🤝',
                        ],
                        [
                            'q' => __('home.faq_q2'),
                            'a' => __('home.faq_a2'),
                            'icon' => '⚡',
                        ],
                        [
                            'q' => __('home.faq_q3'),
                            'a' => __('home.faq_a3'),
                            'icon' => '🔍',
                        ],
                        [
                            'q' => __('home.faq_q4'),
                            'a' => __('home.faq_a4'),
                            'icon' => '💰',
                        ],
                        [
                            'q' => __('home.faq_q5'),
                            'a' => __('home.faq_a5'),
                            'icon' => '🛡️',
                        ],
                    ];
                @endphp

                @foreach($faqs as $fi => $faq)
                    <div class="faq-item overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition-all duration-300 hover:border-purple-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-800 dark:hover:border-purple-600">
                        <button
                            type="button"
                            class="faq-trigger flex w-full items-center gap-4 px-6 py-5 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-purple-500"
                            aria-expanded="false"
                            aria-controls="faq-panel-{{ $fi }}"
                            id="faq-btn-{{ $fi }}"
                        >
                            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-purple-100 text-lg dark:bg-purple-900/40">{{ $faq['icon'] }}</span>
                            <span class="flex-1 font-display text-sm font-semibold text-gray-900 dark:text-white sm:text-base">{{ $faq['q'] }}</span>
                            <svg class="faq-chevron h-5 w-5 flex-shrink-0 text-gray-400 transition-transform duration-300 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div
                            id="faq-panel-{{ $fi }}"
                            role="region"
                            aria-labelledby="faq-btn-{{ $fi }}"
                            class="faq-panel max-h-0 overflow-hidden transition-[max-height] duration-500 ease-in-out"
                        >
                            <div class="border-t border-gray-100 px-6 pb-6 pt-4 dark:border-gray-700">
                                <p class="text-sm leading-relaxed text-gray-600 dark:text-gray-400">{{ $faq['a'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Bottom CTA inside FAQ --}}
            <div class="reveal mt-10 flex flex-col items-center gap-3 rounded-2xl border border-purple-100 bg-white p-6 text-center shadow-sm dark:border-purple-900/30 dark:bg-gray-800 sm:flex-row sm:text-left">
                <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-purple-500 to-blue-500 text-xl text-white shadow">
                    💬
                </div>
                <div class="flex-1">
                    <p class="font-display text-sm font-bold text-gray-900 dark:text-white">{{ __('home.faq_cta_title') }}</p>
                    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">{{ __('home.faq_cta_desc') }}</p>
                </div>
                @php $waLink = (@Helper::setting()->whatsapp ?? 'https://wa.me/') . '?text=' . urlencode('Hi, I have a question about your services.'); @endphp
                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex flex-shrink-0 items-center gap-2 rounded-xl bg-green-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-green-600 hover:shadow-green-500/30 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                        <path d="M12.004 2.003C6.465 2.003 2 6.468 2 12.007c0 1.76.455 3.442 1.243 4.914L2 22l5.236-1.208A9.978 9.978 0 0012.004 22c5.539 0 10.004-4.465 10.004-10.003S17.543 2.003 12.004 2.003zm0 18.33a8.297 8.297 0 01-4.232-1.158l-.303-.18-3.106.816.83-3.037-.197-.312A8.3 8.3 0 013.7 12.007c0-4.584 3.72-8.307 8.304-8.307 4.582 0 8.303 3.723 8.303 8.307 0 4.586-3.721 8.326-8.303 8.326z"/>
                    </svg>
                    {{ __('home.faq_cta_btn') }}
                </a>
            </div>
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

        /* ── 5. FAQ Accordion ── */
        document.querySelectorAll('.faq-trigger').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const panel   = document.getElementById(btn.getAttribute('aria-controls'));
                const chevron = btn.querySelector('.faq-chevron');
                const isOpen  = btn.getAttribute('aria-expanded') === 'true';

                // Close all others
                document.querySelectorAll('.faq-trigger').forEach(function (other) {
                    if (other !== btn) {
                        const op = document.getElementById(other.getAttribute('aria-controls'));
                        const oc = other.querySelector('.faq-chevron');
                        other.setAttribute('aria-expanded', 'false');
                        if (op)  { op.style.maxHeight = '0px'; }
                        if (oc)  { oc.style.transform = ''; }
                        other.closest('.faq-item').classList.remove('border-purple-400', 'dark:border-purple-500');
                    }
                });

                // Toggle current
                if (!isOpen) {
                    btn.setAttribute('aria-expanded', 'true');
                    panel.style.maxHeight = panel.scrollHeight + 'px';
                    chevron.style.transform = 'rotate(180deg)';
                    btn.closest('.faq-item').classList.add('border-purple-400', 'dark:border-purple-500');
                } else {
                    btn.setAttribute('aria-expanded', 'false');
                    panel.style.maxHeight = '0px';
                    chevron.style.transform = '';
                    btn.closest('.faq-item').classList.remove('border-purple-400', 'dark:border-purple-500');
                }
            });
        });
    });
    </script>
@endpush

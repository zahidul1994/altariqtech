@extends('frontend.layouts.app')

@push('css')
<style>
    .carousel-slide { display: none; }
    .carousel-slide.active { display: block; }

    .gradient-text {
        background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 50%, #ec4899 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    @keyframes blobMove {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33%       { transform: translate(30px, -20px) scale(1.05); }
        66%       { transform: translate(-20px, 10px) scale(0.97); }
    }
    .blob { animation: blobMove 8s ease-in-out infinite; }
    .blob-delay { animation-delay: 3s; }

    .service-card { transition: transform 0.35s ease, box-shadow 0.35s ease; }
    .service-card:hover { transform: translateY(-6px); }

    @keyframes countUp {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .stat-value { animation: countUp 0.6s ease forwards; }

    @keyframes shimmer {
        0%   { background-position: -200% center; }
        100% { background-position:  200% center; }
    }
    .shimmer-btn {
        background: linear-gradient(90deg, #3b82f6, #8b5cf6, #ec4899, #3b82f6);
        background-size: 200% auto;
        animation: shimmer 3s linear infinite;
    }

    .reveal { opacity: 0; transform: translateY(40px); transition: opacity 0.7s ease, transform 0.7s ease; }
    .reveal.visible { opacity: 1; transform: translateY(0); }
</style>
@endpush

@section('content')

<section id="hero" class="relative w-full overflow-hidden bg-gray-950" style="min-height: 520px;">

    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="blob absolute -top-32 -left-32 w-96 h-96 rounded-full bg-blue-600/20 blur-3xl"></div>
        <div class="blob blob-delay absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-purple-600/20 blur-3xl"></div>
    </div>

    <div id="heroCarousel" class="relative w-full h-[55vw] max-h-[620px] min-h-[300px]">

        @forelse ($sliders as $i => $slider)
        <div class="carousel-slide absolute inset-0 {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}">
            <img
                src="{{ $slider->image }}"
                alt="{{ $slider->title ?? __('home.slide_label', ['num' => $i + 1]) }}"
                class="w-full h-full object-cover"
                loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-gray-950 via-gray-950/40 to-transparent"></div>
            @if(!empty($slider->title))
            <div class="absolute bottom-0 left-0 right-0 p-6 md:p-12 lg:p-16">
                <div class="max-w-3xl">
                    <h1 class="text-2xl md:text-4xl lg:text-5xl font-display font-bold text-white leading-tight mb-3 drop-shadow-lg">
                        {{ $slider->title }}
                    </h1>
                    @if(!empty($slider->description))
                    <p class="text-sm md:text-lg text-gray-300 line-clamp-2 max-w-xl">{{ $slider->description }}</p>
                    @endif
                </div>
            </div>
            @endif
        </div>
        @empty
        <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-6">
            <h1 class="text-3xl md:text-5xl lg:text-6xl font-display font-bold text-white mb-4 leading-tight">
                <span class="gradient-text">{{ @Helper::setting()->website_name }}</span>
            </h1>
            <p class="text-gray-400 text-lg md:text-xl max-w-xl">
                {{ __('home.hero_fallback_tagline') }}
            </p>
        </div>
        @endforelse

        @if($sliders->count() > 1)
        <button id="heroPrev"
            class="absolute left-3 md:left-6 top-1/2 -translate-y-1/2 z-20 w-10 h-10 md:w-12 md:h-12 rounded-full bg-white/10 hover:bg-white/25 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500"
            aria-label="{{ __('home.prev_slide') }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button id="heroNext"
            class="absolute right-3 md:right-6 top-1/2 -translate-y-1/2 z-20 w-10 h-10 md:w-12 md:h-12 rounded-full bg-white/10 hover:bg-white/25 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500"
            aria-label="{{ __('home.next_slide') }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
        </button>

        <div id="heroDots" class="absolute bottom-5 left-1/2 -translate-x-1/2 z-20 flex gap-2">
            @foreach($sliders as $i => $slider)
            <button data-dot="{{ $i }}"
                class="dot w-2 h-2 md:w-2.5 md:h-2.5 rounded-full transition-all duration-300 {{ $i === 0 ? 'bg-white scale-125' : 'bg-white/40 hover:bg-white/70' }}"
                aria-label="{{ __('home.go_to_slide', ['num' => $i + 1]) }}">
            </button>
            @endforeach
        </div>
        @endif
    </div>
</section>

<section class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 py-8 px-4">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center text-white">
            @php
                $stats = [
                    ['value' => '5+',   'label' => __('home.stat_years'),    'icon' => '🏆'],
                    ['value' => '200+', 'label' => __('home.stat_projects'), 'icon' => '🚀'],
                    ['value' => '50+',  'label' => __('home.stat_clients'),  'icon' => '😊'],
                    ['value' => '24/7', 'label' => __('home.stat_support'),  'icon' => '🛡️'],
                ];
            @endphp
            @foreach($stats as $stat)
            <div class="stat-value">
                <div class="text-2xl mb-1">{{ $stat['icon'] }}</div>
                <div class="text-3xl md:text-4xl font-display font-black tracking-tight">{{ $stat['value'] }}</div>
                <div class="text-sm text-white/80 font-medium mt-1">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="services" class="py-20 px-4 bg-white dark:bg-gray-950">
    <div class="max-w-7xl mx-auto">

        <div class="text-center mb-14 reveal">
            <span class="inline-block px-4 py-1.5 rounded-full text-sm font-semibold bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 mb-4 tracking-wide uppercase">
                {{ __('home.services_badge') }}
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-bold text-gray-900 dark:text-white leading-tight">
                {{ __('home.services_heading') }} <span class="gradient-text">{{ __('home.services_heading_span') }}</span>
            </h2>
            <p class="mt-4 text-gray-500 dark:text-gray-400 text-lg max-w-2xl mx-auto">
                {{ __('home.services_subtext') }}
            </p>
            <div class="mt-5 flex justify-center gap-2">
                <span class="block w-10 h-1 rounded-full bg-blue-500"></span>
                <span class="block w-4 h-1 rounded-full bg-purple-500"></span>
                <span class="block w-2 h-1 rounded-full bg-pink-500"></span>
            </div>
        </div>

        @forelse ($services as $service)
        @if ($loop->first)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
        @endif

        <div class="service-card group bg-white dark:bg-gray-900 rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-800 shadow-md hover:shadow-2xl hover:shadow-blue-500/10 reveal flex flex-col">

            <div class="relative h-52 overflow-hidden flex-shrink-0">
                <img
                    src="{{ $service->photo }}"
                    alt="{{ $service->title }}"
                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                    loading="lazy"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/60 via-transparent to-transparent"></div>
                <div class="absolute top-3 left-3">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-600 text-white shadow">
                        {{ $service->service_name }}
                    </span>
                </div>
            </div>

            <div class="p-5 flex flex-col flex-1">
                <h3 class="text-lg font-display font-bold text-gray-900 dark:text-white mb-2 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors line-clamp-1">
                    {{ $service->title }}
                </h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed line-clamp-3 mb-5 flex-1">
                    {!! strip_tags($service->description) !!}
                </p>

                <div class="flex gap-3 mt-auto">

                    <a href="{{ url('service/' . ($service->slug ?? $service->id)) }}"
                       class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border-2 border-blue-600 text-blue-600 dark:text-blue-400 dark:border-blue-500 text-sm font-semibold hover:bg-blue-600 hover:text-white dark:hover:bg-blue-600 dark:hover:text-white transition-all duration-200">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        {{ __('home.btn_details') }}
                    </a>

                    @php
                        $waMsg  = urlencode(__('home.wa_message', ['title' => $service->title]));
                        $waBase = @Helper::setting()->whatsapp ?? 'https://wa.me/';
                        $waLink = rtrim($waBase, '/') . '?text=' . $waMsg;
                    @endphp
                    <a href="{{ $waLink }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl bg-green-500 hover:bg-green-600 text-white text-xs font-semibold transition-all duration-200 shadow-sm hover:shadow-green-500/30 leading-tight text-center">
                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                            <path d="M12.004 2.003C6.465 2.003 2 6.468 2 12.007c0 1.76.455 3.442 1.243 4.914L2 22l5.236-1.208A9.978 9.978 0 0012.004 22c5.539 0 10.004-4.465 10.004-10.003S17.543 2.003 12.004 2.003zm0 18.33a8.297 8.297 0 01-4.232-1.158l-.303-.18-3.106.816.83-3.037-.197-.312A8.3 8.3 0 013.7 12.007c0-4.584 3.72-8.307 8.304-8.307 4.582 0 8.303 3.723 8.303 8.307 0 4.586-3.721 8.326-8.303 8.326z"/>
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
        <div class="text-center py-20">
            <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                <svg class="w-12 h-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <p class="text-gray-500 dark:text-gray-400 text-lg">{{ __('home.services_empty') }}</p>
        </div>
        @endforelse

    </div>
</section>

<section class="py-20 px-4 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-14 reveal">
            <span class="inline-block px-4 py-1.5 rounded-full text-sm font-semibold bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300 mb-4 uppercase tracking-wide">
                {{ __('home.why_badge') }}
            </span>
            <h2 class="text-3xl md:text-4xl font-display font-bold text-gray-900 dark:text-white">
                {{ __('home.why_heading') }} <span class="gradient-text">{{ __('home.why_heading_span') }}</span>{{ __('home.why_heading_suffix') }}
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $features = [
                    ['icon' => '💡', 'title' => __('home.feature_innovative'), 'desc' => __('home.feature_innovative_desc'), 'color' => 'from-blue-500 to-cyan-500'],
                    ['icon' => '⚡', 'title' => __('home.feature_fast'),        'desc' => __('home.feature_fast_desc'),        'color' => 'from-yellow-500 to-orange-500'],
                    ['icon' => '🔒', 'title' => __('home.feature_secure'),      'desc' => __('home.feature_secure_desc'),      'color' => 'from-green-500 to-emerald-500'],
                    ['icon' => '🤝', 'title' => __('home.feature_support'),     'desc' => __('home.feature_support_desc'),     'color' => 'from-purple-500 to-pink-500'],
                ];
            @endphp
            @foreach($features as $f)
            <div class="reveal group p-7 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-xl transition-all duration-300 text-center">
                <div class="w-14 h-14 mx-auto mb-5 rounded-2xl bg-gradient-to-br {{ $f['color'] }} flex items-center justify-center text-2xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                    {{ $f['icon'] }}
                </div>
                <h3 class="text-lg font-display font-bold text-gray-900 dark:text-white mb-2">{{ $f['title'] }}</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">{{ $f['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="ctaSection" class="py-24 px-4 bg-gray-950 relative overflow-hidden">

    <div class="absolute inset-0 pointer-events-none">
        <div class="blob absolute top-0 right-0 w-80 h-80 rounded-full bg-blue-600/20 blur-3xl"></div>
        <div class="blob blob-delay absolute bottom-0 left-0 w-80 h-80 rounded-full bg-purple-600/20 blur-3xl"></div>
    </div>

    <div class="max-w-4xl mx-auto text-center relative z-10 reveal">
        <span class="inline-block mb-5 px-5 py-2 rounded-full bg-white/10 text-white/80 text-sm font-semibold border border-white/10 backdrop-blur-sm">
            {{ __('home.cta_badge') }}
        </span>

        <h2 class="text-3xl md:text-5xl font-display font-black text-white mb-5 leading-tight">
            {{ __('home.cta_heading') }} <span class="gradient-text">{{ __('home.cta_heading_span') }}</span> {{ __('home.cta_heading_suffix') }}
        </h2>
        <p class="text-gray-400 text-lg md:text-xl mb-10 max-w-2xl mx-auto">
            {{ __('home.cta_subtext') }}
        </p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a
                href="{{ url('/service') }}"
                class="inline-flex items-center gap-2 px-8 py-4 rounded-xl border-2 border-white/20 text-white font-semibold text-lg hover:bg-white/10 transition-colors duration-200 focus:outline-none focus:ring-4 focus:ring-white/20"
            >
                {{ __('home.cta_btn_services') }}
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>

@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const revealEls = document.querySelectorAll('.reveal');
    const io = new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); } });
    }, { threshold: 0.12 });
    revealEls.forEach(el => io.observe(el));

    const slides  = document.querySelectorAll('.carousel-slide');
    const dots    = document.querySelectorAll('.dot');
    const prevBtn = document.getElementById('heroPrev');
    const nextBtn = document.getElementById('heroNext');
    if (!slides.length) return;

    let current = 0, timer;

    function goTo(n) {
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
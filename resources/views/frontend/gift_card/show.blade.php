@extends('frontend.layouts.app')

@push('css')
<style>
@keyframes moveName {
    0%, 100% { transform: rotate3d(1, 1, 0, 30deg); }
    25%       { transform: rotate3d(-1, 1, 0, 30deg); }
    50%       { transform: rotate3d(-1, -1, 0, 30deg); }
    70%       { transform: rotate3d(1, -1, 0, 30deg); }
}
@keyframes nameGlow {
    0%   { text-shadow: 2px 2px 5px #f44336; }
    25%  { text-shadow: 2px 2px 5px #00bcd4; }
    50%  { text-shadow: 2px 2px 5px #3F51B5; }
    75%  { text-shadow: 2px 2px 5px #ffeb3b; }
    100% { text-shadow: 2px 2px 5px #9c27b0; }
}
@keyframes floatImage {
    0%   { transform: translateY(-8px); }
    50%  { transform: translateY(8px); }
    100% { transform: translateY(-8px); }
}
@keyframes gradientShift {
    0%, 100% { background-position: 0% 50%; }
    50%       { background-position: 100% 50%; }
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-20px); }
    to   { opacity: 1; transform: translateY(0); }
}

.name__wrapper {
    transform-origin: center center;
    transform-style: preserve-3d;
    animation: moveName 9s linear infinite;
    position: relative;
    height: 65px;
    margin-bottom: 12px;
}
.name__wrapper h2 {
    display: block;
    width: 100%;
    padding: 10px;
    line-height: 1;
    position: absolute;
    animation: nameGlow 9s linear infinite;
    font-weight: 800;
    text-align: center;
    color: #fff;
    font-size: clamp(1.4rem, 5vw, 2.2rem);
}

.fetures__image {
    animation: floatImage 3s ease-in-out infinite;
    width: clamp(140px, 40vw, 224px);
    height: clamp(140px, 40vw, 224px);
    object-fit: contain;
    border-radius: 1rem;
    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
}

.hero-gradient-text {
    background: linear-gradient(135deg, #06b6d4, #3b82f6, #6366f1, #a855f7);
    background-size: 300% 300%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: gradientShift 4s ease infinite;
}

.fade-in-up        { animation: fadeInUp 0.8s ease both; }
.fade-in-down      { animation: fadeInDown 0.6s ease both; }
.fade-in-up-delay  { animation: fadeInUp 0.8s ease 0.2s both; }

#particles-js {
    position: fixed;
    inset: 0;
    z-index: 0;
    pointer-events: none;
}
</style>
@endpush

@section('content')

<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-gray-950 dark:via-slate-900 dark:to-indigo-950">
    <div class="relative min-h-screen overflow-hidden">

        {{-- Dynamic background overlay --}}
        <div class="absolute inset-0 z-0 opacity-85"
            style="background: {{ $giftCard->background_color ?? 'linear-gradient(135deg, #0f172a, #1e1b4b)' }};"></div>

        {{-- Particles --}}
        <div id="particles-js"></div>

        {{-- Decorative blobs --}}
        <div class="absolute inset-0 pointer-events-none z-0 overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 rounded-full blur-3xl opacity-20 bg-gradient-to-br from-pink-500 to-purple-500"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 rounded-full blur-3xl opacity-20 bg-gradient-to-br from-blue-500 to-cyan-400"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] rounded-full blur-3xl opacity-10 bg-indigo-500"></div>
        </div>

        {{-- Main Content --}}
        <div class="relative z-10">

            {{-- Hero Section --}}
            <section class="pt-16 pb-10 px-4">
                <div class="max-w-4xl mx-auto text-center fade-in-up">

                    {{-- Badge --}}
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold mb-6 fade-in-down
                        bg-white/10 border border-white/20 text-white/80 backdrop-blur-md">
                        🎁 গিফট কার্ড
                    </div>

                    {{-- Title --}}
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black leading-tight mb-6">
                        <span class="hero-gradient-text">{{ $giftCard->title }}</span>
                    </h1>

                    {{-- Introduction --}}
                    @if($giftCard->introduction)
                    <p class="text-base sm:text-lg leading-relaxed max-w-2xl mx-auto text-white/60 fade-in-up-delay">
                        {{ $giftCard->introduction }}
                    </p>
                    @endif

                    {{-- Meta Info --}}
                    <div class="flex items-center justify-center gap-6 mt-8 fade-in-up-delay">
                        <div class="flex items-center gap-2 text-sm text-white/50">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <span>{{ number_format($giftCard->views ?? 0) }} বার দেখা হয়েছে</span>
                        </div>

                        <div class="w-px h-4 bg-white/20"></div>

                        <div class="flex items-center gap-2 text-sm text-white/50">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            <span>{{ $giftCard->bottom_text ?? 'গিফট কার্ড' }}</span>
                        </div>
                    </div>

                </div>
            </section>

            {{-- Vue Component Section --}}
            <section class="pb-16 px-4">
                <div class="max-w-7xl mx-auto fade-in-up">
                    @include('partial.frontend_vue_load')
                </div>
            </section>

        </div>
    </div>
</div>

@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof particlesJS === 'undefined') return;
    particlesJS('particles-js', {
        particles: {
            number: { value: 80, density: { enable: true, value_area: 900 } },
            color: { value: "{{ $giftCard->color_code ?? '#ffffff' }}" },
            shape: {
                type: "{{ $giftCard->shape ?? 'circle' }}",
                stroke: { width: 0, color: '#000000' },
                polygon: { nb_sides: 5 }
            },
            opacity: { value: 0.5, random: true, anim: { enable: false, speed: 1, opacity_min: 0.1, sync: false } },
            size: {
                value: {{ $giftCard->font_size ?? 4 }},
                random: true,
                anim: { enable: false, speed: 40, size_min: 0.1, sync: false }
            },
            line_linked: { enable: false },
            move: { enable: true, speed: 3, direction: 'bottom', random: true, straight: false, out_mode: 'out', bounce: false }
        },
        interactivity: {
            detect_on: 'window',
            events: {
                onhover: { enable: true, mode: 'bubble' },
                onclick: { enable: true, mode: 'repulse' },
                resize: true
            },
            modes: {
                bubble: { distance: 300, size: 5, duration: 0.3, opacity: 1, speed: 3 },
                repulse: { distance: 150, duration: 0.4 }
            }
        },
        retina_detect: true
    });
});
</script>
@endpush

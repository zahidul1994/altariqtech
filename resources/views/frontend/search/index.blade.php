@extends('frontend.layouts.app')

@push('css')
<style>
    .reveal { opacity: 0; transform: translateY(28px); transition: opacity .55s ease, transform .55s ease; }
    .reveal.visible { opacity: 1; transform: translateY(0); }

    .result-card { transition: transform .3s ease, box-shadow .3s ease; }
    .result-card:hover { transform: translateY(-5px); }
    .result-card img { transition: transform .45s ease; }
    .result-card:hover img { transform: scale(1.06); }

    .search-input {
        width: 100%;
        padding: .875rem 1.25rem .875rem 3rem;
        border-radius: 9999px;
        border: 2px solid transparent;
        background: rgba(255,255,255,.12);
        backdrop-filter: blur(10px);
        color: #fff;
        font-size: 1rem;
        outline: none;
        transition: border .25s, box-shadow .25s, background .25s;
    }
    .search-input::placeholder { color: rgba(255,255,255,.55); }
    .search-input:focus {
        border-color: rgba(139,92,246,.7);
        background: rgba(255,255,255,.18);
        box-shadow: 0 0 0 4px rgba(139,92,246,.2);
    }

    .tab-pill {
        padding: .45rem 1.25rem;
        border-radius: 9999px;
        font-size: .85rem;
        font-weight: 600;
        border: 1.5px solid transparent;
        cursor: pointer;
        transition: background .2s, color .2s, border-color .2s;
    }
    .tab-pill.active { background: linear-gradient(135deg,#6366f1,#8b5cf6); color: #fff; border-color: transparent; }
    .tab-pill:not(.active) { background: transparent; color: #6b7280; border-color: #d1d5db; }
    .dark .tab-pill:not(.active) { color: #9ca3af; border-color: #374151; }
    .tab-pill:not(.active):hover { border-color: #6366f1; color: #6366f1; }

    .gradient-text {
        background: linear-gradient(135deg,#6366f1 0%,#8b5cf6 50%,#ec4899 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .empty-icon { animation: float 3s ease-in-out infinite; }
    @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
</style>
@endpush

@section('content')

<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-gray-950 dark:via-slate-900 dark:to-indigo-950 pb-24">

    <div class="relative w-full overflow-hidden bg-gradient-to-br from-gray-900 via-indigo-950 to-gray-950" style="min-height:300px;">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-20 -left-20 h-72 w-72 rounded-full bg-indigo-600/20 blur-3xl"></div>
            <div class="absolute -bottom-10 right-10 h-60 w-60 rounded-full bg-purple-600/20 blur-3xl"></div>
        </div>

        <div class="relative z-10 flex flex-col items-center justify-center px-4 py-16 text-center">
            <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 border border-white/20 backdrop-blur-sm">
                <svg class="h-7 w-7 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 111 11a6 6 0 0116 0z"/>
                </svg>
            </div>

            <h1 class="mb-2 text-3xl font-extrabold text-white drop-shadow md:text-4xl">
                @if(request('q'))
                    {{ __('search.title') }}
                    <span class="gradient-text">&ldquo;{{ request('q') }}&rdquo;</span>
                @else
                    {{ __('search.title_plain') }}
                @endif
            </h1>

            @php
                $totalResults = (is_countable($services) ? count($services) : 0) + (is_countable($works) ? count($works) : 0);
            @endphp

            @if(request('q'))
                <p class="mb-6 text-sm text-gray-400">
                    {{ __('search.found') }}
                    <span class="font-semibold text-indigo-300">{{ $totalResults }}</span>
                    {{ $totalResults !== 1 ? __('search.results') : __('search.result') }}
                </p>
            @else
                <p class="mb-6 text-sm text-gray-400">{{ __('search.subtitle') }}</p>
            @endif

            <form method="GET" action="{{ url('search') }}" class="w-full max-w-xl" id="searchForm">
                <div class="relative flex items-center gap-3">
                    <div class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2">
                        <svg class="h-5 w-5 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 111 11a6 6 0 0116 0z"/>
                        </svg>
                    </div>

                    <input
                        type="search"
                        name="q"
                        id="searchInput"
                        value="{{ request('q') }}"
                        placeholder="{{ __('search.placeholder') }}"
                        class="search-input"
                        autocomplete="off"
                    >

                    <button type="submit"
                        class="flex-shrink-0 inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-500/30 transition hover:from-indigo-600 hover:to-purple-700 focus:outline-none focus:ring-4 focus:ring-indigo-500/30">
                        {{ __('search.btn_search') }}
                    </button>
                </div>

                <div class="mt-4 flex flex-wrap justify-center gap-2">
                    <a href="{{ url('search') }}?q={{ urlencode(request('q','')) }}"
                       class="tab-pill {{ !request('category') ? 'active' : '' }}">{{ __('search.tab_all') }}</a>
                    <a href="{{ url('search') }}?q={{ urlencode(request('q','')) }}&category=servive"
                       class="tab-pill {{ request('category') === 'servive' ? 'active' : '' }}">{{ __('search.tab_services') }}</a>
                    <a href="{{ url('search') }}?q={{ urlencode(request('q','')) }}&category=work"
                       class="tab-pill {{ request('category') === 'work' ? 'active' : '' }}">{{ __('search.tab_works') }}</a>
                </div>
            </form>
        </div>
    </div>

    <div class="container mx-auto mt-10 max-w-6xl px-4">

        @if(request('q') && $totalResults === 0)
            <div class="flex flex-col items-center justify-center py-24 text-center reveal">
                <svg class="empty-icon mb-6 h-20 w-20 text-indigo-200 dark:text-indigo-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h2 class="mb-2 text-2xl font-bold text-gray-700 dark:text-gray-300">{{ __('search.no_results_heading') }}</h2>
                <p class="text-gray-500 dark:text-gray-500">{{ __('search.no_results_text') }}</p>
                <a href="{{ url('service') }}"
                   class="mt-6 inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-3 text-sm font-bold text-white shadow hover:from-indigo-600 hover:to-purple-700 transition">
                    {{ __('search.btn_browse') }}
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

        @else

            @if(!request('category') || request('category') === 'servive')
                @if(is_countable($services) && count($services) > 0)
                <div class="mb-10 reveal">
                    <div class="mb-5 flex items-center gap-3">
                        <span class="inline-block h-6 w-1 rounded-full bg-gradient-to-b from-indigo-500 to-purple-600"></span>
                        <h2 class="text-xl font-bold text-gray-800 dark:text-white">{{ __('search.section_services') }}
                            <span class="ml-2 rounded-full bg-indigo-100 dark:bg-indigo-900/40 px-2.5 py-0.5 text-sm text-indigo-600 dark:text-indigo-300">{{ count($services) }}</span>
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($services as $service)
                        <a href="{{ url('service/'.$service->slug) }}"
                           class="result-card reveal group flex flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm hover:shadow-xl hover:shadow-indigo-500/10 dark:border-gray-800 dark:bg-gray-900">
                            <div class="aspect-[16/9] overflow-hidden bg-gray-100 dark:bg-gray-800">
                                <img src="{{ $service->photo }}"
                                     alt="{{ $service->service_name }}"
                                     class="h-full w-full object-cover"
                                     loading="lazy"
                                     onerror="this.src='https://placehold.co/640x360/e0e7ff/818cf8?text=Service'">
                            </div>
                            <div class="flex flex-1 flex-col p-5">
                                <span class="mb-2 inline-flex w-fit items-center gap-1 rounded-full bg-indigo-50 dark:bg-indigo-900/30 px-2.5 py-0.5 text-xs font-semibold text-indigo-600 dark:text-indigo-300">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    {{ __('search.badge_service') }}
                                </span>
                                <h3 class="mb-1.5 line-clamp-2 text-base font-bold leading-snug text-gray-900 transition-colors group-hover:text-indigo-600 dark:text-white dark:group-hover:text-indigo-400">
                                    {{ $service->service_name }}
                                </h3>
                                @if($service->short_description)
                                <p class="mb-4 line-clamp-2 flex-1 text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                                    {{ $service->short_description }}
                                </p>
                                @endif
                                <div class="mt-auto flex items-center justify-between border-t border-gray-100 dark:border-gray-800 pt-3">
                                    <span class="flex items-center gap-1.5 text-xs text-gray-400 dark:text-gray-500">
                                        <svg class="h-3.5 w-3.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="3" y="4" width="18" height="18" rx="4" stroke-width="1.5"/><path d="M16 2v4M8 2v4M3 10h18" stroke-width="1.5"/>
                                        </svg>
                                        {{ $service->created_at->format('M d, Y') }}
                                    </span>
                                    <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 group-hover:underline">
                                        {{ __('search.btn_view') }}
                                    </span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            @endif

            @if(!request('category') || request('category') === 'work')
                @if(is_countable($works) && count($works) > 0)
                <div class="mb-10 reveal">
                    <div class="mb-5 flex items-center gap-3">
                        <span class="inline-block h-6 w-1 rounded-full bg-gradient-to-b from-pink-500 to-rose-500"></span>
                        <h2 class="text-xl font-bold text-gray-800 dark:text-white">{{ __('search.section_works') }}
                            <span class="ml-2 rounded-full bg-pink-100 dark:bg-pink-900/40 px-2.5 py-0.5 text-sm text-pink-600 dark:text-pink-300">{{ count($works) }}</span>
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach($works as $work)
                        <a href="{{ url('gallery/'.$work->slug) }}"
                           class="result-card reveal group overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm hover:shadow-xl hover:shadow-pink-500/10 dark:border-gray-800 dark:bg-gray-900">
                            <div class="aspect-[4/3] overflow-hidden bg-gray-100 dark:bg-gray-800">
                                <img src="{{ $work->photo }}"
                                     alt="{{ $work->title }}"
                                     class="h-full w-full object-cover"
                                     loading="lazy"
                                     onerror="this.src='https://placehold.co/600x400/fce7f3/f472b6?text=Work'">
                            </div>
                            <div class="p-4">
                                <span class="mb-2 inline-flex w-fit items-center gap-1 rounded-full bg-pink-50 dark:bg-pink-900/30 px-2.5 py-0.5 text-xs font-semibold text-pink-600 dark:text-pink-300">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ __('search.badge_work') }}
                                </span>
                                <h3 class="mb-1.5 line-clamp-2 text-sm font-bold leading-snug text-gray-900 transition-colors group-hover:text-pink-600 dark:text-white dark:group-hover:text-pink-400">
                                    {{ $work->title }}
                                </h3>
                                @if($work->introduction)
                                <p class="line-clamp-2 text-xs leading-relaxed text-gray-500 dark:text-gray-400">
                                    {{ Str::limit(strip_tags($work->introduction), 80) }}
                                </p>
                                @endif
                                <div class="mt-3 flex items-center justify-between border-t border-gray-100 dark:border-gray-800 pt-3">
                                    <span class="text-xs text-gray-400 dark:text-gray-500">{{ $work->created_at->format('M d, Y') }}</span>
                                    <span class="text-xs font-semibold text-pink-600 dark:text-pink-400 group-hover:underline">{{ __('search.btn_view') }}</span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            @endif

            @if(!request('q'))
            <div class="flex flex-col items-center justify-center py-24 text-center reveal">
                <svg class="empty-icon mb-6 h-20 w-20 text-indigo-200 dark:text-indigo-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M21 21l-4.35-4.35M17 11A6 6 0 111 11a6 6 0 0116 0z"/>
                </svg>
                <h2 class="mb-2 text-2xl font-bold text-gray-700 dark:text-gray-300">{{ __('search.prompt_heading') }}</h2>
                <p class="text-gray-500 dark:text-gray-500">{{ __('search.prompt_text') }}</p>
            </div>
            @endif

        @endif
    </div>
</div>

@endsection

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const revealEls = document.querySelectorAll('.reveal');
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); }
            });
        }, { threshold: 0.08 });
        revealEls.forEach(el => io.observe(el));

        const input = document.getElementById('searchInput');
        if (input && !input.value) input.focus();
    });
</script>
@endpush

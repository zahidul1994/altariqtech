@extends('frontend.layouts.app')

@push('css')
    <style>
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .gallery-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .gallery-card:hover {
            transform: translateY(-4px);
        }

        .gallery-card img {
            transition: transform 0.4s ease;
        }

        .gallery-card:hover img {
            transform: scale(1.06);
        }
    </style>
@endpush

@section('content')

    <div
        class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-purple-50 pb-20 dark:from-gray-950 dark:via-gray-900 dark:to-gray-950">
        <div class="relative w-full overflow-hidden bg-gradient-to-br from-gray-900 via-blue-950 to-gray-950"
            style="min-height:260px;">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_rgba(99,102,241,0.25),_transparent_60%)]">
            </div>
            <div class="relative z-10 flex flex-col items-center justify-center px-4 py-20 text-center">
                <h1 class="mb-3 text-3xl font-extrabold text-white drop-shadow-lg md:text-5xl">{{ $gallery->page_name }}</h1>
                <p class="max-w-xl text-base text-gray-300 md:text-lg">{{ $gallery->introduction }}</p>
            </div>
        </div>

        <div class="container mx-auto mt-10 max-w-6xl px-4">

            {{-- Gallery Grid --}}
            @if ($galleries->count() > 0)
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($galleries as $gallery)
                        <div
                            class="gallery-card reveal overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm hover:shadow-xl hover:shadow-blue-500/10 dark:border-gray-800 dark:bg-gray-900">

                            <a href="{{ url('gallery/' . $gallery->slug) }}"
                                class="block aspect-[4/3] overflow-hidden bg-gray-100 dark:bg-gray-800">
                                <img src="{{ $gallery->photo }}" alt="{{ $gallery->title }}"
                                    class="h-full w-full object-cover" loading="lazy"
                                    onerror="this.src='https://placehold.co/600x400/e2e8f0/94a3b8?text=No+Image'" />
                            </a>
                            <a href="{{ url('gallery/' . $gallery->slug) }}">
                                <div class="p-5">
                                    <h3
                                        class="mb-2 line-clamp-2 text-base font-bold leading-snug text-gray-900 dark:text-white sm:text-lg">
                                        <a href="{{ url('gallery/' . $gallery->slug) }}"
                                            class="transition-colors hover:text-indigo-600 dark:hover:text-indigo-400">
                                            {{ $gallery->title }}
                                        </a>
                                    </h3>

                                    @if ($gallery->description)
                                        <p
                                            class="mb-4 line-clamp-2 text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                                            {{ Str::limit(strip_tags($gallery->description), 100) }}
                                        </p>
                                    @endif

                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-gray-400 dark:text-gray-500">
                                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="3" y="4" width="18" height="18" rx="4" stroke-width="1.5"/>
                                            <path d="M16 2v4M8 2v4M3 10h18" stroke-width="1.5"/>
                                        </svg> {{ $gallery->created_at->format('M d, Y') }}
                                        </span>

                                        <a href="{{ url('gallery/' . $gallery->slug) }}"
                                            class="text-xs text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300">
                                            
                                        </a>

                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-10 flex justify-center">
                    {{ $galleries->links('vendor.pagination.tailwind') }}
                </div>
            @else
                {{-- Empty State --}}
                <div class="flex flex-col items-center justify-center py-24 text-center">
                    <svg class="mb-4 h-16 w-16 text-gray-300 dark:text-gray-700" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <p class="text-lg font-medium text-gray-400 dark:text-gray-600">No gallery items found</p>
                </div>
            @endif

        </div>

         @php $faqs = json_decode($gallery->faqs, true); @endphp
        @if(!empty($faqs))
        <div class="mb-8 reveal rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 shadow-sm p-8">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                <span class="inline-block w-1 h-6 rounded-full bg-gradient-to-b from-purple-500 to-pink-500"></span>
                {{ __('service.faq_heading') }}
            </h2>
            <div class="space-y-3">
                @foreach($faqs as $i => $faq)
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <button type="button" onclick="toggleFaq({{ $i }})"
                        class="w-full flex items-center justify-between gap-4 px-5 py-4 text-left bg-gray-50 dark:bg-gray-800 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                        <span class="font-semibold text-gray-900 dark:text-white">{{ $faq['question'] ?? '' }}</span>
                        <svg id="faq-icon-{{ $i }}" class="w-5 h-5 flex-shrink-0 text-gray-400 dark:text-gray-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div id="faq-answer-{{ $i }}" class="faq-answer px-5">
                        <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed py-4">{{ $faq['answer'] ?? '' }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const revealEls = document.querySelectorAll('.reveal');
            const io = new IntersectionObserver((entries) => {
                entries.forEach(e => {
                    if (e.isIntersecting) {
                        e.target.classList.add('visible');
                        io.unobserve(e.target);
                    }
                });
            }, {
                threshold: 0.08
            });
            revealEls.forEach(el => io.observe(el));
        });
            function toggleFaq(index) {
        const answer = document.getElementById('faq-answer-' + index);
        const icon   = document.getElementById('faq-icon-' + index);
        const isOpen = answer.classList.contains('open');
        document.querySelectorAll('.faq-answer').forEach(a => a.classList.remove('open'));
        document.querySelectorAll('[id^="faq-icon-"]').forEach(i => i.style.transform = '');
        if (!isOpen) {
            answer.classList.add('open');
            icon.style.transform = 'rotate(180deg)';
        }
    }
    </script>
@endpush

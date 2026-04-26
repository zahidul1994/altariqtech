@extends('frontend.layouts.app')
@push('css')

@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-gray-950 dark:via-slate-900 dark:to-indigo-950">

    @if(isset($writers) && $writers->count() > 0)
    <section class="relative py-20">
        <div class="container mx-auto px-4">

            {{-- Section Title --}}
            <div class="text-center mb-16">
                <span class="inline-flex items-center gap-2 px-6 py-3 mb-5 bg-white/60 dark:bg-white/10 backdrop-blur-xl rounded-full border border-white/40 shadow-lg text-sm font-bold text-slate-700 dark:text-slate-300">
                    <svg class="w-5 h-5 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    সকল লেখক
                </span>
                <h2 class="text-4xl lg:text-5xl font-black mb-4">
                    <span class="bg-gradient-to-r from-cyan-600 to-indigo-600 dark:from-cyan-400 dark:to-indigo-400 text-transparent bg-clip-text">
                        আমাদের লেখক দল
                    </span>
                </h2>
                <div class="mt-4 flex justify-center gap-2">
                    <span class="w-3 h-3 bg-cyan-500 rounded-full animate-bounce"></span>
                    <span class="w-3 h-3 bg-blue-500 rounded-full animate-bounce" style="animation-delay: 0.1s;"></span>
                    <span class="w-3 h-3 bg-indigo-500 rounded-full animate-bounce" style="animation-delay: 0.2s;"></span>
                </div>
            </div>

            {{-- Writers Grid --}}
            <div class="grid grid-cols-1 items-stretch gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach($writers as $writer)
                    <article class="flex h-full flex-col overflow-hidden rounded-3xl border border-slate-200/70 bg-white/90 shadow-lg transition duration-300 hover:-translate-y-1 hover:shadow-2xl dark:border-gray-700/60 dark:bg-gray-800/80">

                        {{-- Top Banner --}}
                        <div class="h-24 bg-gradient-to-r from-cyan-500 via-blue-500 to-indigo-500"></div>

                        {{-- Card Body --}}
                        <div class="flex flex-1 flex-col px-5 pb-5">
                            {{-- Avatar --}}
                            <div class="-mt-12 flex justify-center">
                                <div class="rounded-full bg-gradient-to-r from-cyan-500 via-blue-500 to-indigo-500 p-1 shadow-xl ring-4 ring-white dark:ring-gray-800">
                                    @if($writer->image)
                                        <img
                                            src="{{ Storage::url($writer->image) }}"
                                            alt="{{ $writer->name }}"
                                            class="h-24 w-24 rounded-full object-cover"
                                        >
                                    @else
                                        <div class="flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br from-cyan-500 to-indigo-600">
                                            <span class="text-3xl font-black text-white">
                                                {{ strtoupper(substr($writer->name ?? 'A', 0, 1)) }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Content --}}
                            <div class="mt-4 flex flex-1 flex-col items-center text-center">
                                <h3 class="w-full break-words text-lg font-black text-slate-800 dark:text-white">
                                    {{ $writer->name }}
                                </h3>

                                @if($writer->username)
                                    <p class="mt-1 text-sm font-medium text-slate-500 dark:text-slate-400">
                                        {{ '@' . $writer->username }}
                                    </p>
                                @endif

                                @if(@$writer->profile->position)
                                    <p class="mt-3 min-h-[44px] text-sm font-semibold leading-6 text-cyan-600 dark:text-cyan-400">
                                        {{ $writer->profile->position }}
                                    </p>
                                @else
                                    <div class="mt-3 min-h-[44px]"></div>
                                @endif

                                {{-- Badges --}}
                                @if(@$writer->profile->gender || @$writer->profile->country)
                                    <div class="mt-3 flex flex-wrap justify-center gap-2">
                                        @if(@$writer->profile->gender)
                                            <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-bold text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                                {{ $writer->profile->gender }}
                                            </span>
                                        @endif

                                        @if(@$writer->profile->country)
                                            <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-bold text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300">
                                                {{ $writer->profile->country }}
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                {{-- Social Icons --}}
                                <div class="mt-4 flex flex-wrap justify-center gap-2">
                                    @if(@$writer->profile->facebook_link)
                                        <a href="{{ $writer->profile->facebook_link }}" target="_blank" rel="noopener noreferrer"
                                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600 transition hover:-translate-y-0.5 hover:bg-blue-600 hover:text-white dark:bg-blue-900/40 dark:text-blue-400"
                                            aria-label="Facebook">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                    @endif

                                    @if(@$writer->profile->developer_link_link)
                                        <a href="{{ $writer->profile->developer_link_link }}" target="_blank" rel="noopener noreferrer"
                                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-700 transition hover:-translate-y-0.5 hover:bg-slate-800 hover:text-white dark:bg-gray-700 dark:text-gray-300"
                                            aria-label="developer_link">
                                            <i class="fab fa-developer_link"></i>
                                        </a>
                                    @endif

                                    @if(@$writer->profile->linkedin_link)
                                        <a href="{{ $writer->profile->linkedin_link }}" target="_blank" rel="noopener noreferrer"
                                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-100 text-sky-600 transition hover:-translate-y-0.5 hover:bg-sky-600 hover:text-white dark:bg-sky-900/40 dark:text-sky-400"
                                            aria-label="LinkedIn">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    @endif

                                    @if(@$writer->profile->youtube_link)
                                        <a href="{{ $writer->profile->youtube_link }}" target="_blank" rel="noopener noreferrer"
                                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-100 text-red-600 transition hover:-translate-y-0.5 hover:bg-red-600 hover:text-white dark:bg-red-900/40 dark:text-red-400"
                                            aria-label="YouTube">
                                            <i class="fab fa-youtube"></i>
                                        </a>
                                    @endif

                                    @if(@$writer->profile->whatsapp_number_link)
                                        <a href="{{ $writer->profile->whatsapp_number_link }}" target="_blank" rel="noopener noreferrer"
                                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100 text-green-700 transition hover:-translate-y-0.5 hover:bg-green-600 hover:text-white dark:bg-green-900/40 dark:text-green-300"
                                            aria-label="whatsapp_number">
                                            <i class="fas fa-briefcase"></i>
                                        </a>
                                    @endif
                                </div>

                                {{-- Profile Button --}}
                                <div class="mt-5 w-full border-t border-slate-200 pt-4 dark:border-gray-700">
                                    <a href="{{ url('author/' . $writer->username) }}"
                                        class="inline-flex items-center gap-2 text-sm font-black text-cyan-600 transition hover:gap-3 dark:text-cyan-400">
                                        প্রোফাইল দেখুন
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($writers->hasPages())
            <div class="mt-12 flex justify-center">
                {{ $writers->links() }}
            </div>
            @endif

        </div>
    </section>
    @endif

</div>
@endsection

@push('js')

@endpush
@extends('frontend.layouts.app')
@push('styles')
    <style>
        /* Animated Blob Keyframes */
        @keyframes blob {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }
        }

        .animate-blob {
            animation: blob 20s infinite;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }

        .content-section img {
            @apply rounded-xl shadow-lg my-6;
        }

        .content-section h2 {
            @apply text-2xl font-bold mt-8 mb-4;
        }

        .content-section p {
            @apply mb-4;
        }

        /* Calendar Styles */
        .calendar-day {
            @apply w-10 h-10 flex items-center justify-center rounded-lg text-sm font-medium transition-all duration-200 cursor-pointer;
        }

        .calendar-day:hover:not(.disabled):not(.empty) {
            @apply bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 scale-110;
        }

        .calendar-day.selected {
            @apply bg-gradient-to-br from-purple-500 to-blue-600 text-white shadow-lg scale-110;
        }

        .calendar-day.today {
            @apply border-2 border-purple-500 dark:border-purple-400 font-bold;
        }

        .calendar-day.disabled {
            @apply text-gray-300 dark:text-gray-700 cursor-not-allowed;
        }

        .calendar-day.empty {
            @apply cursor-default;
        }

        .calendar-day.has-post {
            @apply relative;
        }

        .calendar-day.has-post::after {
            content: '';
            @apply absolute bottom-1 left-1/2 transform -translate-x-1/2 w-1.5 h-1.5 bg-purple-500 dark:bg-purple-400 rounded-full;
        }

        .calendar-weekday {
            @apply text-center text-xs font-semibold text-gray-600 dark:text-gray-400 py-2;
        }
    </style>
@endpush
@section('content')
    <div
        class="relative min-h-screen overflow-hidden bg-gradient-to-b from-white to-gray-50 dark:from-gray-950 dark:to-gray-900">
        <!-- Animated Background Gradient Effect -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div
                class="animate-blob absolute -left-1/2 -top-1/2 h-full w-full rounded-full bg-gradient-to-br from-blue-400/20 via-purple-400/20 to-pink-400/20 blur-3xl dark:from-blue-600/20 dark:via-purple-600/20 dark:to-pink-600/20">
            </div>
            <div
                class="animate-blob animation-delay-2000 absolute -bottom-1/2 -right-1/2 h-full w-full rounded-full bg-gradient-to-tl from-pink-400/20 via-purple-400/20 to-blue-400/20 blur-3xl dark:from-pink-600/20 dark:via-purple-600/20 dark:to-blue-600/20">
            </div>
            <div
                class="animate-blob animation-delay-4000 absolute left-1/2 top-1/2 h-3/4 w-3/4 -translate-x-1/2 -translate-y-1/2 transform rounded-full bg-gradient-to-br from-purple-400/10 via-blue-400/10 to-pink-400/10 blur-3xl dark:from-purple-600/10 dark:via-blue-600/10 dark:to-pink-600/10">
            </div>
        </div>

        <!-- Hero Section with Title, Date & Short Intro -->
        <section class="relative overflow-hidden py-16">
            <div
                class="absolute inset-0 bg-gradient-to-r from-blue-600/5 to-purple-600/5 dark:from-blue-600/10 dark:to-purple-600/10">
            </div>
            <div class="container relative z-10 mx-auto px-4">
                <div class="mx-auto max-w-4xl pt-4 text-center">
                    <h1
                        class="mb-6 bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-center text-4xl font-black leading-tight text-transparent dark:from-blue-400 dark:to-purple-400 md:text-5xl lg:text-6xl">
                        {{ @$blog->title }}
                    </h1>

                    <!-- Meta Info -->
                    <div class="mb-8 flex flex-wrap items-center justify-center gap-6 text-gray-600 dark:text-gray-400">
                        <div class="flex items-center space-x-2">
                            <svg class="h-5 w-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="font-medium">{{ Helper::bnDate(@$blog->publish_date) }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="h-5 w-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="font-medium">{{ Helper::bnTime($blog->created_at->format('H:i')) }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="h-5 w-5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <span class="font-medium">{{ Helper::bnNumber($blog->views) }} views</span>
                        </div>
                    </div>

                    <!-- Feature Image -->
                    @if (@$blog->photo)
                        <div class="mb-8 overflow-hidden rounded-2xl shadow-2xl">
                            <img src="{{ @$blog->photo }}" alt="{{ @$blog->title }}" class="h-auto mx-auto object-contain rounded-2xl">
                        </div>
                    @endif

                    <!-- Short Introduction -->
                    <p
                        class="mx-auto max-w-3xl text-center text-lg leading-relaxed text-gray-600 dark:text-gray-300 md:text-xl">
                        {{ @$blog->introduction }}
                    </p>

                    <!-- Social Share Buttons -->
                    <div class="mt-8 flex items-center justify-center space-x-3">
                        <span class="text-sm font-semibold text-gray-600 dark:text-gray-400">শেয়ার:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                            target="_blank"
                            class="flex h-10 w-10 transform items-center justify-center rounded-full bg-blue-600 text-white shadow-lg transition-all duration-300 hover:scale-110 hover:bg-blue-700">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}&title={{ urlencode(@$blog->meta_title) }}"
                            target="_blank"
                            class="flex h-10 w-10 transform items-center justify-center rounded-full bg-blue-700 text-white shadow-lg transition-all duration-300 hover:scale-110 hover:bg-blue-800">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                            </svg>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode(@$blog->meta_title) }}"
                            target="_blank"
                            class="flex h-10 w-10 transform items-center justify-center rounded-full bg-sky-500 text-white shadow-lg transition-all duration-300 hover:scale-110 hover:bg-sky-600">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                            </svg>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode(@$blog->meta_title . ' ' . url()->current()) }}"
                            target="_blank"
                            class="flex h-10 w-10 transform items-center justify-center rounded-full bg-green-500 text-white shadow-lg transition-all duration-300 hover:scale-110 hover:bg-green-600">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content Section with Two Columns -->
        <section class="relative z-10 py-16">
            <div class="container mx-auto px-4">
                <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 lg:grid-cols-3">

                    <!-- Left Column - Blog Content -->
                    <div class="space-y-8 lg:col-span-2">
                        @if (@$blog->description)
                            <!-- Main Content Card -->
                            <div
                                class="overflow-hidden rounded-2xl border border-gray-100 bg-white/80 shadow-xl backdrop-blur-xl dark:border-gray-700/50 dark:bg-gray-800/80">
                                <div class="p-1 lg:p-2">
                                    <div class="prose prose-lg dark:prose-invert content-section max-w-none">
                                        <div class="leading-relaxed text-gray-700 dark:text-gray-300 ck-content">
                                            {!! @$blog->description !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="h-1 bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500"></div>
                            </div>
                        @endif

                        <div class="rounded-2xl border border-gray-100 bg-white/80 p-6 shadow-xl backdrop-blur-xl dark:border-gray-700/50 dark:bg-gray-800/80">
                            <h3 class="mb-4 flex items-center text-xl font-bold text-gray-900 dark:text-white">
                                <svg class="mr-2 h-6 w-6 text-blue-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                                ট্যাগ সমূহ
                            </h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($blogCategorys as $key => $category)
                                    <a href="{{ url('category/' . $category->slug) }}"
                                        class="rounded-full bg-blue-100 px-4 py-2 text-sm font-medium text-blue-700 transition-colors hover:bg-blue-200 dark:bg-blue-900/30 dark:text-blue-300 dark:hover:bg-blue-900/50">{{ $category->category_name }}</a>
                                @endforeach
                            </div>
                        </div>
                        <!-- Author Section -->
                        <div
                            class="overflow-hidden rounded-2xl border border-blue-100 bg-gradient-to-br from-blue-50 to-purple-50 shadow-xl backdrop-blur-xl dark:border-gray-700/50 dark:from-gray-800/80 dark:to-gray-900/80">
                            <div class="p-8">
                                <h3 class="mb-6 flex items-center text-2xl font-bold text-gray-900 dark:text-white">
                                    <svg class="mr-3 h-7 w-7 text-blue-600 dark:text-blue-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    লেখক সম্পর্কে
                                </h3>
                                <div class="flex flex-col gap-6 md:flex-row">
                                    <!-- Author Image -->
                                    <div class="flex-shrink-0">
                                        <div class="relative">
                                            <img src="{{ Storage::url(@$author->image) ?? 'https://ui-avatars.com/api/?name=' . urlencode(@$author->name ?? 'Author') . '&size=120&background=3b82f6&color=fff' }}"
                                                alt="{{ @$author->name ?? 'Author' }}"
                                                class="h-32 w-32 rounded-2xl object-cover shadow-xl ring-4 ring-white dark:ring-gray-700">
                                            <div
                                                class="absolute -bottom-2 -right-2 rounded-lg bg-gradient-to-br from-blue-500 to-purple-600 p-2 shadow-lg">
                                                <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Author Info -->
                                    <div class="flex-1">
                                        <h4 class="mb-2 text-2xl font-bold text-gray-900 dark:text-white">
                                            {{ @$author->name ?? 'Unknown Author' }}</h4>

                                        <!-- Contact Info -->
                                        <div class="mb-4 flex flex-wrap gap-4">
                                            @if (@$author->phone)

                                            @if(@$author->hide_numnber==0)

                                                <a href="tel:{{Str::mask(@$author->phone, '*', 3, 4) }}"
                                                    class="flex items-center space-x-2 text-gray-600 transition-colors hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                    </svg>
                                                    <span class="font-medium">{{Str::mask(@$author->phone, '*', 3, 4) }}</span>
                                                </a>
                                                @else
                                                <a href="tel:{{ @$author->phone }}"
                                                    class="flex items-center space-x-2 text-gray-600 transition-colors hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                    </svg>
                                                    <span class="font-medium">{{ @$author->phone }}</span>
                                            @endif
                                            @endif

                                            @if (@$author->email)
                                                <a href="mailto:{{ @$author->email }}"
                                                    class="flex items-center space-x-2 text-gray-600 transition-colors hover:text-purple-600 dark:text-gray-400 dark:hover:text-purple-400">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                    </svg>
                                                    <span class="font-medium">{{ @$author->email }}</span>
                                                </a>
                                            @endif
                                        </div>

                                        <!-- Author Bio -->
                                    <p class="mb-4 leading-relaxed text-gray-700 dark:text-gray-300">
                                        {{ Str::limit(strip_tags(@$author->profile->description ?? 'একজন প্রতিশ্রুতিবদ্ধ লেখক যিনি তথ্যসমৃদ্ধ এবং আকর্ষণীয় কন্টেন্ট তৈরিতে বিশেষজ্ঞ। পাঠকদের জন্য মূল্যবান তথ্য এবং অন্তর্দৃষ্টি শেয়ার করতে ভালোবাসেন।'), 200) }}
                                    </p>

                                        <!-- Author Stats -->
                                        <div class="mb-4 flex flex-wrap gap-4">
                                            <div
                                                class="flex items-center space-x-2 rounded-lg bg-white px-4 py-2 shadow-sm dark:bg-gray-700">
                                                <svg class="h-5 w-5 text-blue-500" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                <span
                                                    class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ Helper::bnNumber(@$author->blogs_count ?? 0) }}
                                                    টি পোস্ট</span>
                                            </div>
                                            <div
                                                class="flex items-center space-x-2 rounded-lg bg-white px-4 py-2 shadow-sm dark:bg-gray-700">
                                                <svg class="h-5 w-5 text-purple-500" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <span
                                                    class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $author->created_at->diffForHumans() }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Follow Button -->
                                        <a href="{{ url('author',@$author->username ?? '#') }}" target="_blank"
                                           class="transform rounded-lg bg-gradient-to-r from-blue-500 to-purple-600 px-6 py-2.5 font-semibold text-white shadow-lg transition-all duration-300 hover:scale-105 hover:from-blue-600 hover:to-purple-700 hover:shadow-xl">
                                            লেখককে অনুসরণ করুন
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                      <div class="mx-auto mb-8 max-w-7xl px-4">
    <div class="text-center">
        <h2
            class="mb-3 bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-3xl font-black text-transparent dark:from-blue-400 dark:to-purple-400 md:text-4xl">
            আরো পড়ুন
        </h2>
        <p class="text-lg text-gray-600 dark:text-gray-400">আমাদের সর্বশেষ এবং জনপ্রিয় ব্লগ
            পোস্টসমূহ</p>
    </div>

    <div class="mt-8 space-y-4">
        @foreach ($latestBlogs as $key => $rblog)
            <a href="{{ url('blog/'. $rblog->slug) }}"
               class="block">
                <div class="group relative overflow-hidden rounded-2xl shadow-2xl transition-all duration-300 hover:scale-[1.02] hover:shadow-3xl">
                    <div class="aspect-[21/9] w-full overflow-hidden bg-gray-200 dark:bg-gray-800">
                        <img src="{{ $rblog->photo }}" 
                             alt="{{ $rblog->title }}"
                             class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent p-6 flex flex-col justify-end">
                        <h3 class="text-xl font-bold text-white line-clamp-2 sm:text-2xl transition-transform duration-300 group-hover:translate-y-[-4px]">
                            {{ $rblog->title }}
                        </h3>
                        <div class="mt-2 flex items-center gap-4 text-sm text-gray-200">
                            <span class="flex items-center gap-1">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ Helper::bnDate($rblog->publish_date) }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                {{ Helper::bnNumber($rblog->views) }}
                            </span>
                        </div>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
   </div>

                    </div>

                    <!-- Right Column - Sidebar -->
                    <div class="space-y-6">

                        <!-- Categories Card -->
                        <div
                            class="sticky top-6 rounded-2xl border border-gray-100 bg-white/80 p-6 shadow-xl backdrop-blur-xl dark:border-gray-700/50 dark:bg-gray-800/80">
                            <h3 class="mb-4 flex items-center text-xl font-bold text-gray-900 dark:text-white">
                                <svg class="mr-2 h-6 w-6 text-blue-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                                </svg>
                                ক্যাটেগরিস
                            </h3>
                            <ul class="space-y-3">
                                @foreach ($allCategorys as $category)
                                    <li>
                                        <a href="{{ url('category/' . $category->slug) }}"
                                            class="group flex items-center justify-between rounded-lg p-3 transition-colors hover:bg-blue-50 dark:hover:bg-blue-900/20">
                                            <span
                                                class="font-medium text-gray-700 group-hover:text-blue-600 dark:text-gray-300 dark:group-hover:text-blue-400">{{ $category->category_name }}</span>
                                            <span
                                                class="rounded-full bg-blue-100 px-2 py-1 text-xs text-blue-700 dark:bg-blue-900/50 dark:text-blue-300">{{ Helper::countBlog($category->id) }}</span>
                                        </a>
                                    </li>
                                @endforeach

                            </ul>
                        </div>

                        <!-- Calendar Widget -->
                        <div
                            class="rounded-2xl border border-gray-100 bg-white/80 p-6 shadow-xl backdrop-blur-xl dark:border-gray-700/50 dark:bg-gray-800/80">
                            <div class="mb-4 flex items-center justify-between">
                                <h3 class="flex items-center text-xl font-bold text-gray-900 dark:text-white">
                                    <svg class="mr-2 h-6 w-6 text-purple-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    অনুসন্ধান করুন
                                </h3>
                            </div>

                            <!-- Calendar Header -->
                            <div class="mb-4 flex items-center justify-between">
                                <button onclick="prevMonth()"
                                    class="group rounded-lg p-2 transition-colors hover:bg-purple-100 dark:hover:bg-purple-900/30">
                                    <svg class="h-5 w-5 text-gray-600 group-hover:text-purple-600 dark:text-gray-400 dark:group-hover:text-purple-400"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>
                                <span id="currentMonth" class="text-lg font-bold text-gray-900 dark:text-white"></span>
                                <button onclick="nextMonth()"
                                    class="group rounded-lg p-2 transition-colors hover:bg-purple-100 dark:hover:bg-purple-900/30">
                                    <svg class="h-5 w-5 text-gray-600 group-hover:text-purple-600 dark:text-gray-400 dark:group-hover:text-purple-400"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Calendar Weekdays -->
                            <div class="mb-2 grid grid-cols-7 gap-1">
                                <div class="calendar-weekday">Su</div>
                                <div class="calendar-weekday">Mo</div>
                                <div class="calendar-weekday">Tu</div>
                                <div class="calendar-weekday">We</div>
                                <div class="calendar-weekday">Th</div>
                                <div class="calendar-weekday">Fr</div>
                                <div class="calendar-weekday">Sa</div>
                            </div>

                            <!-- Calendar Grid -->
                            <div id="calendarGrid" class="grid grid-cols-7 gap-1"></div>

                            <!-- Selected Date Display -->
                            <div id="selectedDateDisplay"
                                class="mt-4 hidden border-t border-gray-200 pt-4 dark:border-gray-700">
                                <p class="mb-2 text-sm text-gray-600 dark:text-gray-400">নির্বাচিত তারিখ:</p>
                                <p id="selectedDateText"
                                    class="text-lg font-semibold text-purple-600 dark:text-purple-400"></p>
                            </div>
                        </div>

                        <!-- Related Posts Card -->
                        <div
                            class="rounded-2xl border border-gray-100 bg-white/80 p-6 shadow-xl backdrop-blur-xl dark:border-gray-700/50 dark:bg-gray-800/80">
                            <h3 class="mb-4 flex items-center text-xl font-bold text-gray-900 dark:text-white">
                                <svg class="mr-2 h-6 w-6 text-pink-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                                সম্পর্কিত পোস্ট
                            </h3>
                            <div class="space-y-4">
                                @foreach ($relatedBlogs as $key => $blog)
                                    <a href="{{ url('blog/' . $blog->slug) }}"
                                        class="group flex items-start space-x-3 rounded-lg p-3 transition-colors hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                        <img src="{{ $blog->photo }}" alt="{{ $blog->title }}"
                                            class="h-16 w-16 flex-shrink-0 rounded-lg object-cover">
                                        <div class="min-w-0 flex-1">
                                            <h4
                                                class="line-clamp-2 text-sm font-semibold text-gray-900 group-hover:text-blue-600 dark:text-white dark:group-hover:text-blue-400">
                                                {{ $blog->title }}</h4>
                                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                {{ $blog->created_at->diffForHumans() }}</p>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- Newsletter Card -->
                        <div class="rounded-2xl bg-gradient-to-br from-blue-500 to-purple-600 p-6 text-white shadow-xl">
                            <h3 class="mb-2 text-xl font-bold">নিউজলেটার সাবস্ক্রাইব করুন</h3>
                            <p class="mb-4 text-sm text-blue-100">সর্বশেষ আপডেট এবং আর্টিকেল পান।</p>
                            <form class="space-y-3" method="POST" action="{{ url('subscribe-submit') }}">
                                @csrf
                                <input type="email" name="email" placeholder="আপনার ইমেইল ঠিকানা" required
                                    class="w-full rounded-lg px-4 py-3 text-gray-900 focus:outline-none focus:ring-2 focus:ring-white/50">
                                    @error('email')
                                        <p class="mt-1 text-sm text-red-200">{{ $message }}</p>
                                    @enderror
                                <button type="submit"
                                    class="w-full rounded-lg bg-white px-4 py-3 font-semibold text-blue-600 transition-colors hover:bg-blue-50">সাবস্ক্রাইব
                                    করুন</button>
                            </form>
                        </div>

                        <!-- Social Share Card -->
                        <div
                            class="rounded-2xl border border-gray-100 bg-white/80 p-6 shadow-xl backdrop-blur-xl dark:border-gray-700/50 dark:bg-gray-800/80">
                            <h3 class="mb-4 flex items-center text-xl font-bold text-gray-900 dark:text-white">
                                <svg class="mr-2 h-6 w-6 text-green-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                                </svg>
                                শেয়ার করুন
                            </h3>
                            <p class="mb-4 text-sm text-gray-600 dark:text-gray-400">বন্ধুদের সাথে এই আর্টিকেল শেয়ার করুন
                            </p>

                            <div class="grid grid-cols-2 gap-3">
                                <!-- Facebook -->
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                    target="_blank"
                                    class="flex transform items-center justify-center space-x-2 rounded-lg bg-blue-600 px-4 py-3 text-white shadow-md transition-all duration-300 hover:scale-105 hover:bg-blue-700 hover:shadow-lg">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                    </svg>
                                    <span class="text-sm font-medium">Facebook</span>
                                </a>

                                <!-- Twitter -->
                                <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode(@$blog->meta_title) }}"
                                    target="_blank"
                                    class="flex transform items-center justify-center space-x-2 rounded-lg bg-sky-500 px-4 py-3 text-white shadow-md transition-all duration-300 hover:scale-105 hover:bg-sky-600 hover:shadow-lg">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                                    </svg>
                                    <span class="text-sm font-medium">Twitter</span>
                                </a>

                                <!-- LinkedIn -->
                                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}&title={{ urlencode(@$blog->meta_title) }}"
                                    target="_blank"
                                    class="flex transform items-center justify-center space-x-2 rounded-lg bg-blue-700 px-4 py-3 text-white shadow-md transition-all duration-300 hover:scale-105 hover:bg-blue-800 hover:shadow-lg">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                                    </svg>
                                    <span class="text-sm font-medium">LinkedIn</span>
                                </a>

                                <!-- WhatsApp -->
                                <a href="https://wa.me/?text={{ urlencode(@$blog->meta_title . ' ' . url()->current()) }}"
                                    target="_blank"
                                    class="flex transform items-center justify-center space-x-2 rounded-lg bg-green-500 px-4 py-3 text-white shadow-md transition-all duration-300 hover:scale-105 hover:bg-green-600 hover:shadow-lg">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                                    </svg>
                                    <span class="text-sm font-medium">WhatsApp</span>
                                </a>

                                <!-- Telegram -->
                                <a href="https://t.me/share/url?url={{ urlencode(url()->current()) }}&text={{ urlencode(@$blog->meta_title) }}"
                                    target="_blank"
                                    class="flex transform items-center justify-center space-x-2 rounded-lg bg-sky-400 px-4 py-3 text-white shadow-md transition-all duration-300 hover:scale-105 hover:bg-sky-500 hover:shadow-lg">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                                    </svg>
                                    <span class="text-sm font-medium">Telegram</span>
                                </a>

                                <!-- Pinterest -->
                                <a href="https://pinterest.com/pin/create/button/?url={{ urlencode(url()->current()) }}&description={{ urlencode(@$blog->meta_title) }}"
                                    target="_blank"
                                    class="flex transform items-center justify-center space-x-2 rounded-lg bg-red-600 px-4 py-3 text-white shadow-md transition-all duration-300 hover:scale-105 hover:bg-red-700 hover:shadow-lg">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.401.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.354-.629-2.758-1.379l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.607 0 11.985-5.365 11.985-11.987C23.97 5.39 18.592.026 11.985.026L12.017 0z" />
                                    </svg>
                                    <span class="text-sm font-medium">Pinterest</span>
                                </a>
                            </div>

                            <!-- Copy Link Button -->
                            <div class="mt-4 border-t border-gray-200 pt-4 dark:border-gray-700">
                                <button onclick="copyToClipboard()"
                                    class="flex w-full items-center justify-center space-x-2 rounded-lg bg-gray-100 px-4 py-3 text-gray-700 transition-all duration-300 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                    <span class="text-sm font-medium">Copy Link</span>
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>


        <section class="relative z-10 bg-gray-50/50 py-16 dark:bg-gray-900/50">
            <div class="container mx-auto px-4">
     
            @include('partial.frontend_vue_load')
          </div>
        </section>


    </div>
@endsection
@push('js')
    <script>
        // Calendar functionality
        let currentDate = new Date();
        let selectedDate = null;

        // Sample dates with posts (day numbers)
        const postsWithDates = [5, 10, 15, 20, 25, 28];

        function renderCalendar() {
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();

            // Update month/year display
            const monthNames = ["January", "February", "March", "April", "May", "June",
                "July", "August", "September", "October", "November", "December"
            ];
            document.getElementById('currentMonth').textContent = `${monthNames[month]} ${year}`;

            // Get first day of month and total days
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const today = new Date();

            // Clear calendar
            const calendarGrid = document.getElementById('calendarGrid');
            calendarGrid.innerHTML = '';

            // Add empty cells for days before month starts
            for (let i = 0; i < firstDay; i++) {
                const emptyDay = document.createElement('div');
                emptyDay.className = 'calendar-day empty';
                calendarGrid.appendChild(emptyDay);
            }

            // Add days of month
            for (let day = 1; day <= daysInMonth; day++) {
                const dayElement = document.createElement('div');
                dayElement.className = 'calendar-day text-gray-700 dark:text-gray-300';
                dayElement.textContent = day;

                // Check if today
                if (day === today.getDate() && month === today.getMonth() && year === today.getFullYear()) {
                    dayElement.classList.add('today');
                }

                // Check if selected
                if (selectedDate && day === selectedDate.day && month === selectedDate.month && year === selectedDate
                    .year) {
                    dayElement.classList.add('selected');
                }

                // Check if has posts
                if (postsWithDates.includes(day)) {
                    dayElement.classList.add('has-post');
                }

                // Add click event
                dayElement.addEventListener('click', () => handleDateClick(day, month, year));

                calendarGrid.appendChild(dayElement);
            }
        }

        function handleDateClick(day, month, year) {
            selectedDate = {
                day,
                month,
                year
            };
            renderCalendar();

            // Format date
            const monthNames = ["January", "February", "March", "April", "May", "June",
                "July", "August", "September", "October", "November", "December"
            ];
            const formattedDate = `${monthNames[month]} ${day}, ${year}`;

            // Show selected date
            document.getElementById('selectedDateDisplay').classList.remove('hidden');
            document.getElementById('selectedDateText').textContent = formattedDate;

            // Here you can add AJAX call to fetch posts for this date
            console.log('Selected date:', formattedDate);

            // Example: Redirect to blog posts filtered by date
            // window.location.href = `/blog?date=${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

            // Or show a notification
            if (postsWithDates.includes(day)) {
                // Simulate showing posts
                alert(`Loading posts for ${formattedDate}...`);
            } else {
                alert(`No posts found for ${formattedDate}`);
            }
        }

        // Previous month
        function prevMonth() {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar();
        }

        // Next month
        function nextMonth() {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar();
        }

        // Copy link to clipboard
        function copyToClipboard() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => {
                const button = event.target.closest('button');
                const originalHTML = button.innerHTML;
                button.innerHTML = `
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span class="font-medium text-sm">Link Copied!</span>
            `;
                button.classList.add('bg-green-500', 'text-white');
                button.classList.remove('bg-gray-100', 'dark:bg-gray-700', 'text-gray-700', 'dark:text-gray-300');

                setTimeout(() => {
                    button.innerHTML = originalHTML;
                    button.classList.remove('bg-green-500', 'text-white');
                    button.classList.add('bg-gray-100', 'dark:bg-gray-700', 'text-gray-700',
                        'dark:text-gray-300');
                }, 2000);
            }).catch(err => {
                console.error('Failed to copy:', err);
            });
        }

        // Initialize calendar on page load
        document.addEventListener('DOMContentLoaded', () => {
            renderCalendar();


        });
    </script>
@endpush

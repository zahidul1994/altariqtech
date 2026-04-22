@extends('frontend.layouts.app')
@push('css')
    <style>
        /* Reset and base fixes */
        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            overflow-x: hidden;
            position: relative;
             min-height: 100vh;
        }

       .container {
            max-width: 100%;
            overflow-x: hidden;
        }

        /* Prevent horizontal overflow */
        .min-h-screen {
            width: 100%;
            overflow-x: hidden;
            position: relative;
        }

        /* Fix for absolute positioned blobs */
        #voteBlob1,
        #voteBlob2 {
            position: absolute;
            pointer-events: none;
            will-change: transform;
            z-index: 1;
        }

        /* Fixed braces positioning */
        .fixed.braces {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: #27158b;
            z-index: 999;
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            pointer-events: none;
            will-change: transform;
        }

        /* Voting Modal Z-index Fix */
        #votingModal {
            z-index: 9998 !important;
        }

        #votingModal>div {
            position: relative;
            z-index: 9999;
        }

        /* Success Modal Z-index Fix */
        #successModal {
            z-index: 99999 !important;
            overflow-y: auto;
        }

        #successModal>div {
            position: relative;
            z-index: 100000 !important;
            margin: auto;
            max-width: 95%;
            width: 100%;
        }

        /* Modal always visible when active */
        #successModal.flex {
            display: flex !important;
            visibility: visible !important;
            align-items: center;
            justify-content: center;
        }

        /* Extra small screens (384px and below) */
        @media (max-width: 384px) {
           #successModal {
                padding: 0.5rem !important;
            }

            #successModal>div {
                max-height: 95vh !important;
                padding: 0.75rem !important;
                width: 100% !important;
            }

            .vote-result-item {
                padding: 0.5rem !important;
            }

            #successModal h2 {
                font-size: 1.125rem !important;
            }

            #successModal .w-12 {
                width: 2.5rem !important;
                height: 2.5rem !important;
            }

            #successModal .text-2xl {
                font-size: 1.5rem !important;
            }
        }

        @keyframes countinsecond {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        .animate-countinsecond {
            animation: countinsecond 1s ease-in-out infinite;
        }

        .timer:hover .countdown-element {
            transform: scale(1.1);
            transition: transform 0.3s ease;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        @keyframes ping {

            75%,
            100% {
                transform: scale(2);
                opacity: 0;
            }
        }

        .animate-bounce {
            animation: bounce 2s infinite;
        }

        /* Responsive Countdown - Mobile First */
        .count-down-main {
            display: flex;
            flex-wrap: nowrap;
            gap: 0.5rem;
            justify-content: center;
            align-items: center;
            width: 100%;
            max-width: 100%;
        }

        .timer {
            flex-shrink: 0;
        }

        /* Base Mobile Styles (default) */
        .count-down-main {
            gap: 0.25rem;
        }

        .timer .bg-white\/20 {
            padding: 0.75rem 0.25rem !important;
            min-width: 50px !important;
            max-width: 60px !important;
        }

        .countdown-element {
            font-size: 1.25rem !important;
            line-height: 1.2;
        }

        .timer p {
            font-size: 0.6rem !important;
            margin-top: 0.25rem !important;
            white-space: nowrap;
        }

        .count-down-main>span {
            font-size: 1.25rem !important;
        }

        #countdownBanner {
            padding: 1rem !important;
            margin-left: 0.5rem;
            margin-right: 0.5rem;
        }

        #countdownBanner h3 {
            font-size: 1.125rem !important;
            margin-bottom: 0.5rem !important;
        }

        #countdownBanner p {
            font-size: 0.75rem !important;
        }

        #countdownBanner .mb-4 {
            margin-bottom: 0.75rem !important;
        }

        /* Small phones (up to 380px) */
        @media (max-width: 380px) {
            .timer .bg-white\/20 {
                padding: 0.5rem 0.15rem !important;
                min-width: 45px !important;
                max-width: 50px !important;
            }

            .countdown-element {
                font-size: 1rem !important;
            }

            .timer p {
                font-size: 0.55rem !important;
            }

            .count-down-main>span {
                font-size: 1rem !important;
            }

            #countdownBanner {
                padding: 0.75rem !important;
                margin-left: 0.25rem;
                margin-right: 0.25rem;
            }

            #countdownBanner h3 {
                font-size: 1rem !important;
            }
        }

        /* Small to Medium phones (481px - 640px) */
        @media (min-width: 481px) and (max-width: 640px) {
            .count-down-main {
                gap: 0.5rem;
            }

            .timer .bg-white\/20 {
                padding: 1rem 0.5rem !important;
                min-width: 60px !important;
                max-width: 70px !important;
            }

            .countdown-element {
                font-size: 1.5rem !important;
            }

            .timer p {
                font-size: 0.65rem !important;
            }

            .count-down-main>span {
                font-size: 1.5rem !important;
            }
        }

        /* Tablets (641px - 768px) */
        @media (min-width: 641px) and (max-width: 768px) {
            .count-down-main {
                gap: 0.75rem;
            }

            .timer .bg-white\/20 {
                padding: 1.25rem 0.75rem !important;
                min-width: 70px !important;
                max-width: 80px !important;
            }

            .countdown-element {
                font-size: 1.875rem !important;
            }

            .timer p {
                font-size: 0.75rem !important;
                margin-top: 0.5rem !important;
            }

            .count-down-main>span {
                font-size: 1.875rem !important;
            }

            #countdownBanner {
                padding: 1.5rem !important;
            }

            #countdownBanner h3 {
                font-size: 1.5rem !important;
            }
        }

        /* Desktop (769px+) */
        @media (min-width: 769px) {
            .count-down-main {
                gap: 1.5rem;
            }

            .timer .bg-white\/20 {
                padding: 1.5rem 1rem !important;
                min-width: 80px !important;
                max-width: 100px !important;
            }

            .countdown-element {
                font-size: 2.5rem !important;
            }

            .timer p {
                font-size: 0.875rem !important;
                margin-top: 0.5rem !important;
            }

            .count-down-main>span {
                font-size: 2.5rem !important;
            }

            #countdownBanner {
                padding: 2rem !important;
            }

            #countdownBanner h3 {
                font-size: 2rem !important;
            }
        }

        /* Large Desktop (1024px+) */
        @media (min-width: 1024px) {
            .timer .bg-white\/20 {
                min-width: 100px !important;
                max-width: 120px !important;
            }

            .countdown-element {
                font-size: 3rem !important;
            }

            .timer p {
                font-size: 1rem !important;
            }

            .count-down-main>span {
                font-size: 3rem !important;
            }
        }

        /* Prevent transforms from causing overflow */
        .hover\:scale-110:hover,
        .group:hover .group-hover\:scale-\[1\.02\] {
            transform: scale(1.05) !important;
        }

        /* Fix modal positioning */
        .fixed.inset-0 {
            width: 100vw;
            height: 100vh;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Constrain all images */
        img {
            max-width: 100%;
            height: auto;
        }

        /* Fix grid layout on mobile */
        @media (max-width: 1023px) {
            .grid.grid-cols-1.lg\:grid-cols-3 {
                grid-template-columns: 1fr !important;
            }

            .lg\:col-span-1,
            .lg\:col-span-2 {
                grid-column: span 1 !important;
            }
        }

        /* Prevent horizontal scroll from animations */
        @media (max-width: 768px) {

            [class*="translate-x"],
            [class*="translate-y"] {
                will-change: transform;
            }

            /* Disable hover effects on mobile */
            .hover\:-translate-y-2:hover,
            .hover\:-translate-y-1:hover {
                transform: none !important;
            }
        }

        /* Fix padding and margins on mobile */
        @media (max-width: 640px) {
            .px-4 {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }

            .py-20 {
                padding-top: 5rem !important;
                padding-bottom: 5rem !important;
            }
        }

        /* Fix button widths on mobile */
        @media (max-width: 640px) {
            .inspire-btn {
                width: 100%;
            }

            .grid.grid-cols-1.sm\:grid-cols-2 {
                grid-template-columns: 1fr !important;
            }
        }

        /* Read More Button Styles */
        #readMoreBtn {
            position: relative;
            overflow: hidden;
        }

        #readMoreBtn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.3), transparent);
            transition: left 0.5s ease;
        }

        #readMoreBtn:hover::before {
            left: 100%;
        }

        #readMoreBtn i {
            transition: transform 0.3s ease;
        }

        #readMoreBtn:hover i {
            transform: translateY(2px);
        }

        /* Notification Z-index */
        .fixed.top-4.right-4 {
            z-index: 999999 !important;
        }

        /* Smooth transitions for hidden content */
        .prose.hidden {
            max-height: 0;
            overflow: hidden;
        }

        .prose:not(.hidden) {
            max-height: none;
            overflow: visible;
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        .animate-shimmer {
            animation: shimmer 2s infinite;
        }

        
       

        /* Glow effect on hover */
        .vote-result-item:hover {
            filter: brightness(1.05);
        }

        .none {
            display: none !important;
        }

        /* Vote Result Mobile Optimization */
       

        
        @media (max-width: 384px) {
            .vote-now-result > div {
                padding: 0.5rem !important;
                border-radius: 0.5rem !important;
            }

            .vote-now-result h3 {
                font-size: 0.75rem !important;
                margin-bottom: 0.5rem !important;
            }

            .vote-now-result .inline-flex {
                gap: 0.375rem !important;
                padding: 0.375rem 0.5rem !important;
            }

            .vote-now-result .space-y-2 {
                gap: 0.375rem !important;
            }

            .vote-now-result .relative.bg-white {
                padding: 0.5rem !important;
            }

            .vote-now-result .flex.items-center.gap-2 {
                gap: 0.375rem !important;
            }

            .vote-now-result img,
            .vote-now-result .w-10,
            .vote-now-result .h-10 {
                width: 1.75rem !important;
                height: 1.75rem !important;
            }

            .vote-now-result .w-8,
            .vote-now-result .h-8 {
                width: 1.5rem !important;
                height: 1.5rem !important;
            }

            .vote-now-result .text-lg {
                font-size: 0.75rem !important;
            }

            .vote-now-result .text-xl {
                font-size: 0.875rem !important;
            }

            .vote-now-result .text-xs {
                font-size: 0.5rem !important;
            }

            .vote-now-result .text-\[10px\] {
                font-size: 0.5rem !important;
            }

            .vote-now-result button {
                padding: 0.375rem !important;
                font-size: 0.625rem !important;
            }

            .vote-now-result .px-1\.5 {
                padding-left: 0.25rem !important;
                padding-right: 0.25rem !important;
            }

            .vote-now-result .py-0\.5 {
                padding-top: 0.125rem !important;
                padding-bottom: 0.125rem !important;
            }

            .vote-now-result .absolute.-top-1\.5 {
                top: -0.25rem !important;
            }

            .vote-now-result .absolute.-right-1\.5 {
                right: -0.25rem !important;
            }

            .vote-now-result .text-2xl {
                font-size: 1.25rem !important;
            }
        }

    
    </style>
@endpush
@section('content')
    <div
        class="min-h-screen bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 px-4 py-20 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
        <!-- Animated Background Blobs -->
        <div id="voteBlob1" class="absolute left-0 top-0 h-96 w-96 rounded-full bg-blue-400/20 blur-3xl"></div>
        <div id="voteBlob2" class="absolute bottom-0 right-0 h-96 w-96 rounded-full bg-purple-400/20 blur-3xl"></div>

        <div class="container relative z-10 mx-auto max-w-6xl">
            <!-- Header Section -->
            <div id="voteHeader" class="mb-12 text-center">
                <div class="mb-4 inline-block rounded-full bg-blue-100 px-4 py-2 dark:bg-blue-900/30">
                    <i class="fas fa-vote-yea mr-2 text-blue-600 dark:text-blue-400"></i>
                    <span class="text-sm font-semibold text-blue-600 dark:text-blue-400">{{ $vote->type ?? 'Vote' }}</span>
                </div>
                <h1
                    class="mb-4 rounded-3xl bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 bg-clip-text px-6 py-4 text-4xl font-bold text-transparent shadow-lg md:text-6xl">
                    {{ $vote->title }}
                </h1>
                <p class="mx-auto max-w-3xl text-xl text-gray-600 dark:text-gray-400">
                    {{ $vote->introduction }}
                </p>
            </div>

            <!-- Countdown Banner Under Menu -->
            <div id="countdownBanner"
                class="mb-8 rounded-2xl border border-white/20 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 p-4 text-white shadow-2xl backdrop-blur-sm md:rounded-3xl md:p-8">
                <div class="flex flex-col items-center justify-center">
                    <div class="mb-4 text-center md:mb-6">
                        <h3 class="mb-1 animate-pulse text-xl font-bold md:mb-2 md:text-3xl lg:text-4xl">
                            <i class="fas fa-hourglass-half mr-1 md:mr-2"></i>ভোট শেষ হবে :
                        </h3>
                        <p class="text-xs opacity-90 md:text-sm lg:text-base">সময় শেষ হওয়ার আগে আপনার ভোট দিন!</p>
                    </div>

                    <div class="count-down-main flex w-full items-center justify-center gap-2 md:gap-3 lg:gap-6">
                        <!-- Days -->
                        <div class="timer">
                            <div
                                class="min-w-[60px] rounded-xl border border-white/30 bg-white/20 px-2 py-3 shadow-xl backdrop-blur-md transition-transform duration-300 hover:scale-110 md:min-w-[80px] md:rounded-2xl md:px-4 md:py-6 lg:min-w-[100px] lg:px-6">
                                <h3 id="days"
                                    class="countdown-element days text-center text-2xl font-bold tracking-wider text-white md:text-3xl lg:text-5xl">
                                    00
                                </h3>
                            </div>
                            <p
                                class="mt-1 text-center text-xs font-semibold uppercase tracking-wide text-white/90 md:mt-2 md:text-sm lg:text-base">
                                দিন</p>
                        </div>

                        <span class="animate-pulse text-2xl font-bold text-white/80 md:text-3xl lg:text-5xl">:</span>

                        <!-- Hours -->
                        <div class="timer">
                            <div
                                class="min-w-[60px] rounded-xl border border-white/30 bg-white/20 px-2 py-3 shadow-xl backdrop-blur-md transition-transform duration-300 hover:scale-110 md:min-w-[80px] md:rounded-2xl md:px-4 md:py-6 lg:min-w-[100px] lg:px-6">
                                <h3 id="hours"
                                    class="countdown-element hours text-center text-2xl font-bold tracking-wider text-white md:text-3xl lg:text-5xl">
                                    00
                                </h3>
                            </div>
                            <p
                                class="mt-1 text-center text-xs font-semibold uppercase tracking-wide text-white/90 md:mt-2 md:text-sm lg:text-base">
                                ঘণ্টা</p>
                        </div>

                        <span class="animate-pulse text-2xl font-bold text-white/80 md:text-3xl lg:text-5xl">:</span>

                        <!-- Minutes -->
                        <div class="timer">
                            <div
                                class="min-w-[60px] rounded-xl border border-white/30 bg-white/20 px-2 py-3 shadow-xl backdrop-blur-md transition-transform duration-300 hover:scale-110 md:min-w-[80px] md:rounded-2xl md:px-4 md:py-6 lg:min-w-[100px] lg:px-6">
                                <h3 id="minutes"
                                    class="countdown-element minutes text-center text-2xl font-bold tracking-wider text-white md:text-3xl lg:text-5xl">
                                    00
                                </h3>
                            </div>
                            <p
                                class="mt-1 text-center text-xs font-semibold uppercase tracking-wide text-white/90 md:mt-2 md:text-sm lg:text-base">
                                মিনিট</p>
                        </div>

                        <span class="animate-pulse text-2xl font-bold text-white/80 md:text-3xl lg:text-5xl">:</span>

                        <!-- Seconds -->
                        <div class="timer">
                            <div
                                class="min-w-[60px] rounded-xl border border-white/30 bg-white/20 px-2 py-3 shadow-xl backdrop-blur-md transition-transform duration-300 hover:scale-110 md:min-w-[80px] md:rounded-2xl md:px-4 md:py-6 lg:min-w-[100px] lg:px-6">
                                <h3 id="seconds"
                                    class="countdown-element seconds text-center text-2xl font-bold tracking-wider text-white md:text-3xl lg:text-5xl">
                                    00
                                </h3>
                            </div>
                            <p
                                class="mt-1 text-center text-xs font-semibold uppercase tracking-wide text-white/90 md:mt-2 md:text-sm lg:text-base">
                                সেকেন্ড</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==============================================
                MAIN GRID: 3 COLUMN LAYOUT
                ============================================== -->
            <div class="mb-12 grid grid-cols-1 gap-8 lg:grid-cols-3">

                <!-- ==============================================
                    COLUMN 1 (LEFT): Event/Organization Info Card
                    ============================================== -->
                <div class="lg:col-span-1">
                    <div id="eventInfoCard"
                        class="sticky top-24 rounded-2xl border border-gray-200 bg-white p-6 shadow-xl dark:border-gray-800 dark:bg-gray-900">
                        <!-- Event Photo -->
                        <div class="mb-6 flex items-center justify-center">
                            <div
                                class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-blue-600 to-purple-600 shadow-lg">
                                @if ($vote->photo)
                                    <img src="{{ $vote->photo }}" alt="{{ $vote->title }}"
                                        class="h-full w-full object-cover">
                                @else
                                    <i class="fas fa-vote-yea text-3xl text-white"></i>
                                @endif
                            </div>
                        </div>

                        <h3 class="mb-2 text-center text-xl font-bold text-gray-900 dark:text-white">
                            {{ $vote->organizer ?? 'Organizer' }}
                        </h3>

                        <!-- Event Details -->
                        <div class="mb-6 space-y-4">
                            <div class="flex items-start space-x-3">
                                <i class="fas fa-calendar-alt mt-1 text-blue-600 dark:text-blue-400"></i>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">ভোটের তারিখ </p>
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        {{ \Carbon\Carbon::parse($vote->start_date)->format('M d, Y') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <i class="fas fa-clock mt-1 text-blue-600 dark:text-blue-400"></i>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">ভোটের সময়</p>
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        {{ $vote->start_time }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <i class="fas fa-map-marker-alt mt-1 text-blue-600 dark:text-blue-400"></i>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">অবস্থান</p>
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        {{ $vote->event_address ?? 'Online Event' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <i class="fas fa-phone mt-1 text-blue-600 dark:text-blue-400"></i>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">যোগাযোগ</p>
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        {{ $vote->organizer_phone }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <i class="fas fa-hourglass-half mt-1 text-blue-600 dark:text-blue-400"></i>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">ভোট শেষ হবে</p>
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        {{ \Carbon\Carbon::parse($vote->end_date)->format('M d, Y') }} at
                                        {{ $vote->end_time }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Participating Organizations -->
                        <div class="border-t border-gray-200 pt-4 dark:border-gray-800">
                            <p class="mb-2 text-sm font-semibold text-gray-900 dark:text-white"> অংশগ্রহণ করা দল সমূহ :</p>
                            @foreach ($organizations as $organization)
                                <div class="relative mb-3 flex items-center">
                                    <a href="{{ url('organization', $organization->slug) }}" target="_blank"
                                        class="absolute inset-0"></a>
                                    <i class="fas fa-check-circle mr-2 text-green-600 dark:text-green-400"></i>
                                    <span
                                        class="text-gray-700 dark:text-gray-300">{{ $organization->organization_name }}</span>
                                </div>
                            @endforeach
                        </div>

                        <!-- Social Share -->
                        <div class="mt-6 border-t border-gray-200 pt-4 dark:border-gray-800">
                            <p class="mb-3 text-sm font-semibold text-gray-900 dark:text-white">এই ভোট শেয়ার করুন:</p>
                            <div class="flex space-x-2">
                                <button onclick="shareOnFacebook()"
                                    class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100 transition-all hover:bg-blue-600 hover:text-white dark:bg-blue-900/30">
                                    <i class="fab fa-facebook-f"></i>
                                </button>
                                <button onclick="shareOnTwitter()"
                                    class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100 transition-all hover:bg-blue-400 hover:text-white dark:bg-blue-900/30">
                                    <i class="fab fa-twitter"></i>
                                </button>
                                <button onclick="shareOnLinkedIn()"
                                    class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100 transition-all hover:bg-pink-600 hover:text-white dark:bg-blue-900/30">
                                    <i class="fab fa-linkedin-in"></i>
                                </button>
                                <button onclick="shareOnWhatsApp()"
                                    class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100 transition-all hover:bg-green-600 hover:text-white dark:bg-blue-900/30">
                                    <i class="fab fa-whatsapp"></i>
                                </button>
                                <button onclick="copyToClipboard()"
                                    class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100 transition-all hover:bg-green-600 hover:text-white dark:bg-blue-900/30">
                                    <i class="fas fa-clipboard"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ==============================================
                    COLUMN 2 (CENTER): Main Voting Content
                    ============================================== -->
                <div class="lg:col-span-1">
                    <!-- Main Content Card -->
                    <div
                        class="rounded-2xl border border-gray-200 bg-white p-6 shadow-xl dark:border-gray-800 dark:bg-gray-900 md:p-8">
                        <div class="mb-6 flex flex-col items-start justify-between gap-4 md:flex-row md:items-center">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white md:text-3xl">ভোট সম্পর্কিত তথ্য
                            </h2>
                            <span
                                class="rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-700 dark:bg-green-900/30 dark:text-green-400">
                                <i class="fas fa-check-circle mr-1"></i> ভোট চলছে
                            </span>
                        </div>
                        <div class="vote-now-result none"></div>
                        <!-- Click to Vote Banner -->
                        <div onclick="openVotingModal()" class="vote-now-btn group relative mb-8 cursor-pointer">
                            <div
                                class="absolute inset-0 rounded-2xl bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 opacity-60 blur-xl transition-opacity group-hover:opacity-80">
                            </div>
                            <div
                                class="relative transform rounded-2xl bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 p-8 text-center transition-transform duration-300 group-hover:scale-[1.02] md:p-12">
                                <div class="mb-4 animate-bounce">
                                    <i class="fas fa-hand-pointer text-4xl text-white md:text-6xl"></i>
                                </div>
                                <h3 class="mb-3 animate-pulse text-3xl font-bold text-white md:text-5xl">
                                    এখানে ক্লিক করুন
                                </h3>
                                <p class="mb-2 text-lg text-white/90 md:text-xl">আপনার মূল্যবান ভোট দিন</p>
                                <p class="text-sm text-white/75 md:text-base">ভোট দিতে এই বক্সে ক্লিক করুন</p>

                                <!-- Ripple Effect -->
                                <div
                                    class="absolute left-1/2 top-1/2 h-32 w-32 -translate-x-1/2 -translate-y-1/2 transform md:h-48 md:w-48">
                                    <div class="absolute inset-0 animate-ping rounded-full border-4 border-white/30"></div>
                                    <div class="absolute inset-0 animate-pulse rounded-full border-4 border-white/20">
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if ($vote->description)
                            @php
                                $arrayDescription = explode('</p>', @$vote->description);
                            @endphp
                            @if (count($arrayDescription) > 3)
                                <div class="prose dark:prose-invert mb-6 max-w-none text-sm md:text-base">
                                    {!! $arrayDescription[0] .
                                        '</p>' .
                                        $arrayDescription[1] .
                                        '</p>' .
                                        $arrayDescription[2] .
                                        '</p>' .
                                        $arrayDescription[3] !!}
                                </div>

                                <div class="wrapper mb-8 flex flex-wrap items-center gap-3">
                                    <button onclick="openVotingModal()"
                                        class="vote-now-btn inline-flex transform animate-pulse items-center rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-3 font-semibold text-white transition-all duration-300 hover:scale-105 hover:shadow-lg">
                                        <i class="fas fa-vote-yea mr-2"></i>ভোট দিন
                                    </button>
                                    <button id="readMoreBtn" onclick="toggleReadMoreDescription()"
                                        class="inline-flex items-center rounded-lg border-2 border-blue-600 bg-white px-6 py-3 font-semibold text-blue-600 transition-all duration-300 hover:bg-blue-50 dark:border-blue-400 dark:bg-gray-800 dark:text-blue-400 dark:hover:bg-gray-700">
                                        <i class="fas fa-chevron-down mr-1"></i>আরও পড়ুন
                                    </button>
                                </div>

                                <div
                                    class="prose dark:prose-invert mb-6 hidden max-w-none overflow-hidden text-sm md:text-base">
                                    {!! implode('</p>', array_slice($arrayDescription, 4)) !!}
                                </div>
                            @else
                                <div class="prose dark:prose-invert mb-6 max-w-none text-sm md:text-base ck-content">
                                    {!! $vote->description !!}
                                </div>
                            @endif
                        @endif

                        <!-- FAQ Section -->
                        @if ($vote->faqs)
                            <div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-800">
                                <h3 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">
                                    <i class="fas fa-question-circle mr-2 text-blue-600 dark:text-blue-400"></i>সাধারণ
                                    প্রশ্নাবলী
                                </h3>
                                <div class="space-y-3">
                                    @foreach (json_decode($vote->faqs, true) as $index => $faq)
                                        <div class="faq-item overflow-hidden rounded-lg bg-gray-50 dark:bg-gray-800">
                                            <button onclick="toggleFaq({{ $index }})"
                                                class="flex w-full items-center justify-between p-4 text-left transition-all hover:bg-gray-100 dark:hover:bg-gray-700">
                                                <h4 class="pr-4 font-semibold text-gray-900 dark:text-white">
                                                    {{ $faq['question'] }}</h4>
                                                <i id="faq-icon-{{ $index }}"
                                                    class="fas fa-chevron-down text-gray-600 transition-transform duration-300 dark:text-gray-400"></i>
                                            </button>
                                            <div id="faq-answer-{{ $index }}" class="faq-answer hidden px-4 pb-4">
                                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                                    <span
                                                        id="faq-preview-{{ $index }}">{{ Str::limit($faq['answer'], 100) }}</span>
                                                    <span id="faq-full-{{ $index }}"
                                                        class="hidden">{{ $faq['answer'] }}</span>
                                                    @if (strlen($faq['answer']) > 100)
                                                        <button onclick="toggleReadMore({{ $index }})"
                                                            class="ml-1 text-blue-600 hover:underline dark:text-blue-400">
                                                            <span id="read-more-btn-{{ $index }}">আরও পড়ুন</span>
                                                        </button>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Inspiring Call to Action Buttons -->
                        <div class="mt-8 border-t border-gray-200 pt-6 dark:border-gray-800">
                            <h3 class="mb-6 text-center text-xl font-bold text-gray-900 dark:text-white md:text-2xl">
                                আপনার মতামত জানান!
                            </h3>
                            <div class="mx-auto grid max-w-4xl grid-cols-1 gap-3 sm:grid-cols-2 md:gap-4">
                                <!-- Vote Now Button -->
                                <button onclick="openVotingModal()"
                                    class="inspire-btn group relative transform overflow-hidden rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 p-4 text-white transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl md:p-6">
                                    <div class="relative z-10">
                                        <i class="fas fa-vote-yea mb-2 text-2xl md:text-3xl"></i>
                                        <h4 class="text-base font-bold md:text-lg">এখনই ভোট দিন</h4>
                                        <p class="text-xs opacity-90 md:text-sm">আজই আপনার ভোট দিন</p>
                                    </div>
                                    <div
                                        class="absolute inset-0 bg-gradient-to-r from-purple-600 to-pink-600 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                    </div>
                                </button>

                                <!-- Support This Event -->
                                <button onclick="openVotingModal()"
                                    class="inspire-btn group relative transform overflow-hidden rounded-xl bg-gradient-to-r from-green-600 to-teal-600 p-4 text-white transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl md:p-6">
                                    <div class="relative z-10">
                                        <i class="fas fa-heart mb-2 text-2xl md:text-3xl"></i>
                                        <h4 class="text-base font-bold md:text-lg">সমর্থন করুন</h4>
                                        <p class="text-xs opacity-90 md:text-sm">আপনার সমর্থন দেখান</p>
                                    </div>
                                    <div
                                        class="absolute inset-0 bg-gradient-to-r from-teal-600 to-cyan-600 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                    </div>
                                </button>

                                <!-- Be Part of Change -->
                                <button onclick="openVotingModal()"
                                    class="inspire-btn group relative transform overflow-hidden rounded-xl bg-gradient-to-r from-orange-600 to-red-600 p-4 text-white transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl md:p-6">
                                    <div class="relative z-10">
                                        <i class="fas fa-users mb-2 text-2xl md:text-3xl"></i>
                                        <h4 class="text-base font-bold md:text-lg">অন্যদের সাথে যোগ দিন</h4>
                                        <p class="text-xs opacity-90 md:text-sm">আন্দোলনের অংশ হন</p>
                                    </div>
                                    <div
                                        class="absolute inset-0 bg-gradient-to-r from-red-600 to-pink-600 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                    </div>
                                </button>

                                <!-- Make an Impact -->
                                <button onclick="openVotingModal()"
                                    class="inspire-btn group relative transform overflow-hidden rounded-xl bg-gradient-to-r from-indigo-600 to-blue-600 p-4 text-white transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl md:p-6">
                                    <div class="relative z-10">
                                        <i class="fas fa-star mb-2 text-2xl md:text-3xl"></i>
                                        <h4 class="text-base font-bold md:text-lg">প্রভাব ফেলুন</h4>
                                        <p class="text-xs opacity-90 md:text-sm">আপনার ভোট গুরুত্বপূর্ণ</p>
                                    </div>
                                    <div
                                        class="absolute inset-0 bg-gradient-to-r from-blue-600 to-purple-600 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                    </div>
                                </button>
                            </div>

                            <p class="mt-6 text-center text-xs text-gray-500 dark:text-gray-400 md:text-sm">
                                <i class="fas fa-shield-alt mr-1"></i>
                                আপনার ভোট বেনামী, সুরক্ষিত এবং প্রকৃত পার্থক্য তৈরি করে
                            </p>
                        </div>
                    </div>
                </div>

                <!-- ==============================================
                    COLUMN 3 (RIGHT): Voting Stats & Additional Info
                    ============================================== -->
                <div class="space-y-8 lg:col-span-1">
                    <!-- Voting Stats -->
                    <div id="votingStats" class="grid grid-cols-1 gap-4">
                        <div
                            class="stat-card rounded-xl border border-gray-200 bg-white p-6 text-center shadow-lg transition-shadow duration-300 hover:shadow-xl dark:border-gray-800 dark:bg-gray-900">
                            <div
                                class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900/30">
                                <i class="fas fa-users text-xl text-blue-600 dark:text-blue-400"></i>
                            </div>
                            <p class="mb-1 text-3xl font-bold text-gray-900 dark:text-white">{{ $vote->votes ?? 0 }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">মোট ভোট</p>
                        </div>

                        <div
                            class="stat-card rounded-xl border border-gray-200 bg-white p-6 text-center shadow-lg transition-shadow duration-300 hover:shadow-xl dark:border-gray-800 dark:bg-gray-900">
                            <div
                                class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-purple-100 dark:bg-purple-900/30">
                                <i class="fas fa-eye text-xl text-purple-600 dark:text-purple-400"></i>
                            </div>
                            <p class="mb-1 text-3xl font-bold text-gray-900 dark:text-white">{{ $vote->views ?? 0 }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">দেখা হয়েছে</p>
                        </div>

                        <div
                            class="stat-card rounded-xl border border-gray-200 bg-white p-6 text-center shadow-lg transition-shadow duration-300 hover:shadow-xl dark:border-gray-800 dark:bg-gray-900">
                            <div
                                class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-pink-100 dark:bg-pink-900/30">
                                <i class="fas fa-clock text-xl text-pink-600 dark:text-pink-400"></i>
                            </div>
                            <p class="mb-1 text-3xl font-bold text-gray-900 dark:text-white" id="timeRemaining">--</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">বাকি সময়</p>
                        </div>
                    </div>

                    <!-- Additional Sidebar Content -->
                    <div
                        class="rounded-2xl border border-gray-200 bg-white p-6 shadow-xl dark:border-gray-800 dark:bg-gray-900">
                        <h3 class="mb-4 flex items-center text-xl font-bold text-gray-900 dark:text-white">
                            <i class="fas fa-info-circle mr-2 text-blue-600 dark:text-blue-400"></i>
                            ভোটের নিয়মাবলী
                        </h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <i class="fas fa-check-circle mr-2 mt-1 text-green-600 dark:text-green-400"></i>
                                <span class="text-sm text-gray-700 dark:text-gray-300">প্রত্যেক ব্যক্তি একবার ভোট দিতে
                                    পারবেন</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle mr-2 mt-1 text-green-600 dark:text-green-400"></i>
                                <span class="text-sm text-gray-700 dark:text-gray-300">ভোট সম্পূর্ণ বেনামী এবং
                                    সুরক্ষিত</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle mr-2 mt-1 text-green-600 dark:text-green-400"></i>
                                <span class="text-sm text-gray-700 dark:text-gray-300">ভোট দেওয়ার পর পরিবর্তন করা যাবে
                                    না</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle mr-2 mt-1 text-green-600 dark:text-green-400"></i>
                                <span class="text-sm text-gray-700 dark:text-gray-300">সময়সীমার মধ্যে ভোট দিতে হবে</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Quick Links -->
                    <div
                        class="rounded-2xl border border-gray-200 bg-white p-6 shadow-xl dark:border-gray-800 dark:bg-gray-900">
                        <h3 class="mb-4 flex items-center text-xl font-bold text-gray-900 dark:text-white">
                            <i class="fas fa-link mr-2 text-purple-600 dark:text-purple-400"></i>
                            দ্রুত লিংক
                        </h3>
                        <div class="space-y-2">
                            <a href="{{ url('/') }}"
                                class="flex items-center rounded-lg bg-gray-50 p-3 transition-colors hover:bg-blue-50 dark:bg-gray-800 dark:hover:bg-blue-900/20">
                                <i class="fas fa-home mr-3 text-blue-600 dark:text-blue-400"></i>
                                <span class="text-gray-700 dark:text-gray-300">মূল পেজ</span>
                            </a>
                            <a href="{{ url('/page/contact-us') }}"
                                class="flex items-center rounded-lg bg-gray-50 p-3 transition-colors hover:bg-blue-50 dark:bg-gray-800 dark:hover:bg-blue-900/20">
                                <i class="fas fa-envelope mr-3 text-blue-600 dark:text-blue-400"></i>
                                <span class="text-gray-700 dark:text-gray-300">যোগাযোগ করুন</span>
                            </a>
                            <a href="{{ url('/page/about-us') }}"
                                class="flex items-center rounded-lg bg-gray-50 p-3 transition-colors hover:bg-blue-50 dark:bg-gray-800 dark:hover:bg-blue-900/20">
                                <i class="fas fa-info-circle mr-3 text-blue-600 dark:text-blue-400"></i>
                                <span class="text-gray-700 dark:text-gray-300">আমাদের সম্পর্কে</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
           
        </div>
    </div>

    <!-- Voting Modal -->
    <div id="votingModal"
        class="fixed inset-0 z-50 items-center justify-center bg-black/50 p-4 backdrop-blur-sm"
        style="display: none;">
        <div class="max-h-[90vh] w-full max-w-2xl transform overflow-y-auto rounded-2xl bg-white dark:bg-gray-900"
             style="opacity: 0; transform: scale(0);">
            <form id="votingForm">
                <div class="p-8">
                    <!-- Modal Header -->
                    <div class="mb-6 flex items-center justify-between">
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">
                            <i class="fas fa-vote-yea mr-2 text-blue-600 dark:text-blue-400"></i>আপনার ভোট দিন
                        </h2>
                        <button onclick="closeVotingModal()"
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 transition-all hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700">
                            <i class="fas fa-times text-gray-600 dark:text-gray-400"></i>
                        </button>
                    </div>


                    <div id="votingOptions" class="mb-6 space-y-4">
                        @foreach ($organizations as $organization)
                            <div class="vote-option group relative cursor-pointer">
                                <input type="radio" name="vote" id="{{ $organization->id }}"
                                    value="{{ $organization->id }}" class="peer hidden">
                                <label for="{{ $organization->id }}"
                                    class="block cursor-pointer rounded-xl border-2 border-gray-200 p-6 transition-all hover:border-green-600 peer-checked:border-green-600 peer-checked:bg-green-50 dark:border-gray-700 dark:hover:border-green-600 dark:peer-checked:bg-green-900/20">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-4">
                                            <div
                                                class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-green-600 to-green-400">
                                                @if ($organization->photo)
                                                    <img src="{{ $organization->photo }}"
                                                        alt="{{ $organization->organization_name }}"
                                                        class="h-full w-full rounded-xl object-cover">
                                                @else
                                                    <i class="fas fa-building text-2xl text-white"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                                                    {{ $organization->organization_name }}</h3>
                                                <p class="text-sm text-gray-600 dark:text-gray-400">ভোট দিন</p>
                                            </div>
                                        </div>
                                        <i class="fas fa-check-circle text-2xl text-gray-300 dark:text-gray-600"></i>
                                    </div>
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <button id="submitVote" type="button"
                        class="w-full transform rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 py-4 text-lg font-bold text-white transition-all hover:-translate-y-1 hover:shadow-2xl disabled:cursor-not-allowed disabled:opacity-50"
                        disabled>
                        <i class="fas fa-vote-yea mr-2"></i>ভোট সাবমিট করুন
                    </button>
                    <p class="mt-4 text-center text-sm text-gray-500 dark:text-gray-400">
                        <i class="fas fa-info-circle mr-1"></i>
                        আপনার ভোট গোপনীয় এবং নিরাপদ।
                    </p>
                </div>
            </form>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal"
        class="fixed inset-0 z-[9999] hidden items-center justify-center overflow-y-auto bg-black/60 p-3 backdrop-blur-md">
        <div
            class="my-auto max-h-[95vh] w-full max-w-lg scale-0 transform overflow-y-auto rounded-3xl border-2 border-blue-200 bg-gradient-to-br from-white via-blue-50 to-purple-50 p-4 text-center shadow-2xl transition-transform duration-300 dark:border-blue-800 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 sm:p-6 md:p-8">
            <!-- Animated Success Icon -->
            <div class="relative mb-4 sm:mb-6">
                <div class="relative mx-auto h-20 w-20 sm:h-24 sm:w-24 md:h-28 md:w-28">
                    <!-- Outer ring animation -->
                    <div
                        class="absolute inset-0 animate-ping rounded-full bg-gradient-to-r from-green-400 to-emerald-500 opacity-20">
                    </div>
                    <div
                        class="absolute inset-0 animate-pulse rounded-full bg-gradient-to-r from-green-400 to-emerald-500 opacity-30">
                    </div>

                    <!-- Main icon container -->
                    <div
                        class="relative flex h-full w-full transform items-center justify-center rounded-full bg-gradient-to-br from-green-400 via-green-500 to-emerald-600 shadow-2xl transition-transform duration-300 hover:scale-110 dark:from-green-600 dark:via-green-700 dark:to-emerald-800">
                        <i class="fas fa-check animate-bounce text-3xl text-white sm:text-4xl md:text-5xl"></i>

                        <!-- Sparkle effects -->
                        <div class="absolute -right-2 -top-2 h-4 w-4 animate-ping rounded-full bg-yellow-400"></div>
                        <div class="absolute -bottom-1 -left-1 h-3 w-3 animate-pulse rounded-full bg-blue-400"></div>
                        <div class="absolute left-0 top-0 h-2 w-2 animate-bounce rounded-full bg-pink-400"></div>
                    </div>
                </div>
            </div>

            <!-- Success Message -->
            <div class="mb-4 sm:mb-6">
                <h2
                    class="mb-2 animate-pulse bg-gradient-to-r from-green-600 via-blue-600 to-purple-600 bg-clip-text text-2xl font-black text-transparent sm:mb-3 sm:text-3xl md:text-4xl">
                    🎉 ভোট সফল হয়েছে! 🎉
                </h2>
                <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-green-100 px-4 py-2 dark:bg-green-900/30">
                    <span class="relative flex h-3 w-3">
                        <span
                            class="absolute inline-flex h-full w-full animate-ping rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex h-3 w-3 rounded-full bg-green-500"></span>
                    </span>
                    <span class="text-xs font-semibold text-green-700 dark:text-green-400 sm:text-sm">সফলভাবে রেকর্ড করা
                        হয়েছে</span>
                </div>
                <p
                    class="mx-auto max-w-md text-sm leading-relaxed text-gray-700 dark:text-gray-300 sm:text-base md:text-lg">
                    <i class="fas fa-heart animate-pulse text-red-500"></i>
                    অংশগ্রহণ করার জন্য আপনাকে অসংখ্য ধন্যবাদ!
                    <br class="hidden sm:block">
                    আপনার মূল্যবান ভোট সংরক্ষিত হয়েছে।
                </p>
            </div>

            <div id="showResults"></div>
        </div>
    </div>
@endsection
@push('js')
    <script>
        function openVotingModal() {
            const modal = document.getElementById('votingModal');
            const modalContent = modal.querySelector('div');
            
            modal.style.display = 'flex';
            
            // Trigger animation
            setTimeout(() => {
                modalContent.style.transition = 'transform 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55), opacity 0.5s ease';
                modalContent.style.transform = 'scale(1)';
                modalContent.style.opacity = '1';
            }, 10);
        }

        function closeVotingModal() {
            const modal = document.getElementById('votingModal');
            const modalContent = modal.querySelector('div');
            modalContent.style.transition = 'transform 0.3s cubic-bezier(0.6, -0.28, 0.735, 0.045), opacity 0.3s ease';
            modalContent.style.transform = 'scale(0)';
            modalContent.style.opacity = '0';
            
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Prevent horizontal scroll on mobile
            const preventHorizontalScroll = () => {
                document.body.style.overflowX = 'hidden';
                document.documentElement.style.overflowX = 'hidden';
            };

            preventHorizontalScroll();

            const isMobile = window.innerWidth < 768;

            // Check if user has already voted
            const voteKey = `vote_{{ $vote->id }}_voted`;
            const hasVoted = localStorage.getItem(voteKey);

            if (hasVoted) {
                const votedData = JSON.parse(hasVoted);
                document.querySelector('.vote-now-result').classList.remove('none');
                document.querySelectorAll('.vote-now-btn').forEach(btn => {
                    btn.style.display = 'none';
                });
                $.ajax({
                    type: "GET",
                    url: "{{ url('/vote-result') }}/" + votedData.event_id,
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            displayOldResult(response);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching results:", error);
                    }
                });
            }

            // Enable submit button when option selected
            const voteInputs = document.querySelectorAll('input[name="vote"]');
            const submitBtn = document.getElementById('submitVote');

            voteInputs.forEach(input => {
                input.addEventListener('change', () => {
                    submitBtn.disabled = false;
                    submitBtn.classList.add('cursor-pointer');

                    if (!isMobile) {
                        // Simple scale animation with CSS
                        submitBtn.style.transition = 'transform 0.3s ease';
                        submitBtn.style.transform = 'scale(1.05)';
                        setTimeout(() => {
                            submitBtn.style.transform = 'scale(1)';
                        }, 300);
                    }
                });
            });

            // Handle vote submission
            submitBtn.addEventListener('click', () => {
                const selectedVote = document.querySelector('input[name="vote"]:checked');
                if (selectedVote) {
                    const voteKey = `vote_{{ $vote->id }}_voted`;
                    const hasVoted = localStorage.getItem(voteKey);

                    if (hasVoted) {
                        alert('আপনি ইতিমধ্যে এই ইভেন্টে ভোট দিয়েছেন।');
                        closeVotingModal();
                        return;
                    }

                    $.ajax({
                        type: "POST",
                        url: "{{ url('/vote') }}",
                        data: {
                            _token: '{{ csrf_token() }}',
                            event_id: '{{ $vote->id }}',
                            organization_id: selectedVote.value,
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.success == true) {
                               localStorage.setItem(voteKey, JSON.stringify({
                                    event_id: '{{ $vote->id }}',
                                    organization_id: selectedVote.value,
                                    voted_at: new Date().toISOString()
                                }));

                                setTimeout(() => {
                                    closeVotingModal();
                                    showVotingResults(response);
                                    document.querySelector('.vote-now-result').classList.remove('none');
                                    document.querySelectorAll('.vote-now-btn').forEach(btn => {
                                        btn.style.display = 'none';
                                    });
                                }, 300);
                            } else {
                                alert(response.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error("AJAX Error: ", status, error);
                            alert("An error occurred while submitting your vote. Please try again.");
                        }
                    });
                }
            });

            // Countdown timer
            @if (isset($vote->end_date))
                function updateCountdown() {
                    const endDate = new Date('{{ $vote->end_date }} {{ $vote->end_time }}').getTime();
                    const now = new Date().getTime();
                    const distance = endDate - now;

                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    if (distance < 0) {
                        document.getElementById('countdownBanner').innerHTML = `
                <div class="text-center">
                    <h3 class="text-xl md:text-3xl font-bold mb-2">
                        <i class="fas fa-times-circle mr-2"></i>ভোট শেষ হয়েছে
                    </h3>
                    <p class="text-sm md:text-lg">আপনার আগ্রহের জন্য ধন্যবাদ!</p>
                </div>
            `;
                        document.getElementById('timeRemaining').textContent = 'Ended';
                    } else {
                        document.getElementById('days').textContent = String(days).padStart(2, '0');
                        document.getElementById('hours').textContent = String(hours).padStart(2, '0');
                        document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
                        document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
                        document.getElementById('timeRemaining').textContent = days + 'd ' + hours + 'h';
                    }
                }
                updateCountdown();
                setInterval(updateCountdown, 1000);
            @endif

            // Handle window resize
            let resizeTimer;
            window.addEventListener('resize', () => {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(() => {
                    preventHorizontalScroll();
                }, 250);
            });
        });

        function displayOldResult(response) {
            const resultContainer = document.querySelector('.vote-now-result');
            if (!resultContainer) return;

            let resultsHtml = `
        <div class="bg-gradient-to-br from-white to-blue-50 dark:from-gray-800 dark:via-gray-900 dark:to-gray-800 rounded-xl md:rounded-2xl p-4 md:p-8 mb-8 shadow-xl border-2 border-blue-300 dark:border-blue-700">
            <!-- Header -->
            <div class="text-center mb-6">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-green-100 dark:bg-green-900/30 rounded-full mb-4">
                    <span class="relative flex h-3 w-3">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex h-3 w-3 rounded-full bg-green-500"></span>
                    </span>
                    <span class="text-sm font-bold text-green-700 dark:text-green-400">আপনি ইতিমধ্যে ভোট দিয়েছেন</span>
                </div>
                
                <h3 class="text-2xl md:text-3xl font-black mb-2 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">
                    বর্তমান ফলাফল
                </h3>
                <p class="text-gray-600 dark:text-gray-400 font-medium">মোট ভোট: <span class="font-bold text-blue-600">${response.totalVotes}</span></p>
            </div>
            
            <!-- Results List -->
            <div class="space-y-4">
    `;

            response.organizationVotes.forEach((org, index) => {
                const percentage = response.totalVotes > 0 ? ((org.vote / response.totalVotes) * 100).toFixed(1) : 0;
                const isTopThree = index < 3;
                const medals = ['🥇', '🥈', '🥉'];

                resultsHtml += `
            <div class="relative bg-white dark:bg-gray-700 rounded-xl p-4 shadow-md border border-gray-100 dark:border-gray-600 hover:shadow-lg transition-shadow">
                ${isTopThree ? `<div class="absolute -top-2 -right-2 text-2xl animate-bounce">${medals[index]}</div>` : ''}
                
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full overflow-hidden bg-gray-100 flex-shrink-0 border-2 border-white shadow-sm">
                            ${org.photo ? 
                                `<img src="${org.photo}" alt="${org.organization_name}" class="w-full h-full object-cover">` :
                                `<div class="w-full h-full flex items-center justify-center bg-blue-100 text-blue-600"><i class="fas fa-building"></i></div>`
                            }
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white text-base leading-tight mb-1">${org.organization_name}</h4>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-medium px-2 py-0.5 bg-blue-50 text-blue-600 rounded-full">${org.vote} ভোট</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-right">
                        <span class="text-xl font-black text-gray-800 dark:text-white">${percentage}%</span>
                    </div>
                </div>
                
                <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-3 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-full rounded-full transition-all duration-1000" style="width: ${percentage}%"></div>
                </div>
            </div>
        `;
            });

            resultsHtml += `
            </div>
        </div>
    `;
            resultContainer.innerHTML = resultsHtml;
            resultContainer.classList.remove('none');
        }

        // Function to show voting results (for new votes - shows in modal)
        function showVotingResults(response) {
            const isMobile = window.innerWidth < 768;
            const successModal = document.getElementById('successModal');
            const modalContent = successModal.querySelector('div'); // Select the inner content div
            const voteNowResultDiv = document.getElementById('showResults');

            // Force show modal container
            successModal.classList.remove('hidden');
            successModal.classList.add('flex');
            successModal.style.display = 'flex';

            // Animate modal content to appear (Fix for blur issue)
            setTimeout(() => {
                modalContent.classList.remove('scale-0');
                modalContent.style.transition = 'transform 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55), opacity 0.5s ease';
                modalContent.style.transform = 'scale(1)';
                modalContent.style.opacity = '1';
            }, 10);

            // Display voting results
            let resultsHtml = `
        <div class="bg-gradient-to-br from-white to-blue-50 dark:from-gray-800 dark:via-gray-900 dark:to-gray-800 rounded-xl md:rounded-2xl p-3 sm:p-4 md:p-6 mb-3 sm:mb-4 md:mb-6 shadow-xl border-2 border-blue-300 dark:border-blue-700 mb-4 md:mb-6">
            <!-- Header with Total Votes -->
            <div class="text-center mb-4 md:mb-6">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 bg-green-100 dark:bg-green-900/30 rounded-full mb-3 md:mb-4">
                    <span class="relative flex h-2.5 w-2.5 md:h-3 md:w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 md:h-3 md:w-3 bg-green-500"></span>
                    </span>
                    <span class="text-xs md:text-sm font-bold text-green-700 dark:text-green-400">আপনি ইতিমধ্যে ভোট দিয়েছেন</span>
                </div>
                
                <h3 class="text-lg md:text-2xl lg:text-3xl xl:text-4xl font-black mb-3 md:mb-4 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 bg-clip-text text-transparent px-2">
                    🎉 বর্তমান ভোটের ফলাফল
                </h3>
                
                <div class="inline-flex items-center gap-2 md:gap-4 px-4 md:px-8 py-2.5 md:py-5 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-xl md:rounded-2xl shadow-xl">
                    <div class="w-10 h-10 md:w-12 md:h-12 lg:w-16 lg:h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-users text-white text-base md:text-2xl lg:text-3xl"></i>
                    </div>
                    <div class="text-left">
                        <p class="text-xl md:text-3xl lg:text-4xl xl:text-5xl font-black text-white leading-tight">${response.totalVotes}</p>
                        <p class="text-xs md:text-sm text-white/90 font-semibold mt-0.5">মোট ভোট</p>
                    </div>
                </div>
            </div>
            
            <!-- Results Grid -->
            <div class="space-y-2.5 md:space-y-4 max-h-[50vh] md:max-h-[60vh] overflow-y-auto pr-1 md:pr-2 custom-scrollbar">
    `;

            response.organizationVotes.forEach((org, index) => {
                const percentage = response.totalVotes > 0 ? ((org.vote / response.totalVotes) * 100).toFixed(1) : 0;
                const isTopThree = index < 3;
                const medals = ['🥇', '🥈', '🥉'];

                resultsHtml += `
            <div class="vote-result-item relative group">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-500/10 to-purple-500/10 rounded-xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                
                <div class="relative bg-white dark:bg-gray-700 rounded-xl p-3 sm:p-4 shadow-lg hover:shadow-2xl transition-all duration-300 border-2 ${isTopThree ? 'border-yellow-400 dark:border-yellow-600' : 'border-gray-200 dark:border-gray-600'} hover:border-blue-500 dark:hover:border-blue-400">
                    ${isTopThree ? `<div class="absolute -top-3 -right-3 text-3xl sm:text-4xl animate-bounce">${medals[index]}</div>` : ''}
                    
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center space-x-2 sm:space-x-3 flex-1 min-w-0">
                            <div class="relative">
                                <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-purple-600 rounded-full blur-md opacity-50 group-hover:opacity-75 transition-opacity"></div>
                                <div class="relative w-10 h-10 sm:w-12 sm:h-12 md:w-14 md:h-14 rounded-full overflow-hidden bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center flex-shrink-0 shadow-xl ring-4 ring-white dark:ring-gray-800 transform group-hover:scale-110 transition-transform duration-300">
                                    ${org.photo ? 
                                        `<img src="${org.photo}" alt="${org.organization_name}" class="w-full h-full object-cover">` :
                                        `<i class="fas fa-building text-white text-sm sm:text-base"></i>`
                                    }
                                </div>
                            </div>
                            
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-gray-900 dark:text-white text-xs sm:text-sm md:text-base truncate mb-1">
                                    ${index + 1}. ${org.organization_name}
                                </h4>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-blue-100 dark:bg-blue-900/30 rounded-full">
                                        <i class="fas fa-poll text-blue-600 dark:text-blue-400 text-xs"></i>
                                        <span class="text-xs font-semibold text-blue-700 dark:text-blue-400">${org.vote} ভোট</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-right ml-2">
                            <div class="text-xl sm:text-2xl md:text-3xl font-black bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                                ${percentage}%
                            </div>
                        </div>
                    </div>
                    
                    <div class="relative">
                        <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-3 sm:h-4 overflow-hidden shadow-inner">
                            <div class="relative h-full rounded-full transition-all duration-1000 ease-out overflow-hidden" 
                                 style="width: ${percentage}%; background: linear-gradient(90deg, #3b82f6 0%, #8b5cf6 50%, #ec4899 100%);">
                                <div class="absolute inset-0 bg-white/30 animate-pulse"></div>
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/40 to-transparent animate-shimmer"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
            });

            resultsHtml += `
            </div>
            
            <!-- Footer Actions -->
            <div class="mt-4 md:mt-8 pt-4 md:pt-6 border-t-2 border-dashed border-gray-300 dark:border-gray-600">
                <!-- Social Share Section -->
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 dark:from-gray-900 dark:to-gray-800 rounded-xl md:rounded-2xl p-3 md:p-5 mb-3 md:mb-4">
                    <p class="text-xs md:text-base font-bold mb-3 md:mb-4 text-gray-900 dark:text-white text-center flex items-center justify-center gap-2">
                        <i class="fas fa-share-nodes text-blue-600 dark:text-blue-400 animate-pulse text-sm md:text-lg"></i>
                        আপনার ভোট শেয়ার করুন
                    </p>
                    
                    <div class="flex justify-center items-center flex-wrap gap-2 md:gap-3">
                        <button onclick="shareResultOnFacebook()" 
                            class="group relative w-10 h-10 md:w-12 md:h-12 lg:w-14 lg:h-14 bg-gradient-to-br from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-lg md:rounded-xl flex items-center justify-center transition-all transform hover:scale-110 active:scale-95 shadow-lg hover:shadow-2xl">
                            <i class="fab fa-facebook-f text-sm md:text-base lg:text-lg relative z-10"></i>
                            <div class="absolute inset-0 bg-white/20 rounded-lg md:rounded-xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </button>
                        
                        <button onclick="shareResultOnTwitter()" 
                            class="group relative w-10 h-10 md:w-12 md:h-12 lg:w-14 lg:h-14 bg-gradient-to-br from-sky-500 to-sky-600 hover:from-sky-600 hover:to-sky-700 text-white rounded-lg md:rounded-xl flex items-center justify-center transition-all transform hover:scale-110 active:scale-95 shadow-lg hover:shadow-2xl">
                            <i class="fab fa-twitter text-sm md:text-base lg:text-lg relative z-10"></i>
                            <div class="absolute inset-0 bg-white/20 rounded-lg md:rounded-xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </button>
                        
                        <button onclick="shareResultOnLinkedIn()" 
                            class="group relative w-10 h-10 md:w-12 md:h-12 lg:w-14 lg:h-14 bg-gradient-to-br from-blue-700 to-blue-800 hover:from-blue-800 hover:to-blue-900 text-white rounded-lg md:rounded-xl flex items-center justify-center transition-all transform hover:scale-110 active:scale-95 shadow-lg hover:shadow-2xl">
                            <i class="fab fa-linkedin-in text-sm md:text-base lg:text-lg relative z-10"></i>
                            <div class="absolute inset-0 bg-white/20 rounded-lg md:rounded-xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </button>
                        
                        <button onclick="shareResultOnWhatsApp()" 
                            class="group relative w-10 h-10 md:w-12 md:h-12 lg:w-14 lg:h-14 bg-gradient-to-br from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white rounded-lg md:rounded-xl flex items-center justify-center transition-all transform hover:scale-110 active:scale-95 shadow-lg hover:shadow-2xl">
                            <i class="fab fa-whatsapp text-sm md:text-base lg:text-lg relative z-10"></i>
                            <div class="absolute inset-0 bg-white/20 rounded-lg md:rounded-xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </button>
                        
                        <button onclick="copyResultToClipboard()" 
                            class="group relative w-10 h-10 md:w-12 md:h-12 lg:w-14 lg:h-14 bg-gradient-to-br from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white rounded-lg md:rounded-xl flex items-center justify-center transition-all transform hover:scale-110 active:scale-95 shadow-lg hover:shadow-2xl">
                            <i class="fas fa-link text-sm md:text-base lg:text-lg relative z-10"></i>
                            <div class="absolute inset-0 bg-white/20 rounded-lg md:rounded-xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </button>
                    </div>
                </div>
                
                <!-- Refresh Button -->
                <button onclick="location.reload()" 
                    class="group relative w-full py-2.5 md:py-4 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 hover:from-blue-700 hover:via-purple-700 hover:to-pink-700 text-white rounded-xl md:rounded-2xl font-bold shadow-2xl hover:shadow-purple-500/50 transition-all transform hover:scale-[1.02] active:scale-95 text-xs md:text-base lg:text-lg overflow-hidden">
                    <span class="relative z-10 flex items-center justify-center gap-2">
                        <i class="fas fa-sync-alt group-hover:animate-spin text-sm md:text-base"></i>
                        পেজ রিফ্রেশ করুন

                    </span>
                    <div class="absolute inset-0 bg-gradient-to-r from-pink-600 via-purple-600 to-blue-600 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </button>
                
                <!-- Info Text -->
                <p class="text-center text-[10px] md:text-sm text-gray-600 dark:text-gray-400 mt-3 md:mt-4 flex items-center justify-center gap-1 md:gap-2">
                    <i class="fas fa-info-circle text-xs md:text-sm"></i>
                    আপনার ভোট নিরাপদে সংরক্ষিত হয়েছে
                </p>
            </div>
        </div>
    `;
            voteNowResultDiv.innerHTML = resultsHtml;

            // Animate with CSS
            voteNowResultDiv.style.opacity = '0';
            voteNowResultDiv.style.transform = 'translateY(50px)';
            setTimeout(() => {
                voteNowResultDiv.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
                voteNowResultDiv.style.opacity = '1';
                voteNowResultDiv.style.transform = 'translateY(0)';
            }, 100);

            // Animate items
            const items = voteNowResultDiv.querySelectorAll('.relative.group');
            items.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(30px)';
                setTimeout(() => {
                    item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, 300 + (index * 100));
            });
        }
    </script>

    <script>
        function toggleFaq(index) {
            const answer = document.getElementById(`faq-answer-${index}`);
            const icon = document.getElementById(`faq-icon-${index}`);

            if (answer.classList.contains('hidden')) {
                answer.classList.remove('hidden');
                answer.style.maxHeight = '0';
                answer.style.opacity = '0';
                setTimeout(() => {
                    answer.style.transition = 'max-height 0.3s ease, opacity 0.3s ease';
                    answer.style.maxHeight = '500px';
                    answer.style.opacity = '1';
                }, 10);
                icon.style.transform = 'rotate(180deg)';
            } else {
                answer.style.transition = 'max-height 0.3s ease, opacity 0.3s ease';
                answer.style.maxHeight = '0';
                answer.style.opacity = '0';
                setTimeout(() => {
                    answer.classList.add('hidden');
                }, 300);
                icon.style.transform = 'rotate(0deg)';
            }
        }

        function toggleReadMore(index) {
            const preview = document.getElementById(`faq-preview-${index}`);
            const full = document.getElementById(`faq-full-${index}`);
            const btn = document.getElementById(`read-more-btn-${index}`);

            if (full.classList.contains('hidden')) {
                preview.classList.add('hidden');
                full.classList.remove('hidden');
                btn.textContent = 'Read less';
            } else {
                preview.classList.remove('hidden');
                full.classList.add('hidden');
                btn.textContent = 'Read more';
            }
        }
    </script>

    <script>
        function toggleReadMoreDescription() {
            const readMoreBtn = document.getElementById('readMoreBtn');
            const hiddenContent = document.querySelector('.prose.dark\\:prose-invert.max-w-none.mb-6.text-sm.md\\:text-base.hidden');

            if (!hiddenContent) {
                console.error('Hidden content not found');
                return;
            }

            if (hiddenContent.classList.contains('hidden')) {
                hiddenContent.classList.remove('hidden');
                hiddenContent.style.maxHeight = '0';
                hiddenContent.style.opacity = '0';
                
                setTimeout(() => {
                    hiddenContent.style.transition = 'max-height 0.6s ease, opacity 0.6s ease';
                    hiddenContent.style.maxHeight = '5000px';
                    hiddenContent.style.opacity = '1';
                    
                    setTimeout(() => {
                        hiddenContent.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }, 100);
                }, 10);
                
                readMoreBtn.style.transition = 'transform 0.2s ease';
                readMoreBtn.style.transform = 'scale(0.9)';
                setTimeout(() => {
                    readMoreBtn.style.transform = 'scale(1)';
                    readMoreBtn.innerHTML = '<i class="fas fa-chevron-up mr-1"></i>কম পড়ুন';
                }, 200);
            } else {
                hiddenContent.style.transition = 'max-height 0.5s ease, opacity 0.5s ease';
                hiddenContent.style.maxHeight = '0';
                hiddenContent.style.opacity = '0';
                
                setTimeout(() => {
                    hiddenContent.classList.add('hidden');
                    hiddenContent.style.maxHeight = '';
                    hiddenContent.style.opacity = '';
                    readMoreBtn.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 500);
                
                readMoreBtn.style.transition = 'transform 0.2s ease';
                readMoreBtn.style.transform = 'scale(0.9)';
                setTimeout(() => {
                    readMoreBtn.style.transform = 'scale(1)';
                    readMoreBtn.innerHTML = '<i class="fas fa-chevron-down mr-1"></i>আরও পড়ুন';
                }, 200);
            }
        }

        window.addEventListener('DOMContentLoaded', () => {
            const readMoreBtn = document.getElementById('readMoreBtn');
            if (readMoreBtn && window.innerWidth >= 768) {
                readMoreBtn.addEventListener('mouseenter', () => {
                    readMoreBtn.style.transition = 'transform 0.3s ease';
                    readMoreBtn.style.transform = 'scale(1.05)';
                });
                readMoreBtn.addEventListener('mouseleave', () => {
                    readMoreBtn.style.transform = 'scale(1)';
                });
            }
        });
    </script>

    <!-- Keep the social share functions as they were -->
    <script>
        function shareOnFacebook() {
            const url = window.location.href;
            const title = encodeURIComponent('{{ $vote->title }}');
            const description = encodeURIComponent('{{ $vote->introduction }}');
            const fbShareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}&quote=${title} - ${description}`;
            window.open(fbShareUrl, '_blank');
        }

        function shareOnTwitter() {
            const url = window.location.href;
            const text = encodeURIComponent('আমি এই ভোটে অংশগ্রহণ করেছি। আপনারা ও অংশগ্রহণ করুন!');
            const twitterShareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${text}`;
            window.open(twitterShareUrl, '_blank');
        }

        function shareOnLinkedIn() {
            const url = window.location.href;
            const title = encodeURIComponent('{{ $vote->title }}');
            const description = encodeURIComponent('{{ $vote->introduction }}');
            const linkedInShareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}&title=${title}&summary=${description}`;
            window.open(linkedInShareUrl, '_blank');
        }

        function shareOnWhatsApp() {
            const url = window.location.href;
            const title = encodeURIComponent('{{ $vote->title }}');
            const description = encodeURIComponent('{{ $vote->introduction }}');
            window.open(`https://wa.me/?text=${title} - ${description} ${url}`, '_blank');
        }

        function copyToClipboard() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => {
                const notification = document.createElement('div');
                notification.className = 'fixed top-4 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg z-50';
                notification.innerHTML = '<i class="fas fa-check-circle mr-2"></i>লিংক কপি করা হয়েছে!';
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100px)';
                document.body.appendChild(notification);

                setTimeout(() => {
                    notification.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    notification.style.opacity = '1';
                    notification.style.transform = 'translateX(0)';
                }, 10);

                setTimeout(() => {
                    notification.style.opacity = '0';
                    notification.style.transform = 'translateX(100px)';
                    setTimeout(() => notification.remove(), 300);
                }, 2000);
            }).catch(err => {
                alert('লিংক কপি করতে ব্যর্থ হয়েছে');
            });
        }

        function shareResultOnFacebook() {
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent('আমি {{ $vote->title }} এ ভোট দিয়েছি! আপনিও আপনার মতামত দিন।');
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}&quote=${title}`, '_blank', 'width=600,height=400');
        }

        function shareResultOnTwitter() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent('আমি এইমাত্র {{ $vote->title }} এ ভোট দিয়েছি! আপনিও অংশগ্রহণ করুন।');
            window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank', 'width=600,height=400');
        }

        function shareResultOnLinkedIn() {
            const url = encodeURIComponent(window.location.href);
            window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${url}`, '_blank', 'width=600,height=400');
        }

        function shareResultOnWhatsApp() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent('আমি এইমাত্র {{ $vote->title }} এ ভোট দিয়েছি! আপনিও অংশগ্রহণ করুন।');
            window.open(`https://wa.me/?text=${text} ${url}`, '_blank');
        }

        function copyResultToClipboard() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => {
                const notification = document.createElement('div');
                notification.className = 'fixed top-4 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg z-[9999]';
                notification.innerHTML = '<i class="fas fa-check-circle mr-2"></i>লিংক কপি হয়েছে!';
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100px)';
                document.body.appendChild(notification);

                setTimeout(() => {
                    notification.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    notification.style.opacity = '1';
                    notification.style.transform = 'translateX(0)';
                }, 10);

                setTimeout(() => {
                    notification.style.opacity = '0';
                    notification.style.transform = 'translateX(100px)';
                    setTimeout(() => notification.remove(), 300);
                }, 2000);
            }).catch(err => {
                alert('লিংক কপি করতে ব্যর্থ হয়েছে');
            });
        }
    </script>
@endpush

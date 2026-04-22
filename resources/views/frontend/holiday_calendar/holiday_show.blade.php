@extends('frontend.layouts.app')
@push('css')
    <style>
        @keyframes snowfall {
            0% { transform: translateY(-10px) translateX(0); opacity: 1; }
            100% { transform: translateY(100vh) translateX(20px); opacity: 0.3; }
        }
        @keyframes rain {
            0% { transform: translateY(-10px); opacity: 0.8; }
            100% { transform: translateY(100vh); opacity: 0; }
        }
        @keyframes sunshine {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 0.6; }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        @keyframes modalSlideIn {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes walkCycle {
            0%, 100% { transform: translateX(0) scaleX(1); }
            50% { transform: translateX(10px) scaleX(1.05); }
        }
        @keyframes sway {
            0%, 100% { transform: rotate(-2deg); }
            50% { transform: rotate(2deg); }
        }
        @keyframes hairFlow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-3px); }
        }
        @keyframes sparkle {
            0%, 100% { opacity: 0; transform: scale(0); }
            50% { opacity: 1; transform: scale(1); }
        }
        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        .snow-particle {
            position: fixed;
            background: rgb(105, 72, 72);
            border-radius: 50%;
            pointer-events: none;
            z-index: 10;
            animation: snowfall linear infinite;
        }
        .rain-particle {
            position: fixed;
            background: linear-gradient(to bottom, rgba(224, 174, 216, 0.8), transparent);
            width: 2px;
            pointer-events: none;
            z-index: 10;
            animation: rain linear infinite;
        }
        .sunshine-effect {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 50% 20%, rgba(255, 215, 0, 0.2), transparent 60%);
            pointer-events: none;
            z-index: 5;
            animation: sunshine 3s ease-in-out infinite;
        }
        .traveler {
            position: fixed;
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 20;
            pointer-events: none;
            filter: drop-shadow(0 10px 25px rgba(0, 0, 0, 0.15));
        }
        .traveler-woman {
            width: 80px;
            height: 120px;
            position: relative;
            animation: walkCycle 2s ease-in-out infinite;
        }
        .woman-body {
            animation: sway 3s ease-in-out infinite;
            transform-origin: bottom center;
        }
        .woman-hair {
            animation: hairFlow 2.5s ease-in-out infinite;
        }
        .sparkle-effect {
            position: absolute;
            width: 8px;
            height: 8px;
            background: radial-gradient(circle, #ffd700, transparent);
            border-radius: 50%;
            animation: sparkle 2s ease-in-out infinite;
        }
        .fashion-bag {
            animation: sway 2.5s ease-in-out infinite reverse;
            transform-origin: top center;
        }
        .card-3d {
            transform-style: preserve-3d;
            transition: transform 0.6s;
        }
        .card-3d:hover {
            transform: rotateY(10deg) rotateX(5deg) scale(1.05);
        }
        .calendar-3d {
            transform-style: preserve-3d;
            transition: all 0.5s ease;
        }
        .calendar-3d:hover {
            transform: translateZ(20px) scale(1.02);
        }
        .table-3d {
            transform-style: preserve-3d;
            perspective: 1000px;
        }
        .table-row-3d {
            transition: all 0.3s ease;
        }
        .table-row-3d:hover {
            transform: translateZ(10px) scale(1.02);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        /* Touch support for mobile */
        .table-row-3d:active,
        .table-row-3d.touch-active {
            transform: translateZ(10px) scale(1.02);
            background-color: #eef2ff !important;
        }
        
        .dark .table-row-3d:active,
        .dark .table-row-3d.touch-active {
            background-color: #374151 !important;
        }
        
        /* Improve touch target size on mobile */
        @media (max-width: 768px) {
            .table-row-3d td {
                padding: 1rem 0.75rem !important;
            }
        }
        .countdown-3d {
            transform-style: preserve-3d;
            animation: float 3s ease-in-out infinite;
        }
        .link-card-3d {
            transform-style: preserve-3d;
            perspective: 1000px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .link-card-3d:hover {
            transform: translateY(-10px) rotateX(5deg) rotateY(-5deg) scale(1.05);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2), 0 0 20px rgba(99, 102, 241, 0.3);
        }
        .link-card-inner {
            transform: translateZ(30px);
        }
        .share-btn {
            transition: all 0.3s ease;
        }
        .share-btn:hover {
            transform: translateY(-3px) scale(1.1);
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(8px);
        }
        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            animation: modalSlideIn 0.3s ease-out;
        }
        .year-badge {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(99, 102, 241, 0.95);
            backdrop-filter: blur(10px);
            padding: 0.75rem 1.5rem;
            border-radius: 9999px;
            font-weight: 700;
            font-size: 1.25rem;
            color: white;
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
            border: 3px solid white;
        }
        .header-share-btn {
            transition: all 0.3s ease;
        }
        .header-share-btn:hover {
            transform: scale(1.1);
            background: rgba(255, 255, 255, 0.3);
        }
        .stage-wrapper {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 150px;
            background: linear-gradient(to top, rgba(99, 102, 241, 0.1), transparent);
            pointer-events: none;
            z-index: 19;
        }
        
        .stage-platform {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, 
                transparent 0%, 
                rgba(99, 102, 241, 0.3) 20%, 
                rgba(168, 85, 247, 0.5) 50%, 
                rgba(99, 102, 241, 0.3) 80%, 
                transparent 100%);
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.3);
        }
    </style>
@endpush
@section('content')
<div class="min-h-screen bg-gradient-to-b from-white to-gray-50 dark:from-gray-950 dark:to-gray-900">
    <div id="weatherContainer" class="fixed inset-0 pointer-events-none" style="z-index: 5;"></div>
    <div id="travelerContainer" class="fixed inset-0 pointer-events-none" style="z-index: 20;"></div>
    <div class="stage-wrapper">
        <div class="stage-platform"></div>
    </div>

    <!-- Share Modal -->
    <div id="shareModal" class="modal">
        <div class="modal-content bg-white dark:bg-gray-800 rounded-3xl shadow-2xl max-w-md w-full mx-4 p-8 relative">
            <button onclick="closeShareModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-2">শেয়ার করুন</h2>
                <p class="text-gray-600 dark:text-gray-400">আপনার পছন্দের প্ল্যাটফর্ম নির্বাচন করুন</p>
            </div>

            <div class="space-y-3">
                <button onclick="shareOnFacebook(); closeShareModal();" class="w-full flex items-center gap-4 p-4 bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/20 dark:hover:bg-blue-900/40 rounded-xl transition-all group">
                    <div class="flex items-center justify-center w-12 h-12 bg-blue-600 rounded-full group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </div>
                    <div class="text-left flex-1">
                        <h3 class="font-bold text-gray-800 dark:text-gray-100">ফেসবুক</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">ফেসবুকে শেয়ার করুন</p>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>

                <button onclick="shareOnTwitter(); closeShareModal();" class="w-full flex items-center gap-4 p-4 bg-sky-50 hover:bg-sky-100 dark:bg-sky-900/20 dark:hover:bg-sky-900/40 rounded-xl transition-all group">
                    <div class="flex items-center justify-center w-12 h-12 bg-sky-500 rounded-full group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                    </div>
                    <div class="text-left flex-1">
                        <h3 class="font-bold text-gray-800 dark:text-gray-100">টুইটার</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">এই ক্যালেন্ডারটি টুইট করুন</p>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>

                <button onclick="shareOnWhatsApp(); closeShareModal();" class="w-full flex items-center gap-4 p-4 bg-green-50 hover:bg-green-100 dark:bg-green-900/20 dark:hover:bg-green-900/40 rounded-xl transition-all group">
                    <div class="flex items-center justify-center w-12 h-12 bg-green-600 rounded-full group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                        </svg>
                    </div>
                    <div class="text-left flex-1">
                        <h3 class="font-bold text-gray-800 dark:text-gray-100">হোয়াটসঅ্যাপ</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">হোয়াটসঅ্যাপে শেয়ার করুন</p>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>

                <button onclick="copyLink(); closeShareModal();" class="w-full flex items-center gap-4 p-4 bg-gray-50 hover:bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 rounded-xl transition-all group">
                    <div class="flex items-center justify-center w-12 h-12 bg-gray-600 rounded-full group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="text-left flex-1">
                        <h3 class="font-bold text-gray-800 dark:text-gray-100">লিঙ্ক কপি করুন</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">ক্লিপবোর্ডে কপি করুন</p>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- HEADER SECTION -->
    <header class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 py-16 px-4 shadow-2xl relative" style="perspective: 1000px;">
        <!-- Share Button in Header -->
        <button onclick="openShareModal()" class="header-share-btn absolute top-4 right-4 bg-white/20 backdrop-blur-md hover:bg-white/30 text-white px-4 py-2 rounded-full shadow-lg flex items-center gap-2 z-10">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
            </svg>
            <span class="hidden sm:inline">শেয়ার করুন</span>
        </button>

        <div class="max-w-7xl mx-auto text-center mt-4">
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-4 tracking-tight drop-shadow-lg" id="heroTitle">
                {{ $holidayCalendar->title }}
            </h1>
            <p class="text-lg md:text-xl text-white/90 mb-8 max-w-3xl mx-auto" id="heroIntroduction">
                {{ $holidayCalendar->introduction }}
            </p>
            
            <!-- Next Holiday Info -->
            <div id="nextHolidayInfo" class="mb-6 text-white/90">
                <p class="text-lg font-semibold">পরবর্তী ছুটি: <span id="nextHolidayName" class="text-yellow-300"></span></p>
            </div>

            <!-- Countdown Timer -->
            <div class="flex flex-wrap justify-center gap-4 md:gap-6">
                <div class="countdown-3d bg-white/20 backdrop-blur-md rounded-2xl p-4 md:p-6 shadow-2xl border border-white/30 hover:shadow-3xl">
                    <div id="days" class="text-3xl md:text-5xl font-bold text-white mb-2">00</div>
                    <div class="text-sm md:text-base text-white/90 uppercase tracking-wider">দিন</div>
                </div>
                <div class="countdown-3d bg-white/20 backdrop-blur-md rounded-2xl p-4 md:p-6 shadow-2xl border border-white/30 hover:shadow-3xl">
                    <div id="hours" class="text-3xl md:text-5xl font-bold text-white mb-2">00</div>
                    <div class="text-sm md:text-base text-white/90 uppercase tracking-wider">ঘণ্টা</div>
                </div>
                <div class="countdown-3d bg-white/20 backdrop-blur-md rounded-2xl p-4 md:p-6 shadow-2xl border border-white/30 hover:shadow-3xl">
                    <div id="minutes" class="text-3xl md:text-5xl font-bold text-white mb-2">00</div>
                    <div class="text-sm md:text-base text-white/90 uppercase tracking-wider">মিনিট</div>
                </div>
                <div class="countdown-3d bg-white/20 backdrop-blur-md rounded-2xl p-4 md:p-6 shadow-2xl border border-white/30 hover:shadow-3xl">
                    <div id="seconds" class="text-3xl md:text-5xl font-bold text-white mb-2">00</div>
                    <div class="text-sm md:text-base text-white/90 uppercase tracking-wider">সেকেন্ড</div>
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- LEFT COLUMN -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Calendar Image -->
                @if($holidayCalendar->photo)
                <div class="card-3d bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden border border-gray-100 dark:border-gray-700">
                    <img src="{{ $holidayCalendar->photo }}" alt="{{ $holidayCalendar->title }}" class="h-auto mx-auto calendar-3d hover:shadow-3xl">
                </div>
                @endif

               
                <!-- Holiday Table Card -->
                <div id="holidays" class="card-3d bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden border border-gray-100 dark:border-gray-700">
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-4">
                        <h2 class="text-2xl font-bold text-white">আসন্ন ছুটির দিন {{ Helper::bnNumber($holidayCalendar->holiday_year) }}</h2>
                    </div>
                    <div class="overflow-x-auto table-3d">
                        <table class="w-full">
                            <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">তারিখ</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">ছুটির নাম</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">ধরন</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($holidays as $holiday)
                                <tr class="table-row-3d hover:bg-indigo-50 dark:hover:bg-gray-700 transition-all cursor-pointer" title=" {{@$holiday->holiday_note }}">
                                    <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100 font-medium">
                                        {{ Helper::bnDate($holiday->holiday_date) }}
                                    </td>
                                    <td class="px-6 py-4 text-sm font-bold text-gray-900 dark:text-gray-100" title="{{@$holiday->holiday_note}}">
                                        {{ $holiday->holiday_name }}  
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                            {{ $holiday->type === 'Public' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 
                                               ($holiday->type === 'Religious' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200' : 
                                               ($holiday->type === 'Business' ? 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200' : 
                                               'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200')) }}">
                                        {{ $holiday->type === 'Public' ? 'সার্বজনীন' : 
                                           ($holiday->type === 'Religious' ? 'ধর্মীয়' : 
                                           ($holiday->type === 'Business' ? 'ব্যবসায়িক' : 'সাধারণ')) }}
                                        </span>
                                        @if($holiday->dependent_on_moon == 1)
                                            <span class="ml-2" title="চাঁদ দেখার  উপর  নির্ভরশীল">🌙</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 text-center">
                                        মোট {{ Helper::bnNumber(count($holidays)) }} টি ছুটির দিন রয়েছে।
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
             
            <!-- Download Button Section -->
            @if(@$holidayCalendar->calendar_image_link)
            <div class="flex justify-center mt-8 mb-4" style="perspective: 1000px;">
                <a href="{{ $holidayCalendar->calendar_image_link }}" 
                   target="_blank" target="_blank"
                   class="group relative inline-flex items-center gap-3 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-bold px-8 py-4 rounded-full shadow-xl hover:shadow-2xl transform transition-all duration-500 hover:scale-105 hover:-rotate-1 overflow-hidden ring-4 ring-indigo-100 dark:ring-gray-700"
                   style="animation: float 4s ease-in-out infinite;"><!-- Shine Effect -->
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/40 to-transparent translate-x-[-200%] group-hover:translate-x-[200%] transition-transform duration-1000 ease-in-out skew-x-12"></div>
                    <!-- Icon Container -->
                    <div class="relative bg-white/20 p-2 rounded-full group-hover:bg-white/30 transition-colors duration-300">
                        <svg class="w-6 h-6 text-white transform group-hover:translate-y-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                    </div>
                    
                    <span class="text-lg tracking-wide relative z-10">ক্যালেন্ডার ডাউনলোড করুন</span>
                    
                    <!-- Arrow Icon -->
                    <svg class="w-5 h-5 text-white/80 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>
            @endif

                <!-- Description -->
                @if($holidayCalendar->description)
                <div class="card-3d bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-6 md:p-8 border border-gray-100 dark:border-gray-700">
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-800 dark:text-gray-100 mb-6">এই ক্যালেন্ডার সম্পর্কে</h2>
                    <div class="prose prose-lg dark:prose-invert max-w-none text-gray-700 dark:text-gray-300 ck-content">
                        {!! $holidayCalendar->description !!}
                    </div>
                </div>
                @endif

                <!-- Calendar Grid -->
                <div id="calendar">
                    <div id="calendarContainer" class="space-y-8">
                        <!-- Calendars will be generated by JavaScript -->
                    </div>
                </div>
 <!-- FAQs Section -->
            @if($holidayCalendar->faqs && json_decode($holidayCalendar->faqs))
            <div class="card-3d bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-6 md:p-8 border border-gray-100 dark:border-gray-700">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800 dark:text-gray-100 mb-6">প্রায়শই জিজ্ঞাসিত প্রশ্নাবলী</h2>
                <div class="space-y-4">
                    @foreach(json_decode($holidayCalendar->faqs, true) as $index => $faq)
                    <div class="border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden">
                        <button onclick="toggleFaq({{ $index }})" class="w-full flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-all">
                            <h3 class="text-lg font-bold text-indigo-600 dark:text-indigo-400 text-left">{{ $faq['question'] }}</h3>
                            <svg id="faq-icon-{{ $index }}" class="w-5 h-5 text-gray-600 dark:text-gray-400 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="faq-{{ $index }}" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <p class="p-4 text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800">{{ $faq['answer'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            @endif

                <!-- Social Share Section - Below Calendar -->
                <div class="card-3d bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-6 md:p-8 border border-gray-100 dark:border-gray-700">
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6 text-center">এই ক্যালেন্ডারটি শেয়ার করুন</h2>
                    <div class="flex flex-wrap justify-center gap-4">
                        <button onclick="shareOnFacebook()" class="share-btn bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-full shadow-lg flex items-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                            Facebook
                        </button>
                        <button onclick="shareOnTwitter()" class="share-btn bg-sky-500 hover:bg-sky-600 text-white px-6 py-3 rounded-full shadow-lg flex items-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                            Twitter
                        </button>
                        <button onclick="shareOnWhatsApp()" class="share-btn bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-full shadow-lg flex items-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                            </svg>
                            WhatsApp
                        </button>
                        <button onclick="copyLink()" class="share-btn bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-full shadow-lg flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            Copy Link
                        </button>
                    </div>
                </div>
                
            </div>

            <!-- RIGHT COLUMN -->
            <div id="events" class="space-y-6">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">
                     লিংক
                    <span class="text-sm font-normal text-gray-500 dark:text-gray-400 ml-2">(ডাউনলোড  করুন )</span>
                </h2>
                
                <!-- Download Calendar -->
                @if($holidayCalendar->calendar_image_link)
                <a href="{{ $holidayCalendar->calendar_image_link }}" target="_blank"  class="block" id="downloadButton">
                    <div class="link-card-3d bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                        <div class="link-card-inner">
                            <div class="aspect-video bg-gradient-to-br from-blue-400 to-indigo-600 flex items-center justify-center relative overflow-hidden">
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent transform -skew-x-12 translate-x-full group-hover:translate-x-[-200%] transition-transform duration-1000"></div>
                                <svg class="w-16 h-16 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100">ক্যালেন্ডার ডাউনলোড করুন</h3>
                                <p class="text-gray-600 dark:text-gray-400 mt-2">মুদ্রণযোগ্য সংস্করণ পান</p>
                            </div>
                        </div>
                    </div>
                </a>
                @endif

                <a href="javascript:void(0)" onclick="openShareModal()" class="block">
                    <div class="link-card-3d bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                        <div class="link-card-inner">
                            <div class="aspect-video bg-gradient-to-br from-orange-400 to-red-600 flex items-center justify-center relative overflow-hidden">
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent transform -skew-x-12 translate-x-full group-hover:translate-x-[-200%] transition-transform duration-1000"></div>
                                <svg class="w-16 h-16 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                                </svg>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100">ক্যালেন্ডার শেয়ার করুন</h3>
                                <p class="text-gray-600 dark:text-gray-400 mt-2">বন্ধুদের সাথে শেয়ার করুন</p>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Related Calendars Section -->
                @if($relatedHolidays->count() > 0)
                <div class="mt-8">
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">
                        সম্পর্কিত ক্যালেন্ডার
                        <span class="text-sm font-normal text-gray-500 dark:text-gray-400 ml-2">({{ $relatedHolidays->count() }})</span>
                    </h2>
                    <div class="space-y-4">
                        @foreach($relatedHolidays as $related)
                        <a href="{{ url('calendar', $related->slug) }}" class="block">
                            <div class="link-card-3d bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700 hover:border-indigo-500 dark:hover:border-indigo-400 transition-all">
                                <div class="relative">
                                    @if($related->photo)
                                    <img src="{{ $related->photo }}" alt="{{ $related->title }}" class="w-full h-32 object-cover">
                                    @else
                                    <div class="w-full h-32 bg-gradient-to-br from-indigo-400 to-purple-600 flex items-center justify-center">
                                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    @endif
                                    <!-- Year Badge Overlay -->
                                    <div class="year-badge">
                                        {{ $related->holiday_year }}
                                    </div>
                                </div>
                                <div class="p-4">
                                    <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 line-clamp-2 mb-1">
                                        {{ $related->title }}
                                    </h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        দেখতে ক্লিক করুন
                                    </p>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            
        </div>
    </main>

</div>
@endsection
@push('js')
<script>
// Modal Functions
function openShareModal() {
    document.getElementById('shareModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeShareModal() {
    document.getElementById('shareModal').classList.remove('show');
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
document.getElementById('shareModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeShareModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeShareModal();
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const holidayYear = {{ $holidayCalendar->holiday_year }};
    const holidaysData = @json($holidays);
    
    // Find next holiday
    function findNextHoliday() {
        const now = new Date();
        const sortedHolidays = holidaysData
            .map(h => ({...h, dateObj: new Date(h.holiday_date)}))
            .sort((a, b) => a.dateObj - b.dateObj);
        
        let nextHoliday = sortedHolidays.find(h => h.dateObj >= now);
        if (!nextHoliday && sortedHolidays.length > 0) {
            nextHoliday = sortedHolidays[0];
        }
        return nextHoliday;
    }

    // Countdown Timer
    function updateCountdown() {
        const nextHoliday = findNextHoliday();
        if (!nextHoliday) {
            document.getElementById('nextHolidayInfo').style.display = 'none';
            return;
        }
        
        document.getElementById('nextHolidayName').textContent = nextHoliday.holiday_name;
        const target = nextHoliday.dateObj.getTime();
        const now = new Date().getTime();
        const diff = target - now;

        if (diff > 0) {
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            document.getElementById('days').textContent = String(days).padStart(2, '0');
            document.getElementById('hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
        } else if (diff > -86400000) {
            document.getElementById('nextHolidayName').textContent = nextHoliday.holiday_name + ' - Today! 🎉';
            document.getElementById('days').innerHTML = '<span style="font-size: 2rem;">🎉</span>';
            document.getElementById('hours').innerHTML = '<span style="font-size: 2rem;">🎊</span>';
            document.getElementById('minutes').innerHTML = '<span style="font-size: 2rem;">🎈</span>';
            document.getElementById('seconds').innerHTML = '<span style="font-size: 2rem;">🎁</span>';
        }
    }
    setInterval(updateCountdown, 1000);
    updateCountdown();

    // Generate Calendar
    function generateCalendar() {
        const container = document.getElementById('calendarContainer');
        const months = ['January', 'February', 'March', 'April', 'May', 'June', 
                      'July', 'August', 'September', 'October', 'November', 'December'];

        const holidayMap = {};
        holidaysData.forEach(holiday => {
            const date = new Date(holiday.holiday_date);
            const key = `${date.getFullYear()}-${date.getMonth()}-${date.getDate()}`;
            holidayMap[key] = holiday;
        });

        months.forEach((month, monthIndex) => {
            const monthDiv = document.createElement('div');
            monthDiv.className = 'calendar-month calendar-3d bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-6 border border-gray-100 dark:border-gray-700';
            monthDiv.dataset.month = monthIndex;

            const firstDay = new Date(holidayYear, monthIndex, 1).getDay();
            const daysInMonth = new Date(holidayYear, monthIndex + 1, 0).getDate();

            let calendarHTML = `
                <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6 text-center bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-xl shadow-lg">${month} ${holidayYear}</h3>
                <div class="grid grid-cols-7 gap-2">
                    <div class="text-center font-semibold text-gray-600 dark:text-gray-400 py-2">Sun</div>
                    <div class="text-center font-semibold text-gray-600 dark:text-gray-400 py-2">Mon</div>
                    <div class="text-center font-semibold text-gray-600 dark:text-gray-400 py-2">Tue</div>
                    <div class="text-center font-semibold text-gray-600 dark:text-gray-400 py-2">Wed</div>
                    <div class="text-center font-semibold text-gray-600 dark:text-gray-400 py-2">Thu</div>
                    <div class="text-center font-semibold text-gray-600 dark:text-gray-400 py-2">Fri</div>
                    <div class="text-center font-semibold text-gray-600 dark:text-gray-400 py-2">Sat</div>
            `;

            for (let i = 0; i < firstDay; i++) {
                calendarHTML += '<div></div>';
            }

            const today = new Date();
            for (let day = 1; day <= daysInMonth; day++) {
                const isToday = (monthIndex === today.getMonth() && day === today.getDate() && holidayYear === today.getFullYear());
                const holidayKey = `${holidayYear}-${monthIndex}-${day}`;
                const holiday = holidayMap[holidayKey];
                
                let dayClass = 'text-center py-3 rounded-lg transition-all cursor-pointer transform hover:scale-110 text-gray-800 dark:text-gray-200';
                
                if (isToday) {
                    dayClass += ' bg-indigo-600 text-white font-bold shadow-lg';
                } else if (holiday) {
                    dayClass += ' bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 font-bold shadow-md hover:shadow-lg';
                } else {
                    dayClass += ' hover:bg-indigo-100 dark:hover:bg-gray-700 hover:shadow-md';
                }
                
                const title = holiday ? holiday.holiday_name : '';
                calendarHTML += `<div class="${dayClass}" title="${title}">${day}</div>`;
            }

            calendarHTML += '</div>';
            monthDiv.innerHTML = calendarHTML;
            container.appendChild(monthDiv);
        });
    }

    // Weather Effects
    let currentWeather = null;
    const weatherContainer = document.getElementById('weatherContainer');

    function clearWeather() {
        weatherContainer.innerHTML = '';
        currentWeather = null;
    }

    function createSnow() {
        if (currentWeather === 'snow') return;
        clearWeather();
        currentWeather = 'snow';
        
        for (let i = 0; i < 50; i++) {
            setTimeout(() => {
                const snow = document.createElement('div');
                snow.className = 'snow-particle';
                snow.style.left = Math.random() * 100 + '%';
                snow.style.width = (Math.random() * 3 + 2) + 'px';
                snow.style.height = snow.style.width;
                snow.style.animationDuration = (Math.random() * 3 + 2) + 's';
                snow.style.animationDelay = Math.random() * 2 + 's';
                weatherContainer.appendChild(snow);
            }, i * 100);
        }
    }

    function createRain() {
        if (currentWeather === 'rain') return;
        clearWeather();
        currentWeather = 'rain';
        
        for (let i = 0; i < 40; i++) {
            setTimeout(() => {
                const rain = document.createElement('div');
                rain.className = 'rain-particle';
                rain.style.left = Math.random() * 100 + '%';
                rain.style.height = (Math.random() * 30 + 20) + 'px';
                rain.style.animationDuration = (Math.random() * 0.5 + 0.5) + 's';
                rain.style.animationDelay = Math.random() + 's';
                weatherContainer.appendChild(rain);
            }, i * 50);
        }
    }

    function createSunshine() {
        if (currentWeather === 'sunshine') return;
        clearWeather();
        currentWeather = 'sunshine';
        
        const sun = document.createElement('div');
        sun.className = 'sunshine-effect';
        weatherContainer.appendChild(sun);
    }

    // Modern Woman Traveler Animation
    const travelerContainer = document.getElementById('travelerContainer');
    const traveler = document.createElement('div');
    traveler.className = 'traveler';
    traveler.innerHTML = `
        <svg class="traveler-woman" viewBox="0 0 100 150" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="skinGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" style="stop-color:#ffdbac;stop-opacity:1" />
                    <stop offset="100%" style="stop-color:#f4c097;stop-opacity:1" />
                </linearGradient>
                <linearGradient id="hairGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" style="stop-color:#8b4513;stop-opacity:1" />
                    <stop offset="100%" style="stop-color:#654321;stop-opacity:1" />
                </linearGradient>
                <linearGradient id="dressGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" style="stop-color:#ec4899;stop-opacity:1" />
                    <stop offset="50%" style="stop-color:#d946ef;stop-opacity:1" />
                    <stop offset="100%" style="stop-color:#a855f7;stop-opacity:1" />
                </linearGradient>
                <filter id="glow">
                    <feGaussianBlur stdDeviation="2" result="coloredBlur"/>
                    <feMerge>
                        <feMergeNode in="coloredBlur"/>
                        <feMergeNode in="SourceGraphic"/>
                    </feMerge>
                </filter>
            </defs>
            
            <!-- Shadow -->
            <ellipse cx="50" cy="145" rx="20" ry="3" fill="rgba(0,0,0,0.2)" />
            
            <g class="woman-body">
                <!-- Dress -->
                <path d="M 35 70 Q 30 90 28 110 L 28 135 Q 28 138 31 138 L 40 138 Q 42 138 42 135 L 42 115 L 50 115 L 58 115 L 58 135 Q 58 138 60 138 L 69 138 Q 72 138 72 135 L 72 110 Q 70 90 65 70 Z" 
                      fill="url(#dressGradient)" 
                      stroke="#c026d3" 
                      stroke-width="0.5"
                      filter="url(#glow)"/>
                
                <!-- Dress Pattern -->
                <circle cx="42" cy="85" r="2" fill="#fde047" opacity="0.6"/>
                <circle cx="50" cy="80" r="2.5" fill="#fde047" opacity="0.6"/>
                <circle cx="58" cy="85" r="2" fill="#fde047" opacity="0.6"/>
                <circle cx="45" cy="95" r="2" fill="#fde047" opacity="0.6"/>
                <circle cx="55" cy="95" r="2" fill="#fde047" opacity="0.6"/>
                
                <!-- Body/Torso -->
                <rect x="40" y="50" width="20" height="20" rx="3" fill="url(#dressGradient)" stroke="#c026d3" stroke-width="0.5"/>
                
                <!-- Neck -->
                <rect x="47" y="42" width="6" height="8" rx="2" fill="url(#skinGradient)"/>
                
                <!-- Head -->
                <circle cx="50" cy="30" r="12" fill="url(#skinGradient)" stroke="#e0a875" stroke-width="0.5"/>
                
                <!-- Hair (with flow animation) -->
                <g class="woman-hair">
                    <!-- Hair back -->
                    <path d="M 38 22 Q 35 18 35 25 Q 35 35 38 40 L 45 48 Q 48 50 50 50 Q 52 50 55 48 L 62 40 Q 65 35 65 25 Q 65 18 62 22 Q 60 15 50 15 Q 40 15 38 22 Z" 
                          fill="url(#hairGradient)" 
                          stroke="#654321" 
                          stroke-width="0.5"/>
                    
                    <!-- Hair front/bangs -->
                    <path d="M 38 24 Q 40 22 42 23 Q 44 20 46 22 Q 48 18 50 22 Q 52 18 54 22 Q 56 20 58 23 Q 60 22 62 24" 
                          fill="url(#hairGradient)" 
                          stroke="none"/>
                    
                    <!-- Hair highlights -->
                    <path d="M 42 25 Q 44 23 46 25" stroke="#a0662f" stroke-width="0.8" fill="none" opacity="0.5"/>
                    <path d="M 54 25 Q 56 23 58 25" stroke="#a0662f" stroke-width="0.8" fill="none" opacity="0.5"/>
                </g>
                
                <!-- Face Details -->
                <!-- Eyes -->
                <ellipse cx="44" cy="28" rx="1.5" ry="2" fill="#2d1810"/>
                <ellipse cx="56" cy="28" rx="1.5" ry="2" fill="#2d1810"/>
                <circle cx="44.5" cy="27.5" r="0.5" fill="white"/>
                <circle cx="56.5" cy="27.5" r="0.5" fill="white"/>
                
                <!-- Eyelashes -->
                <path d="M 42.5 27 Q 42 26 41.5 26.5" stroke="#2d1810" stroke-width="0.5" fill="none"/>
                <path d="M 57.5 27 Q 58 26 58.5 26.5" stroke="#2d1810" stroke-width="0.5" fill="none"/>
                
                <!-- Eyebrows -->
                <path d="M 41 25 Q 44 24 47 25" stroke="#654321" stroke-width="0.8" stroke-linecap="round" fill="none"/>
                <path d="M 53 25 Q 56 24 59 25" stroke="#654321" stroke-width="0.8" stroke-linecap="round" fill="none"/>
                
                <!-- Nose -->
                <path d="M 50 30 Q 50 32 50 33" stroke="#e0a875" stroke-width="0.5" fill="none"/>
                
                <!-- Smile -->
                <path d="M 45 34 Q 50 36 55 34" stroke="#c8796f" stroke-width="1" stroke-linecap="round" fill="none"/>
                
                <!-- Blush -->
                <ellipse cx="42" cy="32" rx="3" ry="2" fill="#ff8fa3" opacity="0.3"/>
                <ellipse cx="58" cy="32" rx="3" ry="2" fill="#ff8fa3" opacity="0.3"/>
                
                <!-- Arms -->
                <!-- Left arm -->
                <path d="M 40 55 Q 35 60 32 70 Q 30 75 32 78" 
                      stroke="url(#skinGradient)" 
                      stroke-width="4" 
                      stroke-linecap="round" 
                      fill="none"/>
                
                <!-- Right arm with fashion bag -->
                <g class="fashion-bag">
                    <path d="M 60 55 Q 65 60 68 70 Q 70 75 68 78" 
                          stroke="url(#skinGradient)" 
                          stroke-width="4" 
                          stroke-linecap="round" 
                          fill="none"/>
                    
                    <!-- Shopping bag -->
                    <rect x="65" y="75" width="12" height="15" rx="1" 
                          fill="#fbbf24" 
                          stroke="#f59e0b" 
                          stroke-width="0.5"/>
                    <path d="M 68 75 Q 68 72 71 72 Q 74 72 74 75" 
                          stroke="#f59e0b" 
                          stroke-width="1" 
                          fill="none"/>
                    <circle cx="71" cy="82" r="1.5" fill="#ec4899"/>
                </g>
                
                <!-- Legs -->
                <!-- Left leg -->
                <line x1="42" y1="138" x2="42" y2="145" stroke="url(#skinGradient)" stroke-width="3" stroke-linecap="round"/>
                <!-- Right leg -->
                <line x1="58" y1="138" x2="58" y2="145" stroke="url(#skinGradient)" stroke-width="3" stroke-linecap="round"/>
                
                <!-- Shoes -->
                <ellipse cx="42" cy="146" rx="4" ry="2" fill="#ec4899" stroke="#c026d3" stroke-width="0.5"/>
                <ellipse cx="58" cy="146" rx="4" ry="2" fill="#ec4899" stroke="#c026d3" stroke-width="0.5"/>
                
                <!-- Accessories -->
                <!-- Necklace -->
                <circle cx="50" cy="48" r="2" fill="#fbbf24" stroke="#f59e0b" stroke-width="0.5" filter="url(#glow)"/>
                
                <!-- Bracelet on left arm -->
                <rect x="30" y="73" width="4" height="3" rx="1.5" fill="#a855f7" opacity="0.8"/>
            </g>
            
            <!-- Sparkles around her -->
            <circle class="sparkle-effect" cx="30" cy="40" r="2" fill="#fde047" style="animation-delay: 0s"/>
            <circle class="sparkle-effect" cx="70" cy="45" r="2" fill="#fde047" style="animation-delay: 0.5s"/>
            <circle class="sparkle-effect" cx="35" cy="60" r="2" fill="#ec4899" style="animation-delay: 1s"/>
            <circle class="sparkle-effect" cx="65" cy="65" r="2" fill="#ec4899" style="animation-delay: 1.5s"/>
            <circle class="sparkle-effect" cx="45" cy="50" r="2" fill="#a855f7" style="animation-delay: 0.8s"/>
            <circle class="sparkle-effect" cx="55" cy="55" r="2" fill="#a855f7" style="animation-delay: 1.2s"/>
            
            <!-- Heart effects -->
            <path d="M 25 30 Q 25 27 27 27 Q 29 27 29 29 Q 29 27 31 27 Q 33 27 33 30 Q 33 33 29 35 Q 25 33 25 30 Z" 
                  fill="#ff8fa3" 
                  opacity="0.6"
                  style="animation: heartbeat 2s ease-in-out infinite; animation-delay: 0.3s"/>
            
            <path d="M 67 35 Q 67 32 69 32 Q 71 32 71 34 Q 71 32 73 32 Q 75 32 75 35 Q 75 38 71 40 Q 67 38 67 35 Z" 
                  fill="#ff8fa3" 
                  opacity="0.6"
                  style="animation: heartbeat 2s ease-in-out infinite; animation-delay: 0.7s"/>
        </svg>
    `;
    travelerContainer.appendChild(traveler);

    // Scroll Handler with smooth movement
    function handleScroll() {
        const scrollPos = window.scrollY;
        const windowHeight = window.innerHeight;
        const documentHeight = document.documentElement.scrollHeight;
        const scrollPercent = scrollPos / (documentHeight - windowHeight);
        const months = document.querySelectorAll('.calendar-month');
        
        months.forEach((month, index) => {
            const rect = month.getBoundingClientRect();
            const monthCenter = rect.top + rect.height / 2;
            
            if (monthCenter > 0 && monthCenter < windowHeight) {
                const monthIndex = parseInt(month.dataset.month);
                
                // Weather effects
                if (monthIndex >= 11 || monthIndex <= 1) {
                    createSnow();
                } else if (monthIndex >= 5 && monthIndex <= 7) {
                    createSunshine();
                } else if (monthIndex >= 2 && monthIndex <= 4) {
                    createRain();
                } else {
                    clearWeather();
                }
                
                // Smooth traveler movement
                const progress = scrollPercent * 100;
                const leftPos = 5 + progress * 0.85;
                const verticalOffset = Math.sin(progress / 10) * 15;
                
                traveler.style.left = `${Math.min(leftPos, 90)}%`;
                traveler.style.bottom = `${5 + verticalOffset}%`;
                
                // Flip direction when moving backwards
                const travelerWoman = traveler.querySelector('.traveler-woman');
                if (index > (parseInt(traveler.dataset.lastMonth) || 0)) {
                    travelerWoman.style.transform = 'scaleX(1)';
                } else if (index < (parseInt(traveler.dataset.lastMonth) || 0)) {
                    travelerWoman.style.transform = 'scaleX(-1)';
                }
                traveler.dataset.lastMonth = index;
            }
        });
    }

    // Generate Calendar and other functions...
    generateCalendar();
    window.addEventListener('scroll', handleScroll);
    handleScroll();
    
    // Smooth scroll animation
    let ticking = false;
    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                handleScroll();
                ticking = false;
            });
            ticking = true;
        }
    });
});

// Social Share Functions
function shareOnFacebook() {
    const url = encodeURIComponent(window.location.href);
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'width=600,height=400');
}

function shareOnTwitter() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent('{{ $holidayCalendar->title }}');
    window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank', 'width=600,height=400');
}

function shareOnWhatsApp() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent('{{ $holidayCalendar->title }} - ');
    window.open(`https://wa.me/?text=${text}${url}`, '_blank');
}

function copyLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-4 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg z-50';
        toast.textContent = '✓ Link copied to clipboard!';
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }).catch(err => {
        console.error('Failed to copy:', err);
        alert('Failed to copy link');
    });
}

document.addEventListener('DOMContentLoaded', () => {
    // Hero Section Animations
    
    gsap.from('#heroTitle', {
        y: 50,
        opacity: 0,
        duration: 1,
        delay: 0.5,
        ease: 'power3.out'
    });
    gsap.from('#heroDescription', {
        y: 50,
        opacity: 0,
        duration: 1,
        delay: 1,
        ease: 'power3.out'
    });
    gsap.from('#downloadButton', {
        y: 50,
        opacity: 0,
        duration: 1,
        delay: 1.5,
        ease: 'power3.out'
    });
});

   
            function toggleFaq(index) {
                const content = document.getElementById(`faq-${index}`);
                const icon = document.getElementById(`faq-icon-${index}`);
                
                if (content.style.maxHeight && content.style.maxHeight !== '0px') {
                    content.style.maxHeight = '0px';
                    icon.style.transform = 'rotate(0deg)';
                } else {
                    content.style.maxHeight = content.scrollHeight + 'px';
                    icon.style.transform = 'rotate(180deg)';
                }
            }
         
    // Add touch support for table rows
    const tableRows = document.querySelectorAll('.table-row-3d');
    
    tableRows.forEach(row => {
        let touchTimer = null;
        let touchMoved = false;
        
        // Touch start
        row.addEventListener('touchstart', function(e) {
            touchMoved = false;
            this.classList.add('touch-active');
            
            // Auto-remove after delay
            touchTimer = setTimeout(() => {
                this.classList.remove('touch-active');
            }, 2000);
        }, { passive: true });
        
        // Detect if user is scrolling
        row.addEventListener('touchmove', function(e) {
            touchMoved = true;
            this.classList.remove('touch-active');
            if (touchTimer) {
                clearTimeout(touchTimer);
                touchTimer = null;
            }
        }, { passive: true });
        
        // Touch end
        row.addEventListener('touchend', function(e) {
            if (touchTimer) {
                clearTimeout(touchTimer);
                touchTimer = null;
            }
            
            // Show feedback briefly if not scrolling
            if (!touchMoved) {
                setTimeout(() => {
                    this.classList.remove('touch-active');
                }, 300);
            } else {
                this.classList.remove('touch-active');
            }
        }, { passive: true });
        
        // Cancel on touch cancel
        row.addEventListener('touchcancel', function(e) {
            this.classList.remove('touch-active');
            if (touchTimer) {
                clearTimeout(touchTimer);
                touchTimer = null;
            }
        }, { passive: true });
    });
</script>
@endpush
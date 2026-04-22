@extends('frontend.layouts.app')
@push('css')
    <style>
       
        #voteBlob1, #voteBlob2 {
            position: absolute;
            pointer-events: none;
            will-change: transform;
            z-index: 1;
            animation: float 20s ease-in-out infinite;
        }

        #voteBlob2 {
            animation-delay: -10s;
        }

       
        .count-down-main {
            display: flex;
            flex-wrap: nowrap;
            gap: 0.5rem;
            justify-content: center;
            align-items: center;
            width: 100%;
        }

        .timer {
            flex-shrink: 0;
        }

        .timer .countdown-box {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            padding: 0.75rem 0.5rem;
            min-width: 55px;
            transition: all 0.3s ease;
        }

        .timer:hover .countdown-box {
            transform: scale(1.1);
            background: rgba(255, 255, 255, 0.3);
        }

        .countdown-element {
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .timer p {
            font-size: 0.65rem;
            margin-top: 0.25rem;
        }

        /* Read More Button */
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

        /* FAQ Styles */
        .faq-item {
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .faq-answer {
            transition: max-height 0.3s ease, opacity 0.3s ease;
            overflow: hidden;
        }

        /* Related Events Card Hover */
        .event-card {
            transition: all 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .event-card:hover {
            transform: translateY(-8px);
        }

        .event-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            padding: 2px;
            background: linear-gradient(45deg, #667eea, #764ba2, #f093fb);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .event-card:hover::before {
            opacity: 1;
        }

      
        @media (max-width: 380px) {
            .countdown-box { padding: 0.5rem 0.25rem !important; min-width: 45px !important; }
            .countdown-element { font-size: 1rem !important; }
            .timer p { font-size: 0.55rem !important; }
            #countdownBanner { padding: 0.75rem !important; margin: 0.25rem; }
            #countdownBanner h3 { font-size: 1rem !important; }
        }

        @media (min-width: 481px) and (max-width: 640px) {
            .countdown-box { padding: 1rem 0.5rem !important; min-width: 60px !important; }
            .countdown-element { font-size: 1.5rem !important; }
        }

        @media (min-width: 641px) and (max-width: 768px) {
            .countdown-box { padding: 1.25rem 0.75rem !important; min-width: 70px !important; }
            .countdown-element { font-size: 1.875rem !important; }
        }

        @media (min-width: 769px) {
            .countdown-box { padding: 1.5rem 1rem !important; min-width: 80px !important; }
            .countdown-element { font-size: 2.5rem !important; }
        }

        @media (min-width: 1024px) {
            .countdown-box { min-width: 100px !important; }
            .countdown-element { font-size: 3rem !important; }
        }

        /* Badge Animation */
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
            50% { box-shadow: 0 0 0 10px rgba(34, 197, 94, 0); }
        }

        .badge-pulse {
            animation: pulse-glow 2s infinite;
        }

        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Card Glassmorphism */
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .dark .glass-card {
            background: rgba(17, 24, 39, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Mobile Optimization */
        @media (max-width: 640px) {
            .px-4 { padding-left: 1rem !important; padding-right: 1rem !important; }
            .py-20 { padding-top: 5rem !important; padding-bottom: 5rem !important; }
        }

       

    </style>
@endpush
@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 px-4 py-20 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
        <!-- Animated Background Blobs -->
        <div id="voteBlob1" class="absolute left-0 top-0 h-96 w-96 rounded-full bg-blue-400/20 blur-3xl"></div>
        <div id="voteBlob2" class="absolute bottom-0 right-0 h-96 w-96 rounded-full bg-purple-400/20 blur-3xl"></div>

        <div class="container relative z-10 mx-auto max-w-6xl">
            <!-- Header Section -->
            <div id="voteHeader" class="mb-12 animate-fadeInUp text-center">
                <div class="mb-4 inline-block rounded-full bg-gradient-to-r from-blue-500 to-purple-600 px-6 py-2 shadow-lg">
                    <i class="fas fa-calendar-alt mr-2 text-white"></i>
                    <span class="text-sm font-semibold text-white">{{ $event->type ?? 'Event' }}</span>
                </div>
                <h1 class="gradient-text mb-4 px-6 py-4 text-4xl font-bold md:text-6xl">
                    {{ $event->title }}
                </h1>
                <p class="mx-auto max-w-3xl text-lg text-gray-600 dark:text-gray-400 md:text-xl">
                    {{ $event->introduction }}
                </p>
            </div>

            <!-- Countdown Banner -->
            <div id="countdownBanner"
                class="mb-8 animate-fadeInUp rounded-3xl border border-white/20 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 p-6 text-white shadow-2xl backdrop-blur-sm md:p-8">
                <div class="flex flex-col items-center justify-center">
                    <div class="mb-6 text-center">
                        <h3 class="mb-2 text-2xl font-bold md:text-3xl lg:text-4xl">
                            <i class="fas fa-hourglass-half mr-2 animate-pulse"></i>ইভেন্ট শেষ হবে : {{Helper::bnDate($event->end_date)}}
                        </h3>
                        <p class="text-sm opacity-90 md:text-base">সময় শেষ সময় {{Helper::bnTime($event->end_time)}}</p>
                    </div>

                    <div class="count-down-main">
                        <!-- Days -->
                        <div class="timer">
                            <div class="countdown-box">
                                <h3 id="days" class="countdown-element text-center text-white">00</h3>
                            </div>
                            <p class="mt-2 text-center text-xs font-semibold uppercase text-white/90">দিন</p>
                        </div>

                        <span class="text-3xl font-bold text-white/80 animate-pulse">:</span>

                        <!-- Hours -->
                        <div class="timer">
                            <div class="countdown-box">
                                <h3 id="hours" class="countdown-element text-center text-white">00</h3>
                            </div>
                            <p class="mt-2 text-center text-xs font-semibold uppercase text-white/90">ঘণ্টা</p>
                        </div>

                        <span class="text-3xl font-bold text-white/80 animate-pulse">:</span>

                        <!-- Minutes -->
                        <div class="timer">
                            <div class="countdown-box">
                                <h3 id="minutes" class="countdown-element text-center text-white">00</h3>
                            </div>
                            <p class="mt-2 text-center text-xs font-semibold uppercase text-white/90">মিনিট</p>
                        </div>

                        <span class="text-3xl font-bold text-white/80 animate-pulse">:</span>

                        <!-- Seconds -->
                        <div class="timer">
                            <div class="countdown-box">
                                <h3 id="seconds" class="countdown-element text-center text-white">00</h3>
                            </div>
                            <p class="mt-2 text-center text-xs font-semibold uppercase text-white/90">সেকেন্ড</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Grid -->
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3 lg:gap-12">
                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="glass-card sticky top-24 animate-fadeInUp rounded-2xl p-6 shadow-xl">
                        <!-- Event Photo -->
                        <div class="mb-6 flex items-center justify-center">
                            <div class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-blue-600 to-purple-600 shadow-lg ring-4 ring-white/50">
                                @if ($event->photo)
                                    <img src="{{ $event->photo }}" alt="{{ $event->title }}" class="h-full w-full object-cover">
                                @else
                                    <i class="fas fa-calendar-alt text-3xl text-white"></i>
                                @endif
                            </div>
                        </div>

                        <h3 class="mb-6 text-center text-xl font-bold text-gray-900 dark:text-white">
                            {{ $event->organizer ?? 'Organizer' }}
                        </h3>

                        <!-- Event Details -->
                        <div class="mb-6 space-y-4">
                            <div class="flex items-start space-x-3 rounded-lg bg-blue-50 p-3 dark:bg-gray-800/50">
                                <i class="fas fa-calendar-alt mt-1 text-blue-600 dark:text-blue-400"></i>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">ইভেন্টের তারিখ</p>
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        {{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3 rounded-lg bg-purple-50 p-3 dark:bg-gray-800/50">
                                <i class="fas fa-clock mt-1 text-purple-600 dark:text-purple-400"></i>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">ইভেন্টের সময়</p>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $event->start_time }}</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3 rounded-lg bg-pink-50 p-3 dark:bg-gray-800/50">
                                <i class="fas fa-map-marker-alt mt-1 text-pink-600 dark:text-pink-400"></i>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">অবস্থান</p>
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                       <a href="{{ @$event->event_url ?? '#' }}">{{ $event->event_address ?? 'Online Event' }}</a>
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3 rounded-lg bg-green-50 p-3 dark:bg-gray-800/50">
                                <i class="fas fa-phone mt-1 text-green-600 dark:text-green-400"></i>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">যোগাযোগ</p>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $event->organizer_phone }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Organizations -->
                        @if($organizations && count($organizations) > 0)
                        <div class="border-t border-gray-200 pt-4 dark:border-gray-700">
                            <p class="mb-3 text-sm font-semibold text-gray-900 dark:text-white">
                                <i class="fas fa-users mr-2 text-blue-600 dark:text-blue-400"></i>পরিচালনা করি  সমূহ:
                            </p>
                            <div class="space-y-2">
                                @foreach ($organizations as $organization)
                                    <a href="{{ url('organization', $organization->slug) }}" target="_blank"
                                        class="flex items-center rounded-lg bg-gray-50 p-2 transition-all hover:bg-gray-100 dark:bg-gray-800/50 dark:hover:bg-gray-700">
                                        <i class="fas fa-check-circle mr-2 text-green-600 dark:text-green-400"></i>
                                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ $organization->organization_name }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Social Share -->
                        <div class="mt-6 border-t border-gray-200 pt-4 dark:border-gray-700">
                            <p class="mb-3 text-sm font-semibold text-gray-900 dark:text-white">
                                <i class="fas fa-share-alt mr-2 text-purple-600 dark:text-purple-400"></i>শেয়ার করুন:
                            </p>
                            <div class="flex flex-wrap gap-2">
                                <button onclick="shareOnFacebook()"
                                    class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-600 text-white transition-all hover:bg-blue-700 hover:scale-110">
                                    <i class="fab fa-facebook-f"></i>
                                </button>
                                <button onclick="shareOnTwitter()"
                                    class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-500 text-white transition-all hover:bg-sky-600 hover:scale-110">
                                    <i class="fab fa-twitter"></i>
                                </button>
                                <button onclick="shareOnLinkedIn()"
                                    class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-700 text-white transition-all hover:bg-blue-800 hover:scale-110">
                                    <i class="fab fa-linkedin-in"></i>
                                </button>
                                <button onclick="shareOnWhatsApp()"
                                    class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-600 text-white transition-all hover:bg-green-700 hover:scale-110">
                                    <i class="fab fa-whatsapp"></i>
                                </button>
                                <button onclick="copyToClipboard()"
                                    class="flex h-10 w-10 items-center justify-center rounded-lg bg-gray-700 text-white transition-all hover:bg-gray-800 hover:scale-110">
                                    <i class="fas fa-clipboard"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <div class="glass-card animate-fadeInUp rounded-2xl p-6 shadow-xl md:p-8">
                        <div class="mb-6 flex flex-col items-start justify-between gap-4 md:flex-row md:items-center">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white md:text-3xl">
                                <i class="fas fa-info-circle mr-2 text-blue-600 dark:text-blue-400"></i>ইভেন্ট সম্পর্কিত তথ্য
                            </h2>
                            
                            <div class="flex items-center gap-3">
                                <span class="badge-pulse rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-700 dark:bg-green-900/30 dark:text-green-400">
                                    <i class="fas fa-check-circle mr-1"></i>ইভেন্ট চলছে
                                </span>
                                
                                @if($event->entry_fee_type && $event->entry_fee)
                                    <span class="rounded-full bg-gradient-to-r from-amber-500 to-orange-600 px-4 py-2 text-sm font-bold text-white shadow-lg">
                                        <i class="fas fa-ticket-alt mr-1"></i>
                                        @if($event->entry_fee_type === 'Free')
                                            ফ্রি
                                        @else
                                            ৳{{ number_format($event->entry_fee, 0) }}
                                        @endif
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if ($event->description)
                            @php
                                $arrayDescription = explode('</p>', @$event->description);
                            @endphp
                            @if (count($arrayDescription) > 3)
                                <div class="prose dark:prose-invert mb-6 max-w-none">
                                    {!! $arrayDescription[0] . '</p>' . $arrayDescription[1] . '</p>' . $arrayDescription[2] . '</p>' . $arrayDescription[3] !!}
                                </div>

                                <button id="readMoreBtn" onclick="toggleReadMoreDescription()"
                                    class="mb-6 inline-flex items-center gap-2 rounded-xl border-2 border-blue-600 bg-white px-6 py-3 font-semibold text-blue-600 transition-all duration-300 hover:bg-blue-600 hover:text-white dark:bg-gray-800 dark:hover:bg-blue-600">
                                    <i class="fas fa-chevron-down"></i>
                                    <span>আরও পড়ুন</span>
                                </button>

                                <div class="prose dark:prose-invert mb-6 hidden max-w-none">
                                    {!! implode('</p>', array_slice($arrayDescription, 4)) !!}
                                </div>
                            @else
                                <div class="prose dark:prose-invert mb-6 max-w-none ck-content">
                                    {!! $event->description !!}
                                </div>
                            @endif
                        @endif
                        @include('partial.frontend_vue_load')
                                   
                        <!-- FAQ Section -->
                        @if ($event->faqs)
                            <div class="mt-8 border-t border-gray-200 pt-6 dark:border-gray-700">
                                <h3 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">
                                    <i class="fas fa-question-circle mr-2 text-purple-600 dark:text-purple-400"></i>সাধারণ প্রশ্নাবলী
                                </h3>
                                <div class="space-y-3">
                                    @foreach (json_decode($event->faqs, true) as $index => $faq)
                                        <div class="faq-item overflow-hidden rounded-xl border border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-800">
                                            <button onclick="toggleFaq({{ $index }})"
                                                class="flex w-full items-center justify-between p-4 text-left transition-all hover:bg-gray-100 dark:hover:bg-gray-700">
                                                <h4 class="pr-4 font-semibold text-gray-900 dark:text-white">{{ $faq['question'] }}</h4>
                                                <i id="faq-icon-{{ $index }}" class="fas fa-chevron-down text-gray-600 transition-transform duration-300 dark:text-gray-400"></i>
                                            </button>
                                            <div id="faq-answer-{{ $index }}" class="faq-answer hidden px-4 pb-4">
                                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                                    <span id="faq-preview-{{ $index }}">{{ Str::limit($faq['answer'], 100) }}</span>
                                                    <span id="faq-full-{{ $index }}" class="hidden">{{ $faq['answer'] }}</span>
                                                    @if (strlen($faq['answer']) > 100)
                                                        <button onclick="toggleReadMore({{ $index }})" class="ml-1 text-blue-600 hover:underline dark:text-blue-400">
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
                    </div>
                </div>
            </div>

            <!-- Related Events -->
            <div class="mt-12 animate-fadeInUp border-t border-gray-200 pt-8 dark:border-gray-700">
                <h3 class="mb-8 text-center text-2xl font-bold text-gray-900 dark:text-white md:text-3xl">
                    <i class="fas fa-calendar-alt mr-2 text-purple-600 dark:text-purple-400"></i>
                    অন্যান্য ইভেন্ট সমূহ
                </h3>
                
                @if($relatedEvents && count($relatedEvents) > 0)
                    <div class="mx-auto grid max-w-6xl grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($relatedEvents as $key => $relatedEvent)
                            <a href="{{ url('event', $relatedEvent->slug) }}"
                                class="event-card group relative block overflow-hidden rounded-2xl bg-gradient-to-br from-green-500 via-teal-500 to-cyan-500 p-6 text-white shadow-xl dark:from-green-600 dark:via-teal-600 dark:to-cyan-600">
                                
                                <div class="shine-effect"></div>
                                
                                <div class="relative z-10">
                                    <div class="mb-4 flex items-center justify-between">
                                        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-white/20 backdrop-blur-sm transition-all duration-300 group-hover:scale-110 group-hover:rotate-6">
                                            <i class="fas fa-calendar-check text-2xl"></i>
                                        </div>
                                        <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold backdrop-blur-sm">
                                            <i class="fas fa-eye mr-1"></i>{{ $relatedEvent->views ?? 0 }}
                                        </span>
                                    </div>
                                    
                                    <h4 class="mb-3 line-clamp-2 text-lg font-bold transition-transform duration-300 group-hover:translate-x-1 md:text-xl">
                                        {{ $relatedEvent->title }}
                                    </h4>
                                    
                                    <div class="space-y-2 text-sm opacity-90">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-clock"></i>
                                            <span>{{ \Carbon\Carbon::parse($relatedEvent->start_date)->format('M d, Y') }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-users"></i>
                                            <span>{{ $relatedEvent->votes ?? 0 }} জন</span>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4 flex items-center justify-between">
                                        <span class="text-xs font-semibold">বিস্তারিত দেখুন</span>
                                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-white/20 transition-all duration-300 group-hover:translate-x-2 group-hover:bg-white group-hover:text-teal-600">
                                            <i class="fas fa-arrow-right text-sm"></i>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="absolute bottom-0 left-0 h-1 w-0 bg-white transition-all duration-500 group-hover:w-full"></div>
                                
                                @if(\Carbon\Carbon::parse($relatedEvent->created_at)->diffInDays() < 7)
                                    <div class="absolute right-0 top-0">
                                        <div class="relative h-16 w-16">
                                            <div class="absolute right-0 top-0 h-0 w-0 border-l-[60px] border-t-[60px] border-l-transparent border-t-yellow-400"></div>
                                            <i class="fas fa-star absolute right-2 top-2 text-xs text-white animate-pulse"></i>
                                        </div>
                                    </div>
                                @endif
                            </a>
                        @endforeach
                    </div>

                    <p class="mt-8 text-center text-sm text-gray-500 dark:text-gray-400">
                        <i class="fas fa-shield-alt mr-1 text-green-600 dark:text-green-400"></i>
                        আরও ইভেন্ট শীঘ্রই আসছে...
                    </p>
                @else
                    <div class="mx-auto max-w-md rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 p-12 text-center dark:border-gray-700 dark:bg-gray-800">
                        <i class="fas fa-calendar-times mb-4 text-5xl text-gray-400 dark:text-gray-600"></i>
                        <h4 class="mb-2 text-lg font-semibold text-gray-700 dark:text-gray-300">কোন ইভেন্ট পাওয়া যায়নি</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400">বর্তমানে কোন সম্পর্কিত ইভেন্ট উপলব্ধ নেই</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        // Countdown Timer
        document.addEventListener('DOMContentLoaded', () => {
            @if (isset($event->end_date))
                function updateCountdown() {
                    const endDate = new Date('{{ $event->end_date }} {{ $event->end_time }}').getTime();
                    const now = new Date().getTime();
                    const distance = endDate - now;

                    if (distance < 0) {
                        document.getElementById('countdownBanner').innerHTML = `
                            <div class="text-center py-8">
                                <i class="fas fa-times-circle text-5xl mb-4 text-red-400"></i>
                                <h3 class="text-2xl md:text-3xl font-bold mb-2">ইভেন্ট শেষ হয়েছে</h3>
                                <p class="text-sm md:text-lg">আপনার আগ্রহের জন্য ধন্যবাদ!</p>
                            </div>
                        `;
                        return;
                    }

                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    document.getElementById('days').textContent = String(days).padStart(2, '0');
                    document.getElementById('hours').textContent = String(hours).padStart(2, '0');
                    document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
                    document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
                }
                updateCountdown();
                setInterval(updateCountdown, 1000);
            @endif
        });

        // FAQ Toggle
        function toggleFaq(index) {
            const answer = document.getElementById(`faq-answer-${index}`);
            const icon = document.getElementById(`faq-icon-${index}`);

            if (answer.classList.contains('hidden')) {
                answer.classList.remove('hidden');
                answer.style.maxHeight = '500px';
                icon.style.transform = 'rotate(180deg)';
            } else {
                answer.style.maxHeight = '0';
                answer.classList.add('hidden');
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
                btn.textContent = 'কম পড়ুন';
            } else {
                preview.classList.remove('hidden');
                full.classList.add('hidden');
                btn.textContent = 'আরও পড়ুন';
            }
        }

        // Read More Description
        function toggleReadMoreDescription() {
            const btn = document.getElementById('readMoreBtn');
            const hiddenContent = document.querySelector('.prose.dark\\:prose-invert.max-w-none.mb-6.hidden');

            if (hiddenContent.classList.contains('hidden')) {
                hiddenContent.classList.remove('hidden');
                hiddenContent.style.maxHeight = '5000px';
                btn.innerHTML = '<i class="fas fa-chevron-up"></i><span>কম পড়ুন</span>';
            } else {
                hiddenContent.style.maxHeight = '0';
                setTimeout(() => hiddenContent.classList.add('hidden'), 300);
                btn.innerHTML = '<i class="fas fa-chevron-down"></i><span>আরও পড়ুন</span>';
            }
        }

        // Social Share Functions
        function shareOnFacebook() {
            const url = window.location.href;
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'width=600,height=400');
        }

        function shareOnTwitter() {
            const url = window.location.href;
            const text = encodeURIComponent('{{ $event->title }}');
            window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank', 'width=600,height=400');
        }

        function shareOnLinkedIn() {
            const url = window.location.href;
            window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${url}`, '_blank', 'width=600,height=400');
        }

        function shareOnWhatsApp() {
            const url = window.location.href;
            const text = encodeURIComponent('{{ $event->title }}');
            window.open(`https://wa.me/?text=${text} ${url}`, '_blank');
        }

        function copyToClipboard() {
            navigator.clipboard.writeText(window.location.href).then(() => {
                const notification = document.createElement('div');
                notification.className = 'notification fixed top-4 right-4 bg-green-600 text-white px-6 py-3 rounded-xl shadow-2xl z-[9999] flex items-center gap-2';
                notification.innerHTML = '<i class="fas fa-check-circle"></i><span>লিংক কপি হয়েছে!</span>';
                document.body.appendChild(notification);
                setTimeout(() => notification.remove(), 3000);
            });
        }
    </script>
@endpush

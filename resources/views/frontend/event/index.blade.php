@extends('frontend.layouts.app')

@push('css')
<style>
   .event-card {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .event-card:hover {
        transform: translateY(-8px);
    }
    
    /* Gradient animations */
    @keyframes gradient-shift {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
    
    .animate-gradient {
        background-size: 200% 200%;
        animation: gradient-shift 8s ease infinite;
    }
    
    /* Badge styles */
    .event-badge {
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }
    
    /* Image overlay effect */
    .image-overlay {
        transition: all 0.4s ease;
    }
    
    .event-card:hover .image-overlay {
        background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    }

    /* Social Share Buttons */
    .social-share-btn {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .social-share-btn::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(45deg, transparent, rgba(255,255,255,0.2), transparent);
        transform: translateX(-100%);
        transition: transform 0.6s;
    }

    .social-share-btn:hover::before {
        transform: translateX(100%);
    }

    .social-share-btn:hover {
        transform: translateY(-4px) scale(1.05);
        box-shadow: 0 20px 40px -10px currentColor;
    }

    /* FAQ Enhanced Styles */
    .faq-item {
        position: relative;
        overflow: hidden;
    }

    .faq-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: linear-gradient(to bottom, transparent, #8b5cf6, transparent);
        opacity: 0;
        transition: opacity 0.3s;
    }

    .faq-item.active::before {
        opacity: 1;
    }

    .faq-item.active {
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.05), rgba(236, 72, 153, 0.05));
    }

    /* Smooth scroll */
    html {
        scroll-behavior: smooth;
    }

    /* Glass effect */
    .glass-effect {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
    }

    .dark .glass-effect {
        background: rgba(30, 41, 59, 0.95);
    }

    /* Copy notification */
    @keyframes slideInOut {
        0%, 100% { transform: translateY(100px); opacity: 0; }
        10%, 90% { transform: translateY(0); opacity: 1; }
    }

    .copy-notification {
        animation: slideInOut 2s ease-in-out;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-gray-950 dark:via-slate-900 dark:to-indigo-950">
    
    <!-- Hero Section -->
    <section class="relative py-24 overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/10 via-blue-500/10 to-indigo-600/10 dark:from-cyan-500/20 dark:via-blue-500/20 dark:to-indigo-600/20 animate-gradient"></div>
            <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-pink-500/20 to-purple-600/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-gradient-to-tr from-blue-500/20 to-cyan-500/20 rounded-full blur-3xl"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center max-w-4xl mx-auto">
                <span class="inline-flex items-center px-6 py-3 mb-6 text-sm font-bold bg-gradient-to-r from-blue-500 via-cyan-500 to-indigo-500 text-white rounded-full shadow-2xl shadow-blue-500/50">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    আসন্ন ইভেন্ট
                </span>
                
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-black mb-6 leading-tight">
                    <span class="bg-gradient-to-r from-cyan-600 via-blue-600 to-indigo-700 dark:from-cyan-400 dark:via-blue-400 dark:to-indigo-400 text-transparent bg-clip-text animate-gradient">
                        আমাদের ইভেন্টসমূহ
                    </span>
                </h1>

                <p class="text-xl md:text-2xl text-slate-600 dark:text-slate-300 leading-relaxed">
                   {{$event->introduction}}
                </p>
            </div>
        </div>
    </section>

    <!-- Events Grid Section -->
    <section class="py-20 relative">
        <div class="container mx-auto px-4">
           @include('partial.frontend_vue_load')
        </div>
    </section>

    <!-- Social Share Section -->
    <section class="py-20 relative overflow-hidden">
        <!-- Background Decoration -->
        <div class="absolute inset-0">
            <div class="absolute top-1/2 left-1/4 w-96 h-96 bg-gradient-to-br from-blue-500/10 to-cyan-500/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-1/2 right-1/4 w-96 h-96 bg-gradient-to-tr from-indigo-500/10 to-purple-500/10 rounded-full blur-3xl"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-5xl mx-auto">
                <!-- Section Header -->
                <div class="text-center mb-16">
                    <span class="inline-flex items-center px-6 py-3 mb-6 text-sm font-bold bg-gradient-to-r from-blue-500 via-indigo-500 to-purple-500 text-white rounded-full shadow-2xl shadow-blue-500/50 backdrop-blur-xl border border-white/20">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                        </svg>
                        সোশ্যাল শেয়ার
                    </span>
                    <h2 class="text-4xl md:text-5xl font-black mb-6">
                        <span class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 dark:from-blue-400 dark:via-indigo-400 dark:to-purple-400 text-transparent bg-clip-text">
                            ইভেন্ট শেয়ার করুন
                        </span>
                    </h2>
                    <p class="text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                        আপনার বন্ধু ও পরিবারের সাথে এই ইভেন্ট শেয়ার করুন
                    </p>
                </div>

                <!-- Social Share Buttons Grid -->
                <div class="glass-effect rounded-3xl p-8 md:p-12 shadow-2xl border border-slate-200 dark:border-slate-700">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <!-- Facebook -->
                        <button onclick="shareOnSocial('facebook')" 
                            class="social-share-btn group bg-gradient-to-br from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-2xl p-6 shadow-lg shadow-blue-500/50 relative overflow-hidden">
                            <div class="relative z-10">
                                <svg class="w-10 h-10 mx-auto mb-3 group-hover:scale-110 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                                <span class="font-bold text-sm">Facebook</span>
                            </div>
                        </button>

                        <!-- Twitter -->
                        <button onclick="shareOnSocial('twitter')" 
                            class="social-share-btn group bg-gradient-to-br from-sky-500 to-sky-600 hover:from-sky-600 hover:to-sky-700 text-white rounded-2xl p-6 shadow-lg shadow-sky-500/50 relative overflow-hidden">
                            <div class="relative z-10">
                                <svg class="w-10 h-10 mx-auto mb-3 group-hover:scale-110 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                </svg>
                                <span class="font-bold text-sm">Twitter</span>
                            </div>
                        </button>

                        <!-- WhatsApp -->
                        <button onclick="shareOnSocial('whatsapp')" 
                            class="social-share-btn group bg-gradient-to-br from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white rounded-2xl p-6 shadow-lg shadow-green-500/50 relative overflow-hidden">
                            <div class="relative z-10">
                                <svg class="w-10 h-10 mx-auto mb-3 group-hover:scale-110 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                </svg>
                                <span class="font-bold text-sm">WhatsApp</span>
                            </div>
                        </button>

                        <!-- LinkedIn -->
                        <button onclick="shareOnSocial('linkedin')" 
                            class="social-share-btn group bg-gradient-to-br from-blue-700 to-blue-800 hover:from-blue-800 hover:to-blue-900 text-white rounded-2xl p-6 shadow-lg shadow-blue-700/50 relative overflow-hidden">
                            <div class="relative z-10">
                                <svg class="w-10 h-10 mx-auto mb-3 group-hover:scale-110 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                                <span class="font-bold text-sm">LinkedIn</span>
                            </div>
                        </button>

                        <!-- Telegram -->
                        <button onclick="shareOnSocial('telegram')" 
                            class="social-share-btn group bg-gradient-to-br from-cyan-500 to-cyan-600 hover:from-cyan-600 hover:to-cyan-700 text-white rounded-2xl p-6 shadow-lg shadow-cyan-500/50 relative overflow-hidden">
                            <div class="relative z-10">
                                <svg class="w-10 h-10 mx-auto mb-3 group-hover:scale-110 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
                                </svg>
                                <span class="font-bold text-sm">Telegram</span>
                            </div>
                        </button>

                        <!-- Email -->
                        <button onclick="shareOnSocial('email')" 
                            class="social-share-btn group bg-gradient-to-br from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white rounded-2xl p-6 shadow-lg shadow-red-500/50 relative overflow-hidden">
                            <div class="relative z-10">
                                <svg class="w-10 h-10 mx-auto mb-3 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span class="font-bold text-sm">Email</span>
                            </div>
                        </button>

                        <!-- Pinterest -->
                        <button onclick="shareOnSocial('pinterest')" 
                            class="social-share-btn group bg-gradient-to-br from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white rounded-2xl p-6 shadow-lg shadow-red-600/50 relative overflow-hidden">
                            <div class="relative z-10">
                                <svg class="w-10 h-10 mx-auto mb-3 group-hover:scale-110 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.401.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.354-.629-2.758-1.379l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.607 0 11.985-5.365 11.985-11.987C23.97 5.39 18.592.026 11.985.026L12.017 0z"/>
                                </svg>
                                <span class="font-bold text-sm">Pinterest</span>
                            </div>
                        </button>

                        <!-- Copy Link -->
                        <button onclick="copyEventLink()" 
                            class="social-share-btn group bg-gradient-to-br from-slate-600 to-slate-700 hover:from-slate-700 hover:to-slate-800 text-white rounded-2xl p-6 shadow-lg shadow-slate-600/50 relative overflow-hidden">
                            <div class="relative z-10">
                                <svg class="w-10 h-10 mx-auto mb-3 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                <span class="font-bold text-sm">কপি করুন</span>
                            </div>
                        </button>
                    </div>

                    <!-- Share Stats -->
                    <div class="mt-8 pt-8 border-t border-slate-200 dark:border-slate-700">
                        <div class="flex items-center justify-center space-x-8 text-slate-600 dark:text-slate-400">
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M15 8a3 3 0 10-2.977-2.63l-4.94 2.47a3 3 0 100 4.319l4.94 2.47a3 3 0 10.895-1.789l-4.94-2.47a3.027 3.027 0 000-.74l4.94-2.47C13.456 7.68 14.19 8 15 8z"/>
                                </svg>
                                <span class="text-sm font-semibold">শেয়ার করুন এবং ছড়িয়ে দিন</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    @if(@$event->faqs && is_array(json_decode(@$event->faqs, true)))
    <section class="py-24 relative">
        <!-- Background Decoration -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-1/4 right-0 w-72 h-72 bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-1/4 left-0 w-72 h-72 bg-gradient-to-tr from-indigo-500/10 to-cyan-500/10 rounded-full blur-3xl"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto">
                <!-- Modern Section Header -->
                <div class="text-center mb-20">
                    <span class="inline-flex items-center px-6 py-3 mb-6 text-sm font-bold bg-gradient-to-r from-purple-500 via-pink-500 to-rose-500 text-white rounded-full shadow-2xl shadow-purple-500/50 backdrop-blur-xl border border-white/20 animate-pulse">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        প্রশ্ন ও উত্তর
                    </span>
                    <h2 class="text-5xl md:text-6xl font-black mb-6">
                        <span class="bg-gradient-to-r from-purple-600 via-pink-600 to-rose-600 dark:from-purple-400 dark:via-pink-400 dark:to-rose-400 text-transparent bg-clip-text">
                            সাধারণ জিজ্ঞাসা
                        </span>
                    </h2>
                    <p class="text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                        ইভেন্ট সম্পর্কে আপনার সকল প্রশ্নের উত্তর এখানে পাবেন
                    </p>
                </div>

                <!-- Enhanced FAQ Accordion -->
                <div class="space-y-6 faq-container">
                    @foreach (json_decode($event->faqs, true) as $index => $faq)
                    <div class="faq-item group glass-effect rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden">
                        <button type="button" 
                            class="faq-question w-full text-left p-8 flex items-center justify-between hover:bg-gradient-to-r hover:from-purple-50/50 hover:to-pink-50/50 dark:hover:from-purple-900/10 dark:hover:to-pink-900/10 transition-all duration-300"
                            onclick="toggleFaq({{ $index }})">
                            <div class="flex items-start space-x-5 flex-1">
                                <div class="flex-shrink-0 mt-1">
                                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 via-pink-500 to-rose-500 dark:from-purple-600 dark:via-pink-600 dark:to-rose-600 rounded-2xl flex items-center justify-center shadow-lg shadow-purple-500/50 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                        <span class="text-white font-bold text-xl">{{ $index + 1 }}</span>
                                    </div>
                                </div>
                                <h3 class="text-xl lg:text-2xl font-bold text-slate-800 dark:text-white pr-8 leading-tight group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors duration-300">
                                    {{ $faq['question'] ?? '' }}
                                </h3>
                            </div>
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-gradient-to-br from-purple-100 to-pink-100 dark:from-purple-900/40 dark:to-pink-900/40 rounded-xl flex items-center justify-center group-hover:scale-110 group-hover:bg-gradient-to-br group-hover:from-purple-200 group-hover:to-pink-200 dark:group-hover:from-purple-800/60 dark:group-hover:to-pink-800/60 transition-all duration-300">
                                    <svg class="faq-icon w-6 h-6 text-purple-600 dark:text-purple-400 transform transition-transform duration-300" 
                                        fill="none" 
                                        stroke="currentColor" 
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                        </button>
                        <div class="faq-answer max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                            <div class="p-8 pt-0 pl-24 lg:pl-28">
                                <div class="relative">
                                    <div class="absolute -left-16 top-0 w-1 h-full bg-gradient-to-b from-purple-500 to-pink-500 rounded-full"></div>
                                    <div class="text-slate-600 dark:text-slate-300 leading-relaxed text-lg prose dark:prose-invert max-w-none prose-headings:text-slate-800 dark:prose-headings:text-white prose-a:text-purple-600 dark:prose-a:text-purple-400 prose-strong:text-slate-900 dark:prose-strong:text-white prose-p:mb-4">
                                        {{ $faq['answer'] ?? '' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Enhanced Contact CTA -->
                <div class="mt-20">
                    <div class="relative rounded-3xl shadow-2xl overflow-hidden group">
                        <!-- Animated Background -->
                        <div class="absolute inset-0 bg-gradient-to-br from-purple-600 via-pink-600 to-rose-600 dark:from-purple-700 dark:via-pink-700 dark:to-rose-700 animate-gradient"></div>
                        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZGVmcz48cGF0dGVybiBpZD0iZ3JpZCIgd2lkdGg9IjQwIiBoZWlnaHQ9IjQwIiBwYXR0ZXJuVW5pdHM9InVzZXJTcGFjZU9uVXNlIj48cGF0aCBkPSJNIDQwIDAgTCAwIDAgMCA0MCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSJ3aGl0ZSIgc3Ryb2tlLW9wYWNpdHk9IjAuMSIgc3Ryb2tlLXdpZHRoPSIxIi8+PC9wYXR0ZXJuPjwvZGVmcz48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJ1cmwoI2dyaWQpIi8+PC9zdmc+')] opacity-20"></div>
                        
                        <!-- Floating Icons -->
                        <div class="absolute inset-0 overflow-hidden">
                            <div class="absolute top-8 left-8 w-16 h-16 bg-white/10 rounded-full animate-bounce"></div>
                            <div class="absolute bottom-8 right-8 w-12 h-12 bg-white/10 rounded-full animate-pulse"></div>
                            <div class="absolute top-1/2 right-1/4 w-8 h-8 bg-white/10 rounded-full animate-ping"></div>
                        </div>
                        
                        <div class="relative z-10 p-12 lg:p-16 text-center">
                            <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 backdrop-blur-xl rounded-2xl mb-6 shadow-2xl group-hover:scale-110 group-hover:rotate-12 transition-all duration-500">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                            </div>
                            <h3 class="text-3xl lg:text-4xl font-black text-white mb-4">
                                আপনার প্রশ্নের উত্তর পাননি?
                            </h3>
                            <p class="text-white/90 mb-8 text-xl max-w-2xl mx-auto">
                                আমাদের সাথে যোগাযোগ করুন, আমরা ২৪/৭ সাহায্য করতে প্রস্তুত
                            </p>
                            <a href="{{ url('page/contact-us') }}" 
                                class="inline-flex items-center px-10 py-5 bg-white hover:bg-slate-50 text-purple-600 font-bold rounded-2xl shadow-2xl hover:shadow-white/30 transform hover:-translate-y-2 hover:scale-105 transition-all duration-300 group/btn">
                                <svg class="w-6 h-6 mr-3 group-hover/btn:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-lg">যোগাযোগ করুন</span>
                                <svg class="w-5 h-5 ml-3 group-hover/btn:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif
</div>

<!-- Copy Notification Toast -->
<div id="copyNotification" class="fixed bottom-8 right-8 z-50 opacity-0 pointer-events-none transition-all duration-300">
    <div class="bg-gradient-to-r from-green-600 to-green-700 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center space-x-3">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        <span class="font-bold">লিংক কপি হয়েছে!</span>
    </div>
</div>
@endsection

@push('js')
<script>
// FAQ Toggle Function
function toggleFaq(index) {
    const faqItems = document.querySelectorAll('.faq-item');
    const currentItem = faqItems[index];
    const isActive = currentItem.classList.contains('active');
    
    // Close all other FAQs
    faqItems.forEach((item, i) => {
        if (i !== index) {
            item.classList.remove('active');
        }
    });
   
    // Toggle current FAQ
    if (!isActive) {
        currentItem.classList.add('active');
        setTimeout(() => {
            
        }, 100);
    } else {
        currentItem.classList.remove('active');
    }
}

// Social Share Functions
function shareOnSocial(platform) {
    const url = encodeURIComponent(window.location.href);
    const title = encodeURIComponent(document.title);
    const description = encodeURIComponent('{{ $event->introduction ?? "Check out this event!" }}');
    
    let shareUrl = '';
    
    switch(platform) {
        case 'facebook':
            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
            break;
        case 'twitter':
            shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
            break;
        case 'whatsapp':
            shareUrl = `https://wa.me/?text=${title}%20${url}`;
            break;
        case 'linkedin':
            shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}`;
            break;
        case 'telegram':
            shareUrl = `https://t.me/share/url?url=${url}&text=${title}`;
            break;
        case 'email':
            shareUrl = `mailto:?subject=${title}&body=${description}%0A%0A${url}`;
            break;
        case 'pinterest':
            shareUrl = `https://pinterest.com/pin/create/button/?url=${url}&description=${title}`;
            break;
    }
    
    if (shareUrl) {
        window.open(shareUrl, '_blank', 'width=600,height=400,scrollbars=yes,resizable=yes');
    }
}

// Copy Link Function
function copyEventLink() {
    const url = window.location.href;
    
    navigator.clipboard.writeText(url).then(() => {
        showNotification();
    }).catch(err => {
        console.error('Failed to copy:', err);
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = url;
        document.body.appendChild(textArea);
        textArea.select();
        try {
            document.execCommand('copy');
            showNotification();
        } catch (err) {
            console.error('Fallback: Failed to copy', err);
        }
        document.body.removeChild(textArea);
    });
}

// Show Copy Notification
function showNotification() {
    const notification = document.getElementById('copyNotification');
    notification.classList.remove('opacity-0', 'pointer-events-none');
    notification.classList.add('opacity-100');
    
    setTimeout(() => {
        notification.classList.remove('opacity-100');
        notification.classList.add('opacity-0', 'pointer-events-none');
    }, 3000);
}

// Initialize - Open first FAQ by default
document.addEventListener('DOMContentLoaded', function() {
    const firstFaq = document.querySelector('.faq-item');
    if (firstFaq) {
        setTimeout(() => toggleFaq(0), 500);
    }
    
    // Add smooth reveal animation to social buttons
    const socialButtons = document.querySelectorAll('.social-share-btn');
    socialButtons.forEach((btn, index) => {
        btn.style.opacity = '0';
        btn.style.transform = 'translateY(20px)';
        setTimeout(() => {
            btn.style.transition = 'all 0.5s ease';
            btn.style.opacity = '1';
            btn.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>
@endpush
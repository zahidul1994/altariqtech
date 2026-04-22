@extends('frontend.layouts.app')
@push('css')
<style>
    .faq-item.active .faq-answer {
        max-height: 1000px;
        padding-top: 1rem;
    }
    .faq-item .faq-icon {
        transform: rotate(0deg);
    }
    .faq-item.active .faq-icon {
        transform: rotate(180deg);
    }
    
    /* Modern gradient animations */
    @keyframes gradient-shift {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    @keyframes pulse-glow {
        0%, 100% { opacity: 0.3; }
        50% { opacity: 0.6; }
    }
    
    .animate-gradient {
        background-size: 200% 200%;
        animation: gradient-shift 10s ease infinite;
    }
    
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    
    .animate-pulse-glow {
        animation: pulse-glow 3s ease-in-out infinite;
    }
</style>
@endpush

@section('content')
<div class="font-bengali min-h-screen bg-gradient-to-br from-white via-purple-50/30 to-pink-50/30 dark:from-slate-950 dark:via-purple-950/20 dark:to-slate-900">
    <!-- Hero Section -->
    <section class="hero-section relative py-8 sm:py-12 md:py-16 overflow-hidden">
        <!-- Animated Gradient Background -->
        <div class="absolute inset-0 bg-gradient-to-r from-violet-100/30 via-fuchsia-100/30 to-pink-100/30 dark:from-violet-500/10 dark:via-fuchsia-500/10 dark:to-pink-500/10"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-purple-200/20 via-transparent to-transparent"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,_var(--tw-gradient-stops))] from-fuchsia-200/20 via-transparent to-transparent"></div>
        
        <!-- Hero Content -->
        <div class="hero-content max-w-6xl mx-auto text-center relative z-10 px-4">
            <!-- Animated Badge -->
            <div class="inline-flex items-center gap-2 sm:gap-3 px-4 sm:px-6 py-2 sm:py-3 mb-4 sm:mb-6 bg-white/80 dark:bg-purple-900/20 backdrop-blur-sm rounded-full border border-purple-200/50 dark:border-purple-700/30 shadow-lg animate-float">
                <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-violet-500 via-fuchsia-500 to-pink-500 rounded-full flex items-center justify-center animate-pulse shadow-lg">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs sm:text-sm font-bold bg-gradient-to-r from-violet-600 to-fuchsia-600 dark:from-violet-400 dark:to-fuchsia-400 bg-clip-text text-transparent">
                    নামাজের সময়সূচী
                </span>
            </div>

            <!-- Modern Heading -->
            <h3 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black mb-4 sm:mb-6 leading-tight">
                <span class="bg-gradient-to-r from-violet-600 via-fuchsia-600 to-pink-600 dark:from-violet-400 dark:via-fuchsia-400 dark:to-pink-400 text-transparent bg-clip-text drop-shadow-sm">
                    {{ @$salat->page_name }}
                </span>
            </h3>

            <!-- Description Card -->
            <div class="max-w-4xl mx-auto mb-6 sm:mb-8">
                <div class="relative group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-violet-400/30 via-fuchsia-400/30 to-pink-400/30 rounded-2xl sm:rounded-3xl blur-xl opacity-40 group-hover:opacity-60 transition duration-500"></div>
                    <div class="relative bg-white/90 dark:bg-slate-900/60 backdrop-blur-2xl rounded-2xl sm:rounded-3xl p-4 sm:p-6 md:p-8 shadow-xl border border-purple-100/50 dark:border-slate-700/30">
                        <p class="text-sm sm:text-base md:text-lg text-slate-700 dark:text-slate-200 leading-relaxed font-medium">
                            {{ @$salat->introduction }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Decorative Divider -->
            <div class="flex items-center justify-center gap-3 sm:gap-4 mb-4 sm:mb-6">
                <div class="h-px w-16 sm:w-24 bg-gradient-to-r from-transparent via-purple-400 to-transparent"></div>
                <div class="w-2 h-2 sm:w-3 sm:h-3 rounded-full bg-gradient-to-br from-violet-500 to-fuchsia-500 animate-pulse shadow-lg shadow-purple-500/50"></div>
                <div class="h-px w-16 sm:w-24 bg-gradient-to-r from-transparent via-fuchsia-400 to-transparent"></div>
            </div>
        </div>
    
            @include('partial.frontend_vue_load')

            <div class="max-w-6xl mx-auto px-4 relative z-10">
                <div class="relative group">
                    <!-- Gradient Background -->
                    <div class="absolute -inset-1 bg-gradient-to-r from-violet-400/20 via-fuchsia-400/20 to-pink-400/20 rounded-2xl sm:rounded-3xl blur-xl opacity-50 group-hover:opacity-75 transition duration-500"></div>
                    
                    <!-- Content Container -->
                    <div class="relative bg-white/95 dark:bg-slate-900/70 backdrop-blur-2xl rounded-2xl sm:rounded-3xl p-4 sm:p-6 md:p-8 lg:p-10 shadow-2xl border border-purple-100/50 dark:border-slate-700/30">
                        <!-- Decorative Top Border -->
                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-24 sm:w-32 md:w-40 h-1 bg-gradient-to-r from-violet-500 via-fuchsia-500 to-pink-500 rounded-b-full"></div>
                        
                        <!-- Content -->
                        <div class="prose prose-sm sm:prose-base lg:prose-lg xl:prose-xl max-w-none
                            prose-headings:text-slate-800 dark:prose-headings:text-slate-100 prose-headings:font-bold prose-headings:mb-4
                            prose-p:text-slate-700 dark:prose-p:text-slate-300 prose-p:leading-relaxed prose-p:mb-4
                            prose-a:text-purple-600 dark:prose-a:text-purple-400 prose-a:font-semibold prose-a:no-underline hover:prose-a:underline
                            prose-strong:text-slate-900 dark:prose-strong:text-slate-100 prose-strong:font-bold
                            prose-ul:list-disc prose-ul:pl-5 prose-ol:list-decimal prose-ol:pl-5
                            prose-li:text-slate-700 dark:prose-li:text-slate-300 prose-li:mb-2
                            prose-blockquote:border-l-4 prose-blockquote:border-purple-500 prose-blockquote:pl-4 prose-blockquote:italic
                            prose-code:text-purple-600 dark:prose-code:text-purple-400 prose-code:bg-purple-50 dark:prose-code:bg-purple-900/20 prose-code:px-1 prose-code:py-0.5 prose-code:rounded
                            prose-pre:bg-slate-800 prose-pre:text-slate-100
                            prose-img:rounded-xl prose-img:shadow-lg">
                            {!! $salat->description !!}
                                <div class="text-center mb-8 sm:mb-10 md:mb-12 px-4">
        <div class="inline-flex items-center gap-2 sm:gap-3 px-4 sm:px-6 py-2.5 sm:py-3 md:py-4 bg-gradient-to-r from-violet-500/10 via-fuchsia-500/10 to-pink-500/10 hover:from-violet-500/20 hover:via-fuchsia-500/20 hover:to-pink-500/20 rounded-full sm:rounded-2xl border border-purple-200/50 dark:border-purple-700/50 shadow-lg hover:shadow-2xl transition-all duration-300 group/link">
            <div class="relative">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-violet-600 dark:text-violet-400 group-hover/link:rotate-12 group-hover/link:scale-110 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                <div class="absolute inset-0 bg-violet-400/30 rounded-full blur-md group-hover/link:blur-lg transition-all duration-300 animate-pulse"></div>
            </div>
            <a href="{{url('tools')}}" class="text-sm sm:text-base md:text-lg font-black text-transparent bg-gradient-to-r from-violet-600 via-fuchsia-600 to-pink-600 dark:from-violet-400 dark:via-fuchsia-400 dark:to-pink-400 bg-clip-text group-hover/link:drop-shadow-lg transition-all duration-300">
                সব টুলস দেখুন
            </a>
            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-fuchsia-600 dark:text-fuchsia-400 group-hover/link:translate-x-1 group-hover/link:scale-110 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
        </div>
    </div>
                        </div>
                        
                        <!-- Decorative Bottom Elements -->
                        <div class="flex items-center justify-center gap-2 sm:gap-3 mt-6 sm:mt-8">
                            <div class="h-px w-16 sm:w-20 md:w-24 bg-gradient-to-r from-transparent via-purple-400 to-transparent"></div>
                            <div class="w-2 h-2 rounded-full bg-gradient-to-br from-violet-500 to-fuchsia-500 animate-pulse shadow-lg shadow-purple-500/50"></div>
                            <div class="h-px w-16 sm:w-20 md:w-24 bg-gradient-to-r from-transparent via-fuchsia-400 to-transparent"></div>
                        </div>
                    </div>
                </div>
            </div>
         <div class="max-w-6xl mx-auto px-4 relative z-10 mt-10 mb-16">
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6 text-center"> শেয়ার করুন</h2>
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
    </section>
    <!-- Button to show all tools -->
 
    <!-- Modern FAQ Section -->
    @if(@$salat->faqs && is_array(json_decode(@$salat->faqs, true)))
    <section class="py-8 sm:py-12 md:py-16 relative">
        <!-- Background Decoration -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-1/4 right-0 w-64 h-64 sm:w-96 sm:h-96 bg-gradient-to-br from-purple-400/10 to-pink-400/10 rounded-full blur-3xl animate-pulse-glow"></div>
            <div class="absolute bottom-1/4 left-0 w-64 h-64 sm:w-96 sm:h-96 bg-gradient-to-tr from-indigo-400/10 to-cyan-400/10 rounded-full blur-3xl animate-pulse-glow" style="animation-delay: 2s;"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-5xl mx-auto">
                <!-- Section Header -->
                <div class="text-center mb-8 sm:mb-10 md:mb-12">
                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-4 sm:px-6 py-2 sm:py-3 mb-4 sm:mb-5 bg-gradient-to-r from-violet-500 via-fuchsia-500 to-pink-500 text-white rounded-full shadow-2xl shadow-purple-500/50 backdrop-blur-xl border border-purple-400/30 animate-float">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-sm sm:text-base font-bold">প্রশ্ন ও উত্তর</span>
                    </div>

                    <!-- Title -->
                    <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-black mb-3 sm:mb-4">
                        <span class="bg-gradient-to-r from-violet-600 via-fuchsia-600 to-pink-600 dark:from-violet-400 dark:via-fuchsia-400 dark:to-pink-400 text-transparent bg-clip-text">
                            সাধারণ জিজ্ঞাসা
                        </span>
                    </h2>

                    <!-- Subtitle -->
                    <p class="text-sm sm:text-base md:text-lg text-slate-600 dark:text-slate-300 font-medium">
                        আপনার প্রশ্নের উত্তর এখানে পাবেন
                    </p>

                    <!-- Decorative Line -->
                    <div class="flex items-center justify-center gap-2 sm:gap-3 mt-4 sm:mt-6">
                        <div class="h-0.5 sm:h-1 w-12 sm:w-16 bg-gradient-to-r from-violet-500 to-fuchsia-500 rounded-full"></div>
                        <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-fuchsia-500 animate-pulse shadow-lg shadow-fuchsia-500/50"></div>
                        <div class="h-0.5 sm:h-1 w-12 sm:w-16 bg-gradient-to-r from-fuchsia-500 to-pink-500 rounded-full"></div>
                    </div>
                </div>

                <!-- FAQ Accordion -->
                <div class="space-y-3 sm:space-y-4 faq-container">
                    @foreach (json_decode($salat->faqs, true) as $index => $faq)
                    <div class="faq-item group relative rounded-xl sm:rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden">
                        <!-- Gradient Border Effect -->
                        <div class="absolute inset-0 bg-gradient-to-r from-violet-500/20 via-fuchsia-500/20 to-pink-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        
                        <!-- Main Content -->
                        <div class="relative bg-white/90 dark:bg-slate-900/60 backdrop-blur-2xl border border-purple-100/50 dark:border-slate-700/30 rounded-xl sm:rounded-2xl">
                            <button type="button" 
                                class="faq-question w-full text-left p-3 sm:p-4 md:p-6 flex items-center justify-between gap-2 sm:gap-3"
                                onclick="toggleFaq({{ $index }})">
                                <div class="flex items-start gap-2 sm:gap-3 md:gap-4 flex-1">
                                    <!-- Number Badge -->
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 bg-gradient-to-br from-violet-500 via-fuchsia-500 to-pink-500 rounded-lg sm:rounded-xl flex items-center justify-center shadow-lg shadow-purple-500/50 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                            <span class="text-white font-black text-sm sm:text-base md:text-lg drop-shadow-lg">{{ Helper::bnNumber($index + 1) }}</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Question -->
                                    <h3 class="text-sm sm:text-base md:text-lg lg:text-xl font-bold text-slate-800 dark:text-slate-100 leading-tight group-hover:text-transparent group-hover:bg-gradient-to-r group-hover:from-violet-600 group-hover:to-fuchsia-600 group-hover:bg-clip-text transition-all duration-300 pr-2">
                                        {{ $faq['question'] ?? '' }}
                                    </h3>
                                </div>
                                
                                <!-- Toggle Icon -->
                                <div class="flex-shrink-0">
                                    <div class="w-7 h-7 sm:w-9 sm:h-9 md:w-10 md:h-10 bg-gradient-to-br from-purple-200 to-pink-200 dark:from-purple-800/50 dark:to-pink-800/50 rounded-lg flex items-center justify-center group-hover:scale-110 group-hover:rotate-180 transition-all duration-300 shadow-md">
                                        <svg class="faq-icon w-3.5 h-3.5 sm:w-4 sm:h-4 md:w-5 md:h-5 text-purple-600 dark:text-purple-300 transform transition-transform duration-300" 
                                            fill="none" 
                                            stroke="currentColor" 
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </div>
                                </div>
                            </button>
                            
                            <!-- Answer -->
                            <div class="faq-answer max-h-0 overflow-hidden transition-all duration-500">
                                <div class="px-3 sm:px-4 md:px-6 pb-3 sm:pb-4 md:pb-6 pt-0">
                                    <div class="pl-10 sm:pl-12 md:pl-16">
                                        <!-- Decorative Line -->
                                        <div class="h-px w-full bg-gradient-to-r from-purple-300 via-fuchsia-300 to-transparent dark:from-purple-700 dark:via-fuchsia-700 mb-3 sm:mb-4"></div>
                                        
                                        <!-- Answer Content -->
                                        <div class="text-slate-600 dark:text-slate-300 leading-relaxed text-xs sm:text-sm md:text-base prose dark:prose-invert max-w-none 
                                            prose-headings:text-slate-800 dark:prose-headings:text-slate-100 prose-headings:font-bold
                                            prose-p:text-slate-600 dark:prose-p:text-slate-300
                                            prose-a:text-purple-600 dark:prose-a:text-purple-400 prose-a:no-underline hover:prose-a:underline
                                            prose-strong:text-slate-900 dark:prose-strong:text-slate-100 prose-strong:font-bold
                                            prose-ul:list-disc prose-ol:list-decimal
                                            prose-li:text-slate-600 dark:prose-li:text-slate-300">
                                            {!! $faq['answer'] ?? '' !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Contact CTA -->
                <div class="mt-8 sm:mt-12">
                    <div class="relative rounded-xl sm:rounded-2xl shadow-2xl overflow-hidden group">
                        <!-- Animated Background Gradient -->
                        <div class="absolute inset-0 bg-gradient-to-br from-violet-600 via-fuchsia-600 to-pink-600 animate-gradient"></div>
                        
                        <!-- Glowing Orbs -->
                        <div class="absolute top-0 right-0 w-20 h-20 sm:w-24 sm:h-24 bg-fuchsia-400/20 rounded-full blur-3xl"></div>
                        <div class="absolute bottom-0 left-0 w-24 h-24 sm:w-32 sm:h-32 bg-violet-400/20 rounded-full blur-3xl"></div>
                        
                        <!-- Content -->
                        <div class="relative z-10 p-6 sm:p-8 md:p-12 text-center">
                            <!-- Icon -->
                            <div class="inline-flex items-center justify-center w-12 h-12 sm:w-16 sm:h-16 md:w-20 md:h-20 bg-white/10 backdrop-blur-xl rounded-xl sm:rounded-2xl mb-3 sm:mb-4 shadow-2xl group-hover:scale-110 transition-transform duration-300 border border-white/20">
                                <svg class="w-6 h-6 sm:w-8 sm:h-8 md:w-10 md:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                            </div>
                            
                            <!-- Title -->
                            <h3 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-black text-white mb-2 sm:mb-3 leading-tight drop-shadow-lg">
                                আপনার প্রশ্নের উত্তর পাননি?
                            </h3>
                            
                            <!-- Description -->
                            <p class="text-purple-50 mb-4 sm:mb-6 md:mb-8 text-sm sm:text-base md:text-lg max-w-2xl mx-auto leading-relaxed drop-shadow">
                                আমাদের সাথে যোগাযোগ করুন, আমরা সাহায্য করতে প্রস্তুত
                            </p>
                            
                            <!-- CTA Button -->
                            <a href="{{ url('page/contact-us') }}" 
                                class="inline-flex items-center gap-2 px-5 sm:px-6 md:px-8 py-2.5 sm:py-3 md:py-4 bg-white hover:bg-purple-50 text-violet-700 font-black text-sm sm:text-base rounded-lg sm:rounded-xl shadow-2xl hover:shadow-purple-300/50 transform hover:-translate-y-2 hover:scale-105 transition-all duration-300 group/btn">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 group-hover/btn:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                                <span>যোগাযোগ করুন</span>
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 group-hover/btn:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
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

@endsection

@push('js')
<script>
// Social Share Functions
function shareOnFacebook() {
    const url = encodeURIComponent(window.location.href);
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'width=600,height=400');
}

function shareOnTwitter() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent('{{ $salat->page_meta_title }}');
    window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank', 'width=600,height=400');
}

function shareOnWhatsApp() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent('{{ $salat->page_meta_title }} - ');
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
function toggleFaq(index) {
    const faqItems = document.querySelectorAll('.faq-item');
    const currentItem = faqItems[index];
    const isActive = currentItem.classList.contains('active');
    
    // Close all FAQs
    faqItems.forEach((item, i) => {
        if (i !== index) {
            item.classList.remove('active');
        }
    });
    
    // Toggle current FAQ
    if (!isActive) {
        currentItem.classList.add('active');
        
        // Smooth scroll to FAQ
        setTimeout(() => {
            currentItem.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'nearest',
                inline: 'nearest'
            });
        }, 100);
    } else {
        currentItem.classList.remove('active');
    }
}

// Initialize on load
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
</script>
@endpush


@extends('frontend.layouts.app')
@push('css')
<style>
@media (max-width: 768px) {
    .hero-height {
        height: 250px !important;
    }
    
    .hero-title {
        font-size: 1.5rem !important;
        line-height: 1.3 !important;
    }
    
    .stats-badges {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 0.5rem !important;
    }
    
    .intro-section {
        flex-direction: column !important;
    }
    
    .intro-icon {
        width: 40px !important;
        height: 40px !important;
    }
    
    .intro-icon svg {
        width: 20px !important;
        height: 20px !important;
    }
    
    .section-title {
        font-size: 1.25rem !important;
    }
    
    .content-padding {
        padding: 1rem !important;
    }
    
    .medicine-card-mobile {
        max-height: 400px !important;
    }
    
    .related-card-height {
        height: 180px !important;
    }
    
    .share-buttons {
        gap: 0.5rem !important;
    }
    
    .share-button {
        width: 40px !important;
        height: 40px !important;
    }
    
    .share-button svg {
        width: 18px !important;
        height: 18px !important;
    }
    
    /* Fix for very small text on mobile */
    .prose {
        font-size: 0.875rem !important;
    }
    
    /* Better spacing for mobile cards */
    .space-y-4 {
        gap: 0.75rem !important;
    }
    
    /* Fix image height on very small screens */
    .related-card-height {
        height: 160px !important;
    }
    
    /* Better padding for content areas */
    .prose div {
        padding: 0.5rem 0 !important;
    }
}

@media (max-width: 640px) {
    .container-mobile {
        padding-left: 0.75rem !important;
        padding-right: 0.75rem !important;
    }
    
    .card-mobile-spacing {
        gap: 1rem !important;
    }
    
    .badge-mobile {
        font-size: 0.75rem !important;
        padding: 0.375rem 0.75rem !important;
    }
    
    /* Fix for author card on small screens */
    .author-card-mobile img {
        width: 64px !important;
        height: 64px !important;
    }
    
    /* Better line height for descriptions */
    .line-clamp-2, .line-clamp-3 {
        line-height: 1.4 !important;
    }
    
    /* Fix stats badge wrapping */
    .stats-badges {
        max-width: 100% !important;
    }
    
    /* Improve readability */
    .prose div {
        word-wrap: break-word !important;
        overflow-wrap: break-word !important;
    }
}

/* Extra small screens (< 375px) */
@media (max-width: 375px) {
    .hero-height {
        height: 220px !important;
    }
    
    .hero-title {
        font-size: 1.25rem !important;
    }
    
    .badge-mobile {
        font-size: 0.7rem !important;
        padding: 0.25rem 0.5rem !important;
    }
    
    .section-title {
        font-size: 1.125rem !important;
    }
    
    .related-card-height {
        height: 140px !important;
    }
    
    .share-button {
        width: 36px !important;
        height: 36px !important;
    }
}

.max-w-7xl {
    max-width: 100%;
    padding-left: 1rem;
    padding-right: 1rem;
}

@media (min-width: 1280px) {
    .max-w-7xl {
        max-width: 1280px;
        margin-left: auto;
        margin-right: auto;
    }
}
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-gray-950 dark:via-slate-900 dark:to-indigo-950">
     <section class="relative py-12 overflow-hidden">
    <div class="max-w-7xl mx-auto py-8 md:py-16 lg:py-22 px-3 md:px-4 lg:px-6 container-mobile">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6 card-mobile-spacing">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-4 md:space-y-6">
                <!-- Disease Hero Card -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl md:rounded-3xl shadow-xl md:shadow-2xl overflow-hidden transform hover:scale-[1.01] transition-all duration-300 animate-fade-in-up">
                    @if($medicine->photo)
                <div class="relative h-64 md:h-96 overflow-hidden hero-height">
                    <img src="{{ $medicine->photo }}" 
                         alt="{{ $medicine->diseases_name }}"
                         class="w-full h-full object-cover transform hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                    
                    <!-- Stats Badges -->
                    <div class="absolute top-3 left-3 md:top-6 md:left-6 flex flex-wrap gap-2 md:gap-3 stats-badges">
                        <span class="inline-flex items-center px-2 py-1 md:px-4 md:py-2 bg-white/90 backdrop-blur-sm rounded-full text-xs md:text-sm font-semibold text-gray-800 shadow-lg badge-mobile">
                            <svg class="w-3 h-3 md:w-4 md:h-4 mr-1 md:mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                            </svg>
                            {{ $medicine->type }}
                        </span>
                        <span class="inline-flex items-center px-2 py-1 md:px-4 md:py-2 bg-white/90 backdrop-blur-sm rounded-full text-xs md:text-sm font-semibold text-gray-800 shadow-lg badge-mobile">
                            <svg class="w-3 h-3 md:w-4 md:h-4 mr-1 md:mr-2 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            {{ Helper::bnNumber($medicine->views) }} ভিউ
                        </span>
                        @if(isset($medicine->promotional_url))
                        <a href="{{$medicine->promotional_url }}" target="_blank" rel="noopener noreferrer" class="transition-colors">
                            <span class="inline-flex items-center px-2 py-1 md:px-4 md:py-2 bg-white/90 backdrop-blur-sm rounded-full text-xs md:text-sm font-semibold text-gray-800 shadow-lg badge-mobile">
                                <svg class="w-3 h-3 md:w-4 md:h-4 mr-1 md:mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6.672 1.911a1 1 0 10-1.932.518l.259.966a1 1 0 001.932-.518l-.26-.966zM2.429 4.74a1 1 0 10-.517 1.932l.966.259a1 1 0 00.517-1.932l-.966-.26zm8.814-.569a1 1 0 00-1.415-1.414l-.707.707a1 1 0 101.415 1.415l.707-.708zm-7.071 7.072l.707-.707A1 1 0 003.465 9.12l-.708.707a1 1 0 001.415 1.415zm3.2-5.171a1 1 0 00-1.3 1.3l4 10a1 1 0 001.823.075l1.38-2.759 3.018 3.02a1 1 0 001.414-1.415l-3.019-3.02 2.76-1.379a1 1 0 00-.076-1.822l-10-4z"/>
                                </svg>
                                ক্লিক
                            </span>
                        </a>
                        @endif
                    </div>
                    
                    <!-- Title Overlay -->
                    <div class="absolute bottom-0 left-0 right-0 p-4 md:p-8">
                        <h1 class="text-2xl md:text-4xl lg:text-5xl font-bold text-white mb-2 drop-shadow-lg hero-title">
                            {{ $medicine->medicine_name }}
                        </h1>
                    </div>
                </div>
                    @endif
                    
                    <!-- Introduction -->
                    @if($medicine->introduction)
                    <div class="p-4 md:p-6 content-padding">
                        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl md:rounded-2xl p-4 md:p-6 text-white shadow-xl">
                            <div class="flex items-start space-x-3 md:space-x-4 intro-section">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 md:w-14 md:h-14 bg-white/20 backdrop-blur-sm rounded-lg md:rounded-xl flex items-center justify-center intro-icon">
                                        <svg class="w-5 h-5 md:w-8 md:h-8" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-lg md:text-xl font-bold mb-2 md:mb-3">মেডিসিন সম্পর্কে</h4>
                                    <p class="text-white/90 leading-relaxed md:leading-loose text-base md:text-lg">{{ $medicine->introduction }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Description Card -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl md:rounded-3xl shadow-lg md:shadow-xl overflow-hidden animate-fade-in-up">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-4 py-3 md:px-6 md:py-4">
                        <div class="flex items-center space-x-2 md:space-x-3">
                            <div class="w-8 h-8 md:w-10 md:h-10 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 md:w-6 md:h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z"/>
                                </svg>
                            </div>
                            <h3 class="text-base md:text-xl font-bold text-white section-title">বিস্তারিত কার্যকারিতা ও ব্যবহার পদ্ধতি</h3>
                        </div>
                    </div>
                    <div class="p-4 md:p-6 content-padding">
                        <div class="prose prose-sm md:prose-lg max-w-none dark:prose-invert">
                            <div class="text-gray-700 dark:text-gray-300 leading-relaxed md:leading-loose space-y-3 md:space-y-4 text-sm md:text-base ck-content">
                                {!! $medicine->description !!}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQs Card -->
               @if(@$medicine->faqs && is_array(json_decode(@$medicine->faqs, true)))
                <div class="bg-white dark:bg-gray-900 rounded-2xl md:rounded-3xl shadow-lg md:shadow-xl overflow-hidden animate-fade-in-up">
                    <div class="bg-gradient-to-r from-pink-500 to-rose-500 px-4 py-3 md:px-6 md:py-4">
                        <div class="flex items-center space-x-2 md:space-x-3">
                            <div class="w-8 h-8 md:w-10 md:h-10 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 md:w-6 md:h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z"/>
                                </svg>
                            </div>
                            <h3 class="text-base md:text-xl font-bold text-white section-title">মেডিসিন সম্পর্কিত  প্রশ্ন</h3>
                        </div>
                    </div>
                    <div class="p-4 md:p-6 content-padding">
                        <div class="prose prose-sm md:prose-lg max-w-none dark:prose-invert">
                            <div class="text-gray-700 dark:text-gray-300 leading-relaxed md:leading-loose text-sm md:text-base">
                                @foreach(json_decode($medicine->faqs, true) as $index => $faq)
                                <div class="mb-4">
                                <h4 class="font-semibold text-lg md:text-xl mb-2">
                                    <i class="fas fa-question-circle mr-2"></i>{{ $faq['question'] }}
                                </h4>
                                <p class="ml-4 pl-2">
                                    <i class="fas fa-hand-point-right mr-2"></i>{{ $faq['answer'] }}
                                </p>
                                </div>
                                    
                                @endforeach
                               
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-4 md:space-y-6">
                <!-- Related Medicines -->
                @if(count($diseaseMedicines) > 0)
                <div class="bg-white dark:bg-gray-900 rounded-2xl md:rounded-3xl shadow-lg md:shadow-xl overflow-hidden lg:sticky lg:top-6">
                    <div class="bg-gradient-to-r from-emerald-500 to-teal-600 px-4 py-3 md:px-6 md:py-4">
                        <div class="flex items-center space-x-2 md:space-x-3">
                            <div class="w-7 h-7 md:w-9 md:h-9 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 md:w-5 md:h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V3zm5 10a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z"/>
                                </svg>
                            </div>
                            <h4 class="text-sm md:text-base font-bold text-white">ব্যবহৃত রোগ</h4>
                        </div>
                    </div>
                    <div class="p-2 md:p-3 max-h-[400px] md:max-h-[600px] overflow-y-auto custom-scrollbar medicine-card-mobile">
                        @foreach($diseaseMedicines as $disease)
                        <a href="{{ url('disease', $disease->slug) }}" 
                           class="group block p-2 md:p-3 rounded-xl md:rounded-2xl hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50 dark:hover:from-gray-800 dark:hover:to-gray-700 transition-all duration-300 hover:shadow-md mb-2">
                            <div class="flex items-center space-x-2 md:space-x-3">
                                @if($disease->photo)
                                <img src="{{ $disease->photo }}" 
                                     alt="{{ $disease->diseases_name }}"
                                     class="w-12 h-12 md:w-16 md:h-16 rounded-lg md:rounded-xl object-cover shadow-md group-hover:shadow-lg transition-shadow">
                                @else
                                <div class="w-12 h-12 md:w-16 md:h-16 rounded-lg md:rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-md">
                                    <svg class="w-6 h-6 md:w-8 md:h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 2a5 5 0 00-5 5v2a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2H7V7a3 3 0 015.905-.75 1 1 0 001.937-.5A5.002 5.002 0 0010 2z"/>
                                    </svg>
                                </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <h6 class="text-sm md:text-base font-bold text-gray-900 dark:text-white truncate group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                        {{ $disease->diseases_name }}
                                    </h6>
                                    @if(isset($disease->type))
                                    <span class="inline-flex items-center px-1.5 py-0.5 md:px-2 md:py-1 rounded-full text-xs font-medium bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-700 dark:from-indigo-900/30 dark:to-purple-900/30 dark:text-indigo-300">
                                      
                                        @if($disease->type === 'Male')
                                            👨
                                        @elseif($disease->type === 'Female')
                                            👩
                                        @elseif($disease->type === 'Old')
                                            👴
                                        @elseif($disease->type === 'Child')
                                            👶
                                        @else
                                            🌍
                                        @endif
                                        {{ $disease->type }}
                                    </span>
                                    @endif
                                </div>
                                <svg class="w-4 h-4 md:w-5 md:h-5 text-gray-400 group-hover:text-indigo-600 group-hover:translate-x-1 transition-all" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"/>
                                </svg>
                            </div>
                        </a>
                        @endforeach
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2 md:px-6 md:py-3 text-center border-t border-gray-200 dark:border-gray-700">
                        <p class="text-xs md:text-sm text-gray-600 dark:text-gray-400 font-medium">
                            মোট <span class="font-bold text-indigo-600 dark:text-indigo-400">{{ count($diseaseMedicines) }}</span>টি ওষুধ
                        </p>
                    </div>
                </div>
                @endif

                <!-- Author Card -->
                @if($medicine->user)
                <div class="bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl md:rounded-3xl shadow-lg md:shadow-xl p-4 md:p-6 text-white">
                    <div class="text-center">
                        <div class="relative inline-block mb-3 md:mb-4">
                            <a href="{{url('author', $medicine->user->username)}}"><img src="{{ Storage::url(@$medicine->user->image)}}" 
                                 alt="{{ $medicine->user->name }}"
                                 class="w-20 h-20 md:w-24 md:h-24 rounded-full border-3 md:border-4 border-white shadow-xl object-cover">
                            </a>
                            <span class="absolute bottom-0 right-0 w-5 h-5 md:w-6 md:h-6 bg-green-400 border-3 md:border-4 border-white rounded-full"></span>
                        </div>
                        <h5 class="text-lg md:text-xl font-bold mb-1"><a href="{{url('author', $medicine->user->username)}}">{{ $medicine->user->name }}</a></h5>
                        <p class="text-white/80 text-sm md:text-base mb-2 md:mb-3 flex items-center justify-center">
                            <svg class="w-3 h-3 md:w-4 md:h-4 mr-1 md:mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                            </svg>
                           {{ @$medicine->user->profile->position ?? 'ব্যবহারকারী' }}
                        </p>
                        @if(isset($medicine->user->profile->description))
                        <p class="text-xs md:text-sm text-white/70 leading-relaxed">{!! Str::limit($medicine->user->profile->description, 100) !!}</p>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Share Card -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl md:rounded-3xl shadow-lg md:shadow-xl p-4 md:p-6">
                    <h6 class="text-sm md:text-base font-bold text-gray-900 dark:text-white text-center mb-3 md:mb-4">শেয়ার করুন</h6>
                    <div class="flex justify-center space-x-2 md:space-x-3 share-buttons">
                        <a href="#" class="w-10 h-10 md:w-12 md:h-12 bg-blue-600 hover:bg-blue-700 rounded-full flex items-center justify-center text-white shadow-lg hover:shadow-xl transform hover:scale-110 transition-all share-button">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 md:w-12 md:h-12 bg-sky-500 hover:bg-sky-600 rounded-full flex items-center justify-center text-white shadow-lg hover:shadow-xl transform hover:scale-110 transition-all share-button">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 md:w-12 md:h-12 bg-green-600 hover:bg-green-700 rounded-full flex items-center justify-center text-white shadow-lg hover:shadow-xl transform hover:scale-110 transition-all share-button">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 md:w-12 md:h-12 bg-red-600 hover:bg-red-700 rounded-full flex items-center justify-center text-white shadow-lg hover:shadow-xl transform hover:scale-110 transition-all share-button">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.401.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.354-.629-2.758-1.379l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.607 0 11.985-5.365 11.985-11.987C23.97 5.39 18.592.026 11.985.026L12.017 0z"/>
                            </svg>
                        </a>
                        <button onclick="copyToClipboard(event)"
    class="gw-10 h-10 md:w-12 md:h-12 bg-gray-600 hover:bg-red-700 rounded-full flex items-center justify-center text-white shadow-lg hover:shadow-xl transform hover:scale-110 transition-all share-button"
    title="Copy Link">
    <svg class="h-5 w-5 text-gray-600 transition-colors group-hover:text-white dark:text-gray-400"
        fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
    </svg>
</button>
                    </div>
                </div>
            </div>
        </div>


        @if(count($relatedMedicines) > 0)
        <div class="mt-8 md:mt-12 pt-6 md:pt-8">
            <div class="text-center mb-6 md:mb-10">
                <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent mb-2 md:mb-3">
                    সংশ্লিষ্ট  মেডিসিন সমূহ
                </h2>
                <div class="flex items-center justify-center space-x-2 text-gray-600 dark:text-gray-400">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"/>
                    </svg>
                    <p class="text-sm md:text-base lg:text-lg">এই মেডিসিন সাথে সম্পর্কিত আরও মেডিসিন সম্পর্কে জানুন</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                @foreach($relatedMedicines as $index => $rmedicine)
                <div class="group bg-white dark:bg-gray-900 rounded-2xl md:rounded-3xl shadow-lg hover:shadow-2xl overflow-hidden transform hover:-translate-y-2 transition-all duration-500 animate-fade-in-up" style="animation-delay: {{ $index * 0.1 }}s;">
                 <div class="relative h-44 md:h-56 overflow-hidden related-card-height">
                        @if($rmedicine->photo)
                        <img src="{{ $rmedicine->photo }}" 
                             alt="{{ $rmedicine->medicine_name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        @else
                        <div class="w-full h-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                            <svg class="w-16 h-16 md:w-20 md:h-20 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 0l-2 2a1 1 0 101.414 1.414L8 10.414l1.293 1.293a1 1 0 001.414 0l4-4z"/>
                            </svg>
                        </div>
                        @endif
                   
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <span class="absolute top-3 left-3 md:top-4 md:left-4 px-2 py-1 md:px-4 md:py-2 bg-white/95 backdrop-blur-sm rounded-full text-xs md:text-sm font-bold text-gray-900 shadow-lg">
                            {{ $rmedicine->type }}
                        </span>
                    </div>
                    
                    <div class="p-4 md:p-6">
                        <h5 class="text-base md:text-xl font-bold text-gray-900 dark:text-white mb-2 md:mb-3 line-clamp-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                          <a href="{{ url('medicine', $rmedicine->slug) }}" >   {{($rmedicine->medicine_name) }} </a>
                        </h5>
                        <p class="text-sm md:text-base text-gray-600 dark:text-gray-400 mb-3 md:mb-4 line-clamp-2 md:line-clamp-3 leading-relaxed">
                            <a href="{{ url('medicine', $rmedicine->slug) }}" > {{ Str::limit($rmedicine->introduction, 100) }} </a>
                        </p>
                        
                        <div class="flex items-center justify-between pt-3 md:pt-4 border-t border-gray-200 dark:border-gray-700">
                            <div class="flex items-center space-x-2 md:space-x-4 text-xs md:text-sm text-gray-500 dark:text-gray-400">
                                <span class="flex items-center">
                                    <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                    {{ Helper::bnNumber($rmedicine->views) }}
                                </span>
                               
                            </div>
                            <a href="{{ url('medicine', $rmedicine->slug) }}" 
                               class="inline-flex items-center px-3 py-1.5 md:px-4 md:py-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-xs md:text-sm font-medium rounded-full shadow-md hover:shadow-lg transform hover:scale-105 transition-all">
                                বিস্তারিত
                                <svg class="w-3 h-3 md:w-4 md:h-4 ml-1 md:ml-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
           
            <div class="mt-6 md:mt-8 text-center">
                <a href="{{ url('medicines') }}" 
                   class="inline-block px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-full shadow-lg hover:shadow-xl transform hover:scale-105 transition-all">
                    সকল মেডিসিন দেখুন
                </a>    

           </div>
        @endif


        <div class="mt-12 md:mt-16">
            @include('partial.frontend_vue_load')
        </div>
 

        <div class="mt-20">
                    <div class="relative rounded-3xl shadow-2xl overflow-hidden">
                        <!-- Animated Background -->
                        <div class="absolute inset-0 bg-gradient-to-br from-purple-600 via-pink-600 to-rose-600 dark:from-purple-700 dark:via-pink-700 dark:to-rose-700 animate-gradient"></div>
                        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZGVmcz48cGF0dGVybiBpZD0iZ3JpZCIgd2lkdGg9IjQwIiBoZWlnaHQ9IjQwIiBwYXR0ZXJuVW5pdHM9InVzZXJTcGFjZU9uVXNlIj48cGF0aCBkPSJNIDQwIDAgTCAwIDAgMCA0MCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSJ3aGl0ZSIgc3Ryb2tlLW9wYWNpdHk9IjAuMSIgc3Ryb2tlLXdpZHRoPSIxIi8+PC9wYXR0ZXJuPjwvZGVmcz48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJ1cmwoI2dyaWQpIi8+PC9zdmc+')] opacity-20"></div>
                        
                        <div class="relative z-10 p-12 lg:p-16 text-center">
                            <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 backdrop-blur-xl rounded-2xl mb-6 shadow-2xl">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                            </div>
                            <h3 class="text-3xl lg:text-4xl font-black text-white mb-4">
                               আপনার কি আমাদের সাহায্য প্রয়োজন ?
                            </h3>
                            <p class="text-white/90 mb-8 text-xl max-w-2xl mx-auto">
                                আমাদের সাথে যোগাযোগ করুন, আমরা সাহায্য করতে প্রস্তুত
                            </p>
                            <a href="{{ url('page/contact-us') }}" 
                                class="inline-flex items-center px-10 py-5 bg-white hover:bg-slate-50 text-purple-600 font-bold rounded-2xl shadow-2xl hover:shadow-white/30 transform hover:-translate-y-2 hover:scale-105 transition-all duration-300 group">
                                <svg class="w-6 h-6 mr-3 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                                <span class="text-lg">যোগাযোগ করুন</span>
                                <svg class="w-5 h-5 ml-3 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
    </div>
     </section>
    
</div>
@endsection
@push('js')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const pageUrl = encodeURIComponent(window.location.href);
        const pageTitle = encodeURIComponent(document.title);
        
        // Facebook Share
        document.querySelector('.share-buttons a:nth-child(1)').href = `https://www.facebook.com/sharer/sharer.php?u=${pageUrl}`;
        
        // Twitter Share
        document.querySelector('.share-buttons a:nth-child(2)').href = `https://twitter.com/intent/tweet?url=${pageUrl}&text=${pageTitle}`;
        
        // WhatsApp Share
        document.querySelector('.share-buttons a:nth-child(3)').href = `https://wa.me/?text=${pageTitle}%20${pageUrl}`;
        
        // Pinterest Share
        document.querySelector('.share-buttons a:nth-child(4)').href = `https://pinterest.com/pin/create/button/?url=${pageUrl}&description=${pageTitle}`;
        
      
        document.querySelectorAll('.share-buttons a').forEach(link => {
            link.setAttribute('target', '_blank');
            link.setAttribute('rel', 'noopener noreferrer');
        });

        
    });
     function copyToClipboard(event) {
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
    </script>
@endpush

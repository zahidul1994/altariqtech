@extends('frontend.layouts.app')
@push('css')
  <style>
@keyframes blob {
    0% {
        transform: translate(0px, 0px) scale(1);
    }
    33% {
        transform: translate(30px, -50px) scale(1.1);
    }
    66% {
        transform: translate(-20px, 20px) scale(0.9);
    }
    100% {
        transform: translate(0px, 0px) scale(1);
    }
}

.animate-blob {
    animation: blob 7s infinite;
}

.animation-delay-2000 {
    animation-delay: 2s;
}

.animation-delay-4000 {
    animation-delay: 4s;
}

/* Modal Styles */
.modal-overlay {
    backdrop-filter: blur(8px);
}

@keyframes modalSlideUp {
    from {
        transform: translateY(100px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.modal-content {
    animation: modalSlideUp 0.3s ease-out;
}
</style>  
@endpush
@section('content')
<div class="min-h-screen bg-gradient-to-b from-white to-gray-50 dark:from-gray-950 dark:to-gray-900 relative overflow-hidden">
    <!-- Animated Background Gradient Effect -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-1/2 -left-1/2 w-full h-full bg-gradient-to-br from-blue-400/20 via-purple-400/20 to-pink-400/20 dark:from-blue-600/20 dark:via-purple-600/20 dark:to-pink-600/20 rounded-full blur-3xl animate-blob"></div>
        <div class="absolute -bottom-1/2 -right-1/2 w-full h-full bg-gradient-to-tl from-pink-400/20 via-purple-400/20 to-blue-400/20 dark:from-pink-600/20 dark:via-purple-600/20 dark:to-blue-600/20 rounded-full blur-3xl animate-blob animation-delay-2000"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-3/4 h-3/4 bg-gradient-to-br from-purple-400/10 via-blue-400/10 to-pink-400/10 dark:from-purple-600/10 dark:via-blue-600/10 dark:to-pink-600/10 rounded-full blur-3xl animate-blob animation-delay-4000"></div>
    </div>

    <!-- Hero Section -->
    <section class="relative py-24 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-600/5 to-purple-600/5 dark:from-blue-600/10 dark:to-purple-600/10"></div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <span id="heroBadge" class="inline-block px-6 py-2.5 mb-8 text-sm font-bold text-blue-600 bg-gradient-to-r from-blue-100 to-purple-100 dark:from-blue-900/40 dark:to-purple-900/40 dark:text-blue-300 rounded-full backdrop-blur-sm border border-blue-200/50 dark:border-blue-700/50 shadow-lg">
                   {{ __('contact.contact_us') }}
                </span>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-black text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600 dark:from-blue-400 dark:to-purple-400 mb-6 leading-tight">
                    {{ __('contact.contact_us') }}
                </h1>
                <p class="text-xl text-gray-600 dark:text-gray-300 leading-relaxed">
                    {{ __('contact.contact_subtitle') }}
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-20 relative z-10">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-8 lg:gap-12">
                <!-- Left Column - Contact Form -->
                <div class="contact-form-wrapper">
                    <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl rounded-3xl shadow-2xl p-8 lg:p-10 border border-gray-100 dark:border-gray-700/50">
                        <div class="mb-8">
                            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-3">{{ __('contact.contact_us') }}</h2>
                            <p class="text-gray-600 dark:text-gray-400">{{ __('contact.contact_subtitle') }}</p>
                        </div>

                        <!-- Success Message -->
                        <div id="successMessage" class="hidden mb-6 p-4 bg-green-100 dark:bg-green-900/30 border border-green-200 dark:border-green-700 rounded-xl">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-green-600 dark:text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-green-700 dark:text-green-300 font-semibold" id="successMessageText"></p>
                            </div>
                        </div>

                        <!-- Error Message -->
                        <div id="errorMessage" class="hidden mb-6 p-4 bg-red-100 dark:bg-red-900/30 border border-red-200 dark:border-red-700 rounded-xl">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-red-600 dark:text-red-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-red-700 dark:text-red-300 font-semibold" id="errorMessageText"></p>
                            </div>
                        </div>
                        
                        <form id="contactForm" method="POST" class="space-y-6">
                            @csrf
                            
                            <!-- Name -->
                            <div class="form-group">
                                <label for="name" class="block text-sm font-bold text-gray-700 dark:text-gray-200 mb-3">
                                    {{ __('contact.name') }} *
                                </label>
                                <input type="text" id="name" name="name" required
                                    class="w-full px-5 py-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-white/50 dark:bg-gray-700/50 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300 hover:border-blue-400 dark:hover:border-blue-500 backdrop-blur-sm"
                                    placeholder="{{ __('contact.name') }}">
                                <span class="error-message text-red-500 text-sm mt-1 hidden"></span>
                            </div>

                            <!-- Email -->
                            <div class="form-group">
                                <label for="email" class="block text-sm font-bold text-gray-700 dark:text-gray-200 mb-3">
                                    {{ __('contact.email') }} *
                                </label>
                                <input type="email" id="email" name="email" required
                                    class="w-full px-5 py-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-white/50 dark:bg-gray-700/50 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300 hover:border-blue-400 dark:hover:border-blue-500 backdrop-blur-sm"
                                    placeholder="{{ __('contact.email') }}">
                                <span class="error-message text-red-500 text-sm mt-1 hidden"></span>
                            </div>

                            <!-- Phone -->
                            <div class="form-group">
                                <label for="phone" class="block text-sm font-bold text-gray-700 dark:text-gray-200 mb-3">
                                    {{ __('contact.phone') }}
                                </label>
                                <input type="tel" id="phone" name="phone"
                                    class="w-full px-5 py-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-white/50 dark:bg-gray-700/50 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300 hover:border-blue-400 dark:hover:border-blue-500 backdrop-blur-sm"
                                    placeholder="+৮৮০ ১৭xxxxxxxx">
                                <span class="error-message text-red-500 text-sm mt-1 hidden"></span>
                            </div>

                            <!-- Subject -->
                            <div class="form-group">
                                <label for="subject" class="block text-sm font-bold text-gray-700 dark:text-gray-200 mb-3">
                                    {{ __('contact.subject') }} *
                                </label>
                                <input type="text" id="subject" name="subject" required
                                    class="w-full px-5 py-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-white/50 dark:bg-gray-700/50 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300 hover:border-blue-400 dark:hover:border-blue-500 backdrop-blur-sm"
                                    placeholder="{{ __('contact.subject_placeholder') }}">
                                <span class="error-message text-red-500 text-sm mt-1 hidden"></span>
                            </div>

                            <!-- Message -->
                            <div class="form-group">
                                <label for="message" class="block text-sm font-bold text-gray-700 dark:text-gray-200 mb-3">
                                    {{ __('contact.message') }} *
                                </label>
                                <textarea id="message" name="message" rows="5" required
                                    class="w-full px-5 py-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-white/50 dark:bg-gray-700/50 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300 resize-none hover:border-blue-400 dark:hover:border-blue-500 backdrop-blur-sm"
                                    placeholder="{{ __('contact.message_placeholder') }}"></textarea>
                                <span class="error-message text-red-500 text-sm mt-1 hidden"></span>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" id="submitBtn"
                                class="w-full bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 hover:from-blue-700 hover:via-purple-700 hover:to-pink-700 text-white font-bold py-5 px-8 rounded-xl shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden disabled:opacity-50 disabled:cursor-not-allowed">
                                <span class="relative flex items-center justify-center text-lg" id="btnText">
                                    <svg class="w-6 h-6 mr-3 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                    </svg>
                                    {{ __('contact.submit') }}
                                </span>
                                <span class="relative items-center justify-center text-lg hidden" id="btnLoading">
                                    <svg class="animate-spin w-6 h-6 mr-3" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    {{ __('contact.sending') }}
                                </span>
                                <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/20 to-white/0 transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
                            </button>
                        </form>

                        <!-- Live Chat Button -->
                        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <button id="openChatModal" class="w-full flex items-center justify-center px-6 py-4 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                                <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.477 2 2 6.145 2 11.243c0 2.902 1.45 5.49 3.715 7.186V22l3.44-1.89c.918.253 1.89.39 2.845.39 5.523 0 10-4.145 10-9.257C22 6.145 17.523 2 12 2zm1.002 12.5l-2.564-2.736-5.003 2.736 5.504-5.844 2.626 2.736 4.941-2.736-5.504 5.844z"/>
                                </svg>
                                {{ __('contact.live_chat') }}
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Contact Info & Map -->
                <div class="contact-info-wrapper space-y-6">
                    <!-- Contact Information Cards -->
                    <div class="grid gap-6">
                        <!-- Address -->
                        <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl rounded-2xl shadow-xl p-6 hover:shadow-2xl transition-all duration-300 border border-gray-100 dark:border-gray-700/50 group hover:scale-[1.02]">
                            <div class="flex items-start space-x-5">
                                <div class="flex-shrink-0">
                                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 dark:from-blue-600 dark:to-blue-700 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ __('contact.address') }}</h3>
                                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                                        {{ @Helper::setting()->company_address ?? __('contact.address_placeholder') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl rounded-2xl shadow-xl p-6 hover:shadow-2xl transition-all duration-300 border border-gray-100 dark:border-gray-700/50 group hover:scale-[1.02]">
                            <div class="flex items-start space-x-5">
                                <div class="flex-shrink-0">
                                    <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 dark:from-green-600 dark:to-green-700 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ __('contact.phone') }}</h3>
                                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                                       <a href="tel:{{ @Helper::setting()->office_phone ?? '+৮৮০ ১৭xxxxxxxx' }}">{{ @Helper::setting()->office_phone ?? '+৮৮০ ১৭xxxxxxxx' }}</a><br>
                                        <span class="text-sm">{{ __('contact.office_hours') }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl rounded-2xl shadow-xl p-6 hover:shadow-2xl transition-all duration-300 border border-gray-100 dark:border-gray-700/50 group hover:scale-[1.02]">
                            <div class="flex items-start space-x-5">
                                <div class="flex-shrink-0">
                                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 dark:from-purple-600 dark:to-purple-700 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ __('contact.email') }}</h3>
                                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed break-all">
                                        <a href="mailto:{{ @Helper::setting()->office_email ?? 'info@sohibd.com' }}">{{ @Helper::setting()->office_email ?? 'info@sohibd.com' }}</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Google Map -->
                    <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl rounded-2xl shadow-2xl overflow-hidden border border-gray-100 dark:border-gray-700/50">
                        <div class="p-5 bg-gradient-to-r from-blue-50/80 to-purple-50/80 dark:from-gray-800/80 dark:to-gray-750/80 border-b border-gray-200 dark:border-gray-700 backdrop-blur-sm">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white flex items-center">
                                <svg class="w-6 h-6 mr-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                </svg>
                                {{ __('contact.find_us') }}
                            </h3>
                        </div>
                        <div class="relative h-96">
                            <iframe
                                src="{{ @Helper::setting()->google_map_script ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.9064937554895!2d90.38750931498132!3d23.750891384588835!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8b087026b81%3A0x8fa563bbdd5904c2!2sDhaka!5e0!3m2!1sen!2sbd!4v1234567890123!5m2!1sen!2sbd' }}"
                                width="100%"
                                height="100%"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                class="w-full h-full grayscale hover:grayscale-0 transition-all duration-500">
                            </iframe>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="bg-gradient-to-br from-blue-600 via-purple-600 to-pink-600 dark:from-blue-700 dark:via-purple-700 dark:to-pink-700 rounded-2xl shadow-2xl p-8 relative overflow-hidden">
                        <div class="absolute inset-0 bg-white/10 backdrop-blur-sm"></div>
                        <div class="relative z-10">
                            <h3 class="text-2xl font-bold text-white mb-2">{{ __('contact.follow_us') }}</h3>
                            <p class="text-white/90 mb-6">{{ __('contact.connect_with_us') }}</p>
                            <div class="grid grid-cols-3 sm:flex sm:flex-wrap gap-4">
                                @if(@Helper::setting()->facebook)
                                <a href="{{ @Helper::setting()->facebook }}" target="_blank" class="w-14 h-14 bg-white/20 hover:bg-white/30 backdrop-blur-md text-white rounded-xl flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:rotate-6 border border-white/30">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                    </svg>
                                </a>
                                @endif
                                @if(@Helper::setting()->twitter)
                                <a href="{{ @Helper::setting()->twitter }}" target="_blank" class="w-14 h-14 bg-white/20 hover:bg-white/30 backdrop-blur-md text-white rounded-xl flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:rotate-6 border border-white/30">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                    </svg>
                                </a>
                                @endif
                                @if(@Helper::setting()->instagram)
                                <a href="{{ @Helper::setting()->instagram }}" target="_blank" class="w-14 h-14 bg-white/20 hover:bg-white/30 backdrop-blur-md text-white rounded-xl flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:rotate-6 border border-white/30">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                    </svg>
                                </a>
                                @endif
                                @if(@Helper::setting()->linkedin)
                                <a href="{{ @Helper::setting()->linkedin }}" target="_blank" class="w-14 h-14 bg-white/20 hover:bg-white/30 backdrop-blur-md text-white rounded-xl flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:rotate-6 border border-white/30">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                    </svg>
                                </a>
                                @endif
                                @if(@Helper::setting()->youtube)
                                <a href="{{ @Helper::setting()->youtube }}" target="_blank" class="w-14 h-14 bg-white/20 hover:bg-white/30 backdrop-blur-md text-white rounded-xl flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:rotate-6 border border-white/30">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                    </svg>
                                </a>
                                @endif
                                @if(@Helper::setting()->whatsapp)
                                <a href="https://wa.me/{{ @Helper::setting()->whatsapp }}" target="_blank" class="w-14 h-14 bg-white/20 hover:bg-white/30 backdrop-blur-md text-white rounded-xl flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:rotate-6 border border-white/30">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                    </svg>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Live Chat Modal -->
<div id="chatModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <!-- Modal Overlay -->
    <div class="fixed inset-0 bg-black/60 modal-overlay transition-opacity duration-300"></div>
    
    <!-- Modal Content -->
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-white dark:bg-gray-800 rounded-3xl shadow-2xl max-w-lg w-full modal-content border border-gray-200 dark:border-gray-700 overflow-hidden">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-blue-600 via-blue-500 to-blue-600 dark:from-blue-700 dark:via-blue-600 dark:to-blue-700 p-8 relative overflow-hidden">
                <div class="absolute inset-0 bg-white/10 backdrop-blur-sm"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-center mb-4">
                        <div class="w-20 h-20 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center shadow-lg">
                            <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.477 2 2 6.145 2 11.243c0 2.902 1.45 5.49 3.715 7.186V22l3.44-1.89c.918.253 1.89.39 2.845.39 5.523 0 10-4.145 10-9.257C22 6.145 17.523 2 12 2zm1.002 12.5l-2.564-2.736-5.003 2.736 5.504-5.844 2.626 2.736 4.941-2.736-5.504 5.844z"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-2 text-center">{{ __('contact.instant_chat_support') }}</h3>
                    <p class="text-white/90 text-lg text-center">{{ __('contact.chat_with_us_on_messenger') }}</p>
                </div>
                
                <!-- Close Button -->
                <button id="closeChatModal" class="absolute top-4 right-4 w-10 h-10 bg-white/20 hover:bg-white/30 backdrop-blur-md text-white rounded-full flex items-center justify-center transition-all duration-300 hover:rotate-90 z-20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div class="p-8 text-center">
                <p class="text-gray-600 dark:text-gray-300 mb-6 text-lg leading-relaxed">
                    {{ __('contact.any_questions') }}
                </p>
                
                <a href="https://m.me/{{ @Helper::setting()->fb_page_id ?? '209201484717774' }}" 
                   target="_blank" 
                   class="inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-700 hover:to-blue-600 text-white font-bold text-lg rounded-xl shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 group">
                    <svg class="w-6 h-6 mr-3 group-hover:scale-110 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.477 2 2 6.145 2 11.243c0 2.902 1.45 5.49 3.715 7.186V22l3.44-1.89c.918.253 1.89.39 2.845.39 5.523 0 10-4.145 10-9.257C22 6.145 17.523 2 12 2zm1.002 12.5l-2.564-2.736-5.003 2.736 5.504-5.844 2.626 2.736 4.941-2.736-5.504 5.844z"/>
                    </svg>
                    {{ __('contact.chat_on_messenger') }}
                    <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
                
                <div class="mt-6 flex items-center justify-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ __('contact.response_time') }}</span>
                </div>

                <!-- Additional Info -->
                <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-center space-x-6 text-sm text-gray-600 dark:text-gray-400">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span>{{ __('contact.support_24_7') }}</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-blue-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z"/>
                                <path d="M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.599.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z"/>
                            </svg>
                            <span>{{ __('contact.instant_response') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Hero Section Animations
    gsap.from('#heroBadge', {
        scale: 0,
        opacity: 0,
        duration: 0.6,
        ease: 'back.out(1.7)'
    });

    gsap.from('.container h1', {
        y: 50,
        opacity: 0,
        duration: 0.8,
        ease: 'power3.out',
        delay: 0.2
    });

    gsap.from('.container p', {
        y: 30,
        opacity: 0,
        duration: 0.8,
        ease: 'power3.out',
        delay: 0.4
    });

    // Form Animation with stagger
    gsap.from('.form-group', {
        x: -50,
        opacity: 0,
        duration: 0.6,
        stagger: 0.1,
        ease: 'power2.out',
        delay: 0.6
    });

    // Modal functionality
    const chatModal = $('#chatModal');
    const openChatModalBtn = $('#openChatModal');
    const closeChatModalBtn = $('#closeChatModal');
    const modalOverlay = chatModal.find('.modal-overlay');

    // Open modal
    openChatModalBtn.on('click', function() {
        chatModal.removeClass('hidden');
        $('body').css('overflow', 'hidden');
    });

    // Close modal
    const closeModal = () => {
        gsap.to('.modal-content', {
            y: 100,
            opacity: 0,
            duration: 0.3,
            ease: 'power2.in',
            onComplete: () => {
                chatModal.addClass('hidden');
                $('body').css('overflow', '');
            }
        });
    };

    closeChatModalBtn.on('click', closeModal);
    modalOverlay.on('click', closeModal);

    // Close on ESC key
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && !chatModal.hasClass('hidden')) {
            closeModal();
        }
    });

    // jQuery AJAX Form Submission
    const contactForm = $('#contactForm');
    const submitBtn = $('#submitBtn');
    const btnText = $('#btnText');
    const btnLoading = $('#btnLoading');
    const successMessage = $('#successMessage');
    const errorMessage = $('#errorMessage');
    const successMessageText = $('#successMessageText');
    const errorMessageText = $('#errorMessageText');

    // Clear error messages on input
    $('input, textarea').on('input', function() {
        const errorSpan = $(this).parent().find('.error-message');
        errorSpan.addClass('hidden').text('');
        $(this).removeClass('border-red-500 dark:border-red-500');
    });

    contactForm.on('submit', function(e) {
        e.preventDefault();

        // Clear previous messages
        successMessage.addClass('hidden');
        errorMessage.addClass('hidden');
        $('.error-message').addClass('hidden').text('');
        $('input, textarea').removeClass('border-red-500 dark:border-red-500');

        // Show loading state
        submitBtn.prop('disabled', true);
        btnText.addClass('hidden');
        btnLoading.removeClass('hidden').addClass('flex');

        $.ajax({
            type: "POST",
            url: "{{ url('contact-store') }}",
            data: {
                _token: '{{ csrf_token() }}',
                name: $('#name').val(),
                email: $('#email').val(),
                phone: $('#phone').val(),
                subject: $('#subject').val(),
                message: $('#message').val()
            },
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    // Success
                    successMessageText.text(response.message || '{{ __("contact.message_sent_successfully") }}');
                    successMessage.removeClass('hidden');
                    
                    // Animate success message
                    gsap.from(successMessage[0], {
                        y: -20,
                        opacity: 0,
                        duration: 0.5,
                        ease: 'power2.out'
                    });

                    // Reset form
                    contactForm[0].reset();

                    // Scroll to success message
                    successMessage[0].scrollIntoView({ behavior: 'smooth', block: 'center' });

                    // Hide success message after 5 seconds
                    setTimeout(() => {
                        gsap.to(successMessage[0], {
                            opacity: 0,
                            duration: 0.5,
                            onComplete: () => {
                                successMessage.addClass('hidden');
                                gsap.set(successMessage[0], { opacity: 1 });
                            }
                        });
                    }, 5000);
                } else {
                    errorMessageText.text(response.message || '{{ __("contact.an_error_occurred") }}');
                    errorMessage.removeClass('hidden');
                    
                    gsap.from(errorMessage[0], {
                        y: -20,
                        opacity: 0,
                        duration: 0.5,
                        ease: 'power2.out'
                    });
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    // Validation errors
                    const errors = xhr.responseJSON.errors;
                    
                    $.each(errors, function(key, value) {
                        const input = $('#' + key);
                        const errorSpan = input.parent().find('.error-message');
                        
                        errorSpan.text(value[0]).removeClass('hidden');
                        input.addClass('border-red-500 dark:border-red-500');
                        
                        // Shake animation
                        gsap.to(input[0], {
                            x: [-10, 10, -10, 10, 0],
                            duration: 0.4,
                            ease: 'power2.inOut'
                        });
                    });

                    errorMessageText.text('{{ __("contact.please_fill_all_required_fields") }}');
                } else {
                    errorMessageText.text(xhr.responseJSON?.message || '{{ __("contact.unexpected_error_occurred") }}');
                }
                
                errorMessage.removeClass('hidden');
                
                gsap.from(errorMessage[0], {
                    y: -20,
                    opacity: 0,
                    duration: 0.5,
                    ease: 'power2.out'
                });

                errorMessage[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
            },
            complete: function() {
                // Reset button state
                submitBtn.prop('disabled', false);
                btnLoading.addClass('hidden').removeClass('flex');
                btnText.removeClass('hidden');
            }
        });
    });
});
</script>
@endpush
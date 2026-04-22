
@extends('frontend.layouts.app')

@push('css')
<style>
    @keyframes gradient-shift {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
    
    .animate-gradient {
        background-size: 200% 200%;
        animation: gradient-shift 8s ease infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }

    .animate-float {
        animation: float 3s ease-in-out infinite;
    }

    @keyframes sparkle {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(1.2); }
    }

    .animate-sparkle {
        animation: sparkle 2s ease-in-out infinite;
    }

    @keyframes confetti {
        0% { transform: translateY(-100vh) rotate(0deg); opacity: 1; }
        100% { transform: translateY(100vh) rotate(360deg); opacity: 0; }
    }

    .confetti {
        position: absolute;
        width: 10px;
        height: 10px;
        animation: confetti 3s ease-in-out infinite;
    }

    @keyframes pulse-ring {
        0% { transform: scale(0.8); opacity: 1; }
        50% { transform: scale(1); opacity: 0.5; }
        100% { transform: scale(1.2); opacity: 0; }
    }

    .pulse-ring {
        animation: pulse-ring 2s ease-out infinite;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-gray-950 dark:via-slate-900 dark:to-indigo-950 relative overflow-hidden">
    
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-20 w-72 h-72 bg-purple-300/20 dark:bg-purple-600/10 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-20 right-20 w-96 h-96 bg-pink-300/20 dark:bg-pink-600/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
        <div class="absolute top-1/2 left-1/2 w-80 h-80 bg-blue-300/20 dark:bg-blue-600/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
        
        <!-- Confetti -->
        @for($i = 0; $i < 15; $i++)
        <div class="confetti" 
            style="left: {{ rand(0, 100) }}%; 
                   background: {{ ['#FF6B6B', '#4ECDC4', '#45B7D1', '#FFA07A', '#98D8C8', '#F7DC6F'][rand(0, 5)] }}; 
                   animation-delay: {{ rand(0, 3000) }}ms;
                   animation-duration: {{ rand(2000, 4000) }}ms;">
        </div>
        @endfor
    </div>

    <div class="container mx-auto px-4 py-16 relative z-10">
        <div class="max-w-5xl mx-auto">
            
            <!-- Success Card -->
            <div class="relative">
                
                <!-- Pulse Rings -->
                <div class="absolute -inset-8 bg-gradient-to-r from-purple-600/20 to-pink-600/20 rounded-full blur-2xl pulse-ring"></div>
                <div class="absolute -inset-12 bg-gradient-to-r from-blue-600/10 to-indigo-600/10 rounded-full blur-3xl pulse-ring" style="animation-delay: 0.5s;"></div>
                
                <!-- Main Success Card -->
                <div class="relative bg-white dark:bg-slate-800 rounded-[3rem] shadow-2xl overflow-hidden">
                    
                    <!-- Gradient Header with Animation -->
                    <div class="relative bg-gradient-to-br from-purple-600 via-pink-600 to-indigo-600 animate-gradient p-12 md:p-16 overflow-hidden">
                        
                        <!-- Animated Particles in Header -->
                        <div class="absolute inset-0">
                            <div class="absolute top-10 left-10 w-3 h-3 bg-white/30 rounded-full animate-ping"></div>
                            <div class="absolute top-20 right-20 w-2 h-2 bg-white/40 rounded-full animate-pulse"></div>
                            <div class="absolute bottom-16 left-1/3 w-2 h-2 bg-white/50 rounded-full animate-bounce"></div>
                        </div>

                        <!-- Success Icon Container -->
                        <div class="flex justify-center mb-8 relative z-10">
                            <div class="relative">
                                <!-- Outer Glow Rings -->
                                <div class="absolute inset-0 w-36 h-36 md:w-44 md:h-44 bg-white/20 rounded-full animate-ping"></div>
                                <div class="absolute inset-0 w-36 h-36 md:w-44 md:h-44 bg-white/10 rounded-full animate-pulse" style="animation-delay: 0.5s;"></div>
                                
                                <!-- Main Icon -->
                                <div class="relative w-32 h-32 md:w-40 md:h-40 bg-white rounded-full flex items-center justify-center shadow-2xl animate-float">
                                    <svg class="w-20 h-20 md:w-28 md:h-28 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                
                                <!-- Sparkle Effects -->
                                <div class="absolute -top-6 -right-6 text-5xl animate-sparkle">✨</div>
                                <div class="absolute -bottom-6 -left-6 text-5xl animate-sparkle" style="animation-delay: 0.5s;">🌟</div>
                                <div class="absolute top-0 left-0 text-4xl animate-sparkle" style="animation-delay: 1s;">💫</div>
                                <div class="absolute bottom-0 right-0 text-4xl animate-sparkle" style="animation-delay: 1.5s;">⭐</div>
                            </div>
                        </div>
                        
                        <!-- Title -->
                        <h1 class="text-4xl md:text-6xl font-black text-white text-center mb-6 leading-tight relative z-10">
                            🎉 অভিনন্দন! 🎉
                        </h1>
                        <p class="text-2xl md:text-3xl text-white/95 text-center font-bold mb-4 relative z-10">
                            আপনার সাবস্ক্রিপশন সফল হয়েছে!
                        </p>
                        <p class="text-lg md:text-xl text-white/80 text-center relative z-10 max-w-2xl mx-auto">
                            আমাদের সাথে যুক্ত হওয়ার জন্য আপনাকে স্বাগতম
                        </p>
                    </div>

                    <!-- Content Section -->
                    <div class="p-8 md:p-12 lg:p-16">
                        
                        <!-- Success Message Alert -->
                        @if(session('success'))
                        <div class="mb-10 relative">
                            <div class="absolute -inset-1 bg-gradient-to-r from-green-500 to-emerald-500 rounded-3xl blur opacity-20"></div>
                            <div class="relative bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border-2 border-green-400 dark:border-green-600 rounded-3xl p-8">
                                <div class="flex items-start space-x-6">
                                    <div class="flex-shrink-0">
                                        <div class="w-16 h-16 bg-green-500 rounded-2xl flex items-center justify-center shadow-lg">
                                            <svg class="w-9 h-9 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-2xl font-bold text-green-800 dark:text-green-200 mb-2">
                                            সফল হয়েছে!
                                        </h3>
                                        <p class="text-lg font-semibold text-green-700 dark:text-green-300">
                                            {{ session('success') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Thank You Message -->
                        <div class="mb-10">
                            <div class="relative">
                                <div class="absolute -inset-1 bg-gradient-to-r from-purple-500 via-pink-500 to-indigo-500 rounded-3xl blur opacity-20"></div>
                                <div class="relative bg-gradient-to-br from-purple-50 via-pink-50 to-indigo-50 dark:from-purple-900/20 dark:via-pink-900/20 dark:to-indigo-900/20 rounded-3xl p-10">
                                    <div class="text-center mb-8">
                                        <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl mb-6 shadow-xl">
                                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                            </svg>
                                        </div>
                                        <h2 class="text-3xl md:text-4xl font-black text-gray-900 dark:text-white mb-6">
                                            ✨ আপনার আগ্রহের জন্য আন্তরিক ধন্যবাদ! ✨
                                        </h2>
                                        <p class="text-xl text-gray-700 dark:text-gray-300 leading-relaxed max-w-3xl mx-auto">
                                            আমরা আপনার যাত্রায় সঙ্গী হতে পেরে অত্যন্ত আনন্দিত এবং গর্বিত। শীঘ্রই আমরা আপনার সাথে যোগাযোগ করব এবং সর্বশেষ আপডেট, বিশেষ অফার ও এক্সক্লুসিভ কন্টেন্ট শেয়ার করব।
                                        </p>
                                    </div>
                                    
                                    <!-- Feature Grid -->
                                    <div class="grid md:grid-cols-3 gap-6 mb-8">
                                        <div class="group">
                                            <div class="bg-white dark:bg-slate-700 rounded-2xl p-6 text-center shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-300">
                                                <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:rotate-12 transition-transform duration-300">
                                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                                    </svg>
                                                </div>
                                                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-2">নিয়মিত আপডেট</h3>
                                                <p class="text-sm text-gray-600 dark:text-gray-400">সর্বশেষ সংবাদ ও তথ্য পান</p>
                                            </div>
                                        </div>
                                        <div class="group">
                                            <div class="bg-white dark:bg-slate-700 rounded-2xl p-6 text-center shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-300">
                                                <div class="w-16 h-16 bg-gradient-to-br from-pink-500 to-rose-500 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:rotate-12 transition-transform duration-300">
                                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                                                    </svg>
                                                </div>
                                                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-2">বিশেষ অফার</h3>
                                                <p class="text-sm text-gray-600 dark:text-gray-400">এক্সক্লুসিভ ছাড় ও সুবিধা</p>
                                            </div>
                                        </div>
                                        <div class="group">
                                            <div class="bg-white dark:bg-slate-700 rounded-2xl p-6 text-center shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-300">
                                                <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-blue-500 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:rotate-12 transition-transform duration-300">
                                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                                    </svg>
                                                </div>
                                                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-2">প্রিমিয়াম কন্টেন্ট</h3>
                                                <p class="text-sm text-gray-600 dark:text-gray-400">বিশেষ আর্টিকেল ও রিসোর্স</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Additional Features -->
                                    <div class="grid md:grid-cols-2 gap-6">
                                        <div class="flex items-start space-x-4 bg-white/50 dark:bg-slate-800/50 rounded-2xl p-6">
                                            <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                                                <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-gray-800 dark:text-white mb-1">ইভেন্টের অগ্রাধিকার</h4>
                                                <p class="text-sm text-gray-600 dark:text-gray-400">আগাম টিকেট বুকিং সুবিধা</p>
                                            </div>
                                        </div>
                                        <div class="flex items-start space-x-4 bg-white/50 dark:bg-slate-800/50 rounded-2xl p-6">
                                            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-gray-800 dark:text-white mb-1">কমিউনিটি এক্সেস</h4>
                                                <p class="text-sm text-gray-600 dark:text-gray-400">বিশেষ গ্রুপে যোগদান করুন</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Decorative Emojis -->
                        <div class="flex justify-center gap-4 mb-10">
                            <span class="text-6xl animate-bounce">🎊</span>
                            <span class="text-6xl animate-bounce" style="animation-delay: 0.1s;">🎉</span>
                            <span class="text-6xl animate-bounce" style="animation-delay: 0.2s;">🎈</span>
                            <span class="text-6xl animate-bounce" style="animation-delay: 0.3s;">✨</span>
                            <span class="text-6xl animate-bounce" style="animation-delay: 0.4s;">🌟</span>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-6 justify-center mb-8">
                            <a href="{{ url('/') }}" 
                                class="group inline-flex items-center justify-center px-10 py-5 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white text-lg font-bold rounded-2xl shadow-2xl transform hover:scale-105 transition-all duration-300">
                                <svg class="w-6 h-6 mr-3 group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                হোম পেজে যান
                            </a>
                            <a href="{{ url('events') }}" 
                                class="group inline-flex items-center justify-center px-10 py-5 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white text-lg font-bold rounded-2xl shadow-2xl transform hover:scale-105 transition-all duration-300">
                                <svg class="w-6 h-6 mr-3 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                ইভেন্ট দেখুন
                            </a>
                        </div>

                        <!-- Social Share Section -->
                        <div class="mb-8">
                            <div class="bg-gradient-to-r from-slate-100 to-slate-200 dark:from-slate-800 dark:to-slate-700 rounded-2xl p-8 text-center">
                                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-6">
                                    বন্ধুদের সাথে শেয়ার করুন
                                </h3>
                                <div class="flex flex-wrap justify-center gap-4">
                                    <button class="w-14 h-14 bg-blue-600 hover:bg-blue-700 rounded-xl flex items-center justify-center shadow-lg transform hover:scale-110 transition-all duration-300">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                        </svg>
                                    </button>
                                    <button class="w-14 h-14 bg-sky-500 hover:bg-sky-600 rounded-xl flex items-center justify-center shadow-lg transform hover:scale-110 transition-all duration-300">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                        </svg>
                                    </button>
                                    <button class="w-14 h-14 bg-green-600 hover:bg-green-700 rounded-xl flex items-center justify-center shadow-lg transform hover:scale-110 transition-all duration-300">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                        </svg>
                                    </button>
                                    <button class="w-14 h-14 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 rounded-xl flex items-center justify-center shadow-lg transform hover:scale-110 transition-all duration-300">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.401.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.354-.629-2.758-1.379l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.607 0 11.985-5.365 11.985-11.987C23.97 5.39 18.592.026 11.985.026L12.017 0z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                <!-- Email Reminder Card -->
                <div class="mt-8 relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-3xl blur opacity-20"></div>
                    <div class="relative bg-white/80 dark:bg-slate-800/80 backdrop-blur-xl rounded-3xl p-8 text-center shadow-xl">
                        <div class="flex items-center justify-center space-x-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-lg">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="text-left">
                                <p class="text-lg font-bold text-gray-800 dark:text-white mb-1">
                                    📧 ইমেইল চেক করুন
                                </p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    আপনার ইনবক্সে নিশ্চিতকরণ বার্তা পাঠানো হয়েছে
                                </p>
                            </div>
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
document.addEventListener('DOMContentLoaded', function() {
    console.log('🎉 Subscription successful!');
    
    // Optional: Auto redirect after 10 seconds
    // setTimeout(function() {
    //     window.location.href = '{{ url("/") }}';
    // }, 10000);
});
</script>
@endpush
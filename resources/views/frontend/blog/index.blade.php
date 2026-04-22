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
   
    .glass-effect {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .dark .glass-effect {
        background: rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-gray-950 dark:via-slate-900 dark:to-indigo-950">
<section class="relative py-16 overflow-hidden">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-10 left-10 w-64 h-64 bg-gradient-to-br from-cyan-500/20 to-blue-500/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-10 right-10 w-80 h-80 bg-gradient-to-tr from-indigo-500/20 to-purple-500/20 rounded-full blur-3xl animate-pulse delay-1000"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-gradient-to-r from-blue-500/10 to-cyan-500/10 rounded-full blur-3xl"></div>
    </div>

    <!-- Content Container -->
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-4xl mx-auto space-y-6">
            <!-- Badge/Label (Optional) -->
            <div class="inline-flex items-center px-4 py-2 bg-white/10 dark:bg-white/5 backdrop-blur-xl rounded-full border border-white/20 dark:border-white/10 shadow-lg mb-4">
                <span class="text-sm font-semibold bg-gradient-to-r from-cyan-600 to-indigo-600 dark:from-cyan-400 dark:to-indigo-400 text-transparent bg-clip-text">
                    Latest Blog & Articles
                </span>
            </div>

            <!-- Main Title -->
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black mb-6 leading-tight transform hover:scale-105 transition-transform duration-300">
                <span class="bg-gradient-to-r from-cyan-600 via-blue-600 to-indigo-700 dark:from-cyan-400 dark:via-blue-400 dark:to-indigo-400 text-transparent bg-clip-text drop-shadow-lg">
                    {{ @$blog->page_name }}
                </span>
            </h1>

            <!-- Description -->
            <p class="text-lg md:text-xl text-slate-600 dark:text-slate-300 leading-relaxed max-w-3xl mx-auto font-medium">
                {{ @$blog->introduction }}
            </p>

            <!-- Decorative Dots -->
            <div class="flex items-center justify-center gap-2 pt-4">
                <span class="w-2 h-2 bg-cyan-500 rounded-full animate-bounce"></span>
                <span class="w-2 h-2 bg-blue-500 rounded-full animate-bounce delay-100"></span>
                <span class="w-2 h-2 bg-indigo-500 rounded-full animate-bounce delay-200"></span>
            </div>
        </div>
    </div>

    <!-- Bottom Gradient Line -->
    <div class="absolute bottom-0 left-0 right-0">
        <div class="h-px bg-gradient-to-r from-transparent via-blue-500/50 to-transparent"></div>
        <div class="h-20 bg-gradient-to-b from-blue-500/5 to-transparent"></div>
    </div>
</section>
    <section id="blogs" class="relative">
        <div class="container mx-auto px-4">
            @include('partial.frontend_vue_load')
        </div>
    </section>

    <!-- Modern FAQ Section -->
    @if(@$blog->faqs && is_array(json_decode(@$blog->faqs, true)))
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
                    <span class="inline-flex items-center px-6 py-3 mb-6 text-sm font-bold bg-gradient-to-r from-purple-500 via-pink-500 to-rose-500 text-white rounded-full shadow-2xl shadow-purple-500/50 backdrop-blur-xl border border-white/20">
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
                    <p class="text-xl text-slate-600 dark:text-slate-400">
                        আপনার প্রশ্নের উত্তর এখানে পাবেন
                    </p>
                </div>

                <!-- Modern FAQ Accordion -->
                <div class="space-y-6 faq-container">
                    @foreach (json_decode($blog->faqs, true) as $index => $faq)
                    <div class="faq-item group glass-effect rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden border-l-4 border-transparent hover:border-gradient-to-b hover:border-l-purple-500">
                        <button type="button" 
                            class="faq-question w-full text-left p-8 flex items-center justify-between"
                            onclick="toggleFaq({{ $index }})">
                            <div class="flex items-start space-x-5 flex-1">
                                <div class="flex-shrink-0 mt-1">
                                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 via-pink-500 to-rose-500 dark:from-purple-600 dark:via-pink-600 dark:to-rose-600 rounded-2xl flex items-center justify-center shadow-lg shadow-purple-500/50 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                        <span class="text-white font-bold text-xl">{{ $index + 1 }}</span>
                                    </div>
                                </div>
                                <h3 class="text-xl lg:text-2xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 dark:from-white dark:to-slate-300 bg-clip-text text-transparent pr-8 leading-tight group-hover:from-purple-600 group-hover:to-pink-600 transition-all duration-300">
                                    {{ $faq['question'] ?? '' }}
                                </h3>
                            </div>
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-gradient-to-br from-purple-100 to-pink-100 dark:from-purple-900/40 dark:to-pink-900/40 rounded-xl flex items-center justify-center group-hover:scale-110 transition-all duration-300">
                                    <svg class="faq-icon w-6 h-6 text-purple-600 dark:text-purple-400 transform transition-transform duration-300" 
                                        fill="none" 
                                        stroke="currentColor" 
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                        </button>
                        <div class="faq-answer max-h-0 overflow-hidden transition-all duration-500">
                            <div class="p-8 pt-0 pl-24 lg:pl-28">
                                <div class="text-slate-600 dark:text-slate-300 leading-relaxed text-lg prose dark:prose-invert max-w-none prose-headings:text-slate-800 dark:prose-headings:text-white prose-a:text-purple-600 dark:prose-a:text-purple-400 prose-strong:text-slate-900 dark:prose-strong:text-white">
                                    {!! $faq['answer'] ?? '' !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Modern Contact CTA -->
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
                                আপনার প্রশ্নের উত্তর পাননি?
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
        </div>
    </section>
    @endif
</div>

@endsection

@push('js')
<script>

function toggleFaq(index) {
    const faqItems = document.querySelectorAll('.faq-item');
    const currentItem = faqItems[index];
    const isActive = currentItem.classList.contains('active');
    faqItems.forEach((item, i) => {
        if (i !== index) {
            item.classList.remove('active');
        }
    });
   
    if (!isActive) {
        currentItem.classList.add('active');
        setTimeout(() => {
        }, 100);
    } else {
        currentItem.classList.remove('active');
    }
}


document.addEventListener('DOMContentLoaded', function() {
    const firstFaq = document.querySelector('.faq-item');
    if (firstFaq) {
        setTimeout(() => toggleFaq(0), 500);
    }
});
</script>
@endpush



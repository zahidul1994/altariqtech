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
                    {{ @$page->page_name }}
                </span>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-black text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600 dark:from-blue-400 dark:to-purple-400 mb-6 leading-tight">
                    {{ @$page->meta_title }}
                </h1>
                <p class="text-xl text-gray-600 dark:text-gray-300 leading-relaxed">
                   {{ @$page->introduction }}
                </p>
            </div>
        </div>
    </section>

    <!-- Content Details Section -->
    @if(@$page->description)
    <section class="py-20 relative z-10">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl rounded-3xl shadow-2xl p-8 lg:p-12 border border-gray-100 dark:border-gray-700/50 content-section">
                    <div class="prose prose-lg dark:prose-invert max-w-none">
                        <div class="text-gray-700 dark:text-gray-300 leading-relaxed ck-content">
                            {!! @$page->description !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- FAQ Section -->
    @if(@$page->faqs && is_array(json_decode(@$page->faqs, true)))
    <section class="py-20 relative z-10">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <!-- Section Header -->
                <div class="text-center mb-16">
                    <span class="inline-block px-6 py-2.5 mb-6 text-sm font-bold text-purple-600 bg-gradient-to-r from-purple-100 to-pink-100 dark:from-purple-900/40 dark:to-pink-900/40 dark:text-purple-300 rounded-full backdrop-blur-sm border border-purple-200/50 dark:border-purple-700/50 shadow-lg">
                        প্রশ্ন ও উত্তর
                    </span>
                    <h2 class="text-4xl md:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600 dark:from-purple-400 dark:to-pink-400 mb-4">
                        সাধারণ জিজ্ঞাসা
                    </h2>
                    <p class="text-lg text-gray-600 dark:text-gray-400">
                        আপনার প্রশ্নের উত্তর এখানে পাবেন
                    </p>
                </div>

                <!-- FAQ Accordion -->
                <div class="space-y-4 faq-container">
                    @foreach (json_decode($page->faqs, true) as $index => $faq)
                    <div class="faq-item bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700/50 overflow-hidden transition-all duration-300 hover:shadow-2xl">
                        <button type="button" 
                            class="faq-question w-full text-left p-6 lg:p-8 flex items-center justify-between group"
                            onclick="toggleFaq({{ $index }})">
                            <div class="flex items-start space-x-4 flex-1">
                                <div class="flex-shrink-0 mt-1">
                                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 dark:from-purple-600 dark:to-pink-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                                        <span class="text-white font-bold text-lg">{{ $index + 1 }}</span>
                                    </div>
                                </div>
                                <h3 class="text-lg lg:text-xl font-bold text-gray-900 dark:text-white pr-8 leading-tight">
                                    {{ $faq['question'] ?? '' }}
                                </h3>
                            </div>
                            <div class="flex-shrink-0">
                                <svg class="faq-icon w-6 h-6 text-purple-600 dark:text-purple-400 transform transition-transform duration-300" 
                                    fill="none" 
                                    stroke="currentColor" 
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </button>
                        <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300">
                            <div class="p-6 lg:p-8 pt-0 pl-20 lg:pl-24">
                                <div class="text-gray-600 dark:text-gray-300 leading-relaxed prose dark:prose-invert max-w-none">
                                    {!! $faq['answer'] ?? '' !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Contact CTA -->
                <div class="mt-16 text-center">
                    <div class="bg-gradient-to-br from-purple-600 via-pink-600 to-blue-600 dark:from-purple-700 dark:via-pink-700 dark:to-blue-700 rounded-2xl shadow-2xl p-8 lg:p-10 relative overflow-hidden">
                        <div class="absolute inset-0 bg-white/10 backdrop-blur-sm"></div>
                        <div class="relative z-10">
                            <h3 class="text-2xl lg:text-3xl font-bold text-white mb-3">
                                আপনার প্রশ্নের উত্তর পাননি?
                            </h3>
                            <p class="text-white/90 mb-6 text-lg">
                                আমাদের সাথে যোগাযোগ করুন, আমরা সাহায্য করতে প্রস্তুত
                            </p>
                            <a href="{{ url('page/contact-us') }}" 
                                class="inline-flex items-center px-8 py-4 bg-white hover:bg-gray-50 text-purple-600 font-bold rounded-xl shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 group">
                                <svg class="w-5 h-5 mr-3 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                                যোগাযোগ করুন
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

    // Content Section Animation
    if (document.querySelector('.content-section')) {
        gsap.from('.content-section', {
            y: 50,
            opacity: 0,
            duration: 0.8,
            ease: 'power3.out',
            delay: 0.6,
            scrollTrigger: {
                trigger: '.content-section',
                start: 'top 80%',
                toggleActions: 'play none none none'
            }
        });
    }


});

// FAQ Toggle Function
function toggleFaq(index) {
    const faqItems = document.querySelectorAll('.faq-item');
    const currentItem = faqItems[index];
    const isActive = currentItem.classList.contains('active');
    
    // Close all FAQs
    faqItems.forEach(item => {
        item.classList.remove('active');
    });
    
    // Open current FAQ if it wasn't active
    if (!isActive) {
        currentItem.classList.add('active');
        
        // Animate answer appearance
        const answer = currentItem.querySelector('.faq-answer');
        gsap.from(answer.querySelector('div'), {
            y: -20,
            opacity: 0,
            duration: 0.4,
            ease: 'power2.out'
        });
    }
}
</script>
@endpush
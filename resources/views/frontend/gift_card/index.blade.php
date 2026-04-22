@extends('frontend.layouts.app')

@push('css')
<style>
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

  
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-gray-950 dark:via-slate-900 dark:to-indigo-950">
    <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/10 via-blue-500/10 to-indigo-600/10 dark:from-cyan-500/20 dark:via-blue-500/20 dark:to-indigo-600/20 animate-gradient"></div>
            <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-pink-500/20 to-purple-600/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-gradient-to-tr from-blue-500/20 to-cyan-500/20 rounded-full blur-3xl"></div>
        </div>

    <!-- Hero Section -->
    <section class="relative py-24 overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/10 via-blue-500/10 to-indigo-600/10 dark:from-cyan-500/20 dark:via-blue-500/20 dark:to-indigo-600/20 animate-gradient"></div>
            <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-pink-500/20 to-purple-600/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-gradient-to-tr from-blue-500/20 to-cyan-500/20 rounded-full blur-3xl"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center max-w-4xl mx-auto">
               <h1 class="text-5xl md:text-6xl lg:text-7xl font-black mb-6 leading-tight">
                    <span class="bg-gradient-to-r from-cyan-600 via-blue-600 to-indigo-700 dark:from-cyan-400 dark:via-blue-400 dark:to-indigo-400 text-transparent bg-clip-text animate-gradient">
                        আমাদের গিফট কার্ড
                    </span>
                </h1>

                <p class="text-xl md:text-2xl text-slate-600 dark:text-slate-300 leading-relaxed">
                   {{ $giftCard->introduction }}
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


    <!-- FAQ Section -->
    @if(@$giftCard->faqs && is_array(json_decode(@$giftCard->faqs, true)))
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
                    @foreach (json_decode($giftCard->faqs, true) as $index => $faq)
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
                                আপনার কি সাহায্য প্রয়োজন ?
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
    const description = encodeURIComponent('{{ $service->introduction ?? "Check out this service!" }}');
    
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
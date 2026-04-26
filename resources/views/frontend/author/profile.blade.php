@extends('frontend.layouts.app')

@push('css')
<style>
    .profile-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        position: relative;
        overflow: hidden;
    }
    
    .profile-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
        opacity: 0.3;
    }
    
    .profile-card {
        transform: translateY(-80px);
    }
    
    .stat-card {
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .content-tab {
        border-bottom: 3px solid transparent;
        transition: all 0.3s ease;
    }
    
    .content-tab.active {
        border-bottom-color: #667eea;
        color: #667eea;
    }
    
    .social-btn {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s ease;
    }
    
    .social-btn:hover {
        transform: scale(1.1);
    }
    
    .share-btn {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    
    .share-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-in {
        animation: fadeInUp 0.6s ease-out forwards;
    }
    
    .blog-card {
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
    }
    
    .blog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border-color: #667eea;
    }
    
    .badge-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .social-section {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }
    
    .social-link-card {
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    
    .social-link-card:hover {
        transform: translateY(-5px);
        border-color: currentColor;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Hero Section -->
    <section class="profile-hero py-20 relative">
        <div class="container mx-auto px-4">
            <div class="text-center text-white relative z-10">
                <div class="inline-block mb-4">
                    <span class="px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-semibold">
                        ✨ কন্টেন্ট ক্রিয়েটর ও লেখক
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Profile Card -->
    <section class="container mx-auto px-4">
        <div class="profile-card max-w-6xl mx-auto">
            <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12">
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <!-- Profile Image -->
                    <div class="flex-shrink-0">
                        <div class="relative">
                            <img src="{{ Storage::url(@$author->image) }}" 
                                 alt="{{ @$author->name }}" 
                                 class="w-40 h-40 md:w-48 md:h-48 rounded-full object-cover border-8 border-white shadow-xl">
                            <div class="absolute bottom-2 right-2 w-6 h-6 bg-green-500 rounded-full border-4 border-white"></div>
                        </div>
                    </div>

                    <!-- Profile Info -->
                    <div class="flex-1 text-center md:text-left">
                        <h1 class="text-4xl md:text-5xl font-black text-gray-900 mb-2">
                            {{ @$author->name }}
                        </h1>
                        <p class="text-xl text-gray-600 mb-4">
                            {{ @$author->profile->position ?? 'লেখক ও ব্লগার' }}
                        </p>
                        
                        @if(@$author->profile->description)
                        <p class="text-gray-700 leading-relaxed mb-6 max-w-2xl mx-auto md:mx-0 ck-content">
                            {!! @$author->profile->description !!}
                        </p>
                        @endif

                        <!-- Social Links -->
                        <div class="flex gap-3 justify-center md:justify-start flex-wrap mb-4">
                             @if(@$author->phone && @$author->hide_numnber==1)
                            <a href="tel:{{ @$author->phone }}" 
                               class="social-btn bg-green-600 text-white hover:bg-green-700"
                               title="ফোন">
                                <i class="fas fa-phone"></i>
                            </a>
                            @endif
                            
                            @if(@$author->profile->facebook_link)
                            <a href="{{ @$author->profile->facebook_link }}" target="_blank" 
                               class="social-btn bg-blue-600 text-white hover:bg-blue-700"
                               title="ফেসবুক">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            @endif
                            
                            @if(@$author->profile->linkedin_link)
                            <a href="{{ @$author->profile->linkedin_link }}" target="_blank" 
                               class="social-btn bg-blue-500 text-white hover:bg-blue-600"
                               title="লিংকডইন">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            @endif
                            
                            @if(@$author->profile->youtube_link)
                            <a href="{{ @$author->profile->youtube_link }}" target="_blank" 
                               class="social-btn bg-red-600 text-white hover:bg-red-700"
                               title="ইউটিউব">
                                <i class="fab fa-youtube"></i>
                            </a>
                            @endif
                            
                            @if(@$author->profile->developer_link_link)
                            <a href="{{ @$author->profile->developer_link_link }}" target="_blank" 
                               class="social-btn bg-gray-800 text-white hover:bg-gray-900"
                               title="গিটহাব">
                                <i class="fab fa-developer_link"></i>
                            </a>
                            @endif
                            
                            @if(@$author->profile->whatsapp_number_link)
                            <a href="{{ @$author->profile->whatsapp_number_link }}" target="_blank" 
                               class="social-btn bg-green-600 text-white hover:bg-green-700"
                               title="আপওয়ার্ক">
                                <i class="fab fa-whatsapp_number"></i>
                            </a>
                            @endif
                            
                            @if(@$author->email)
                            <a href="mailto:{{ @$author->email }}" 
                               class="social-btn bg-purple-600 text-white hover:bg-purple-700"
                               title="ইমেইল">
                                <i class="fas fa-envelope"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-12 pt-8 border-t border-gray-200">
                    <div class="stat-card text-center p-6 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl">
                        <div class="text-3xl font-black text-indigo-600 mb-2">
                            {{Helper::bnNumber($totalBlogs ?? 0) }}
                        </div>
                        <div class="text-sm text-gray-600 font-semibold">মোট ব্লগ</div>
                    </div>
                    
                    <div class="stat-card text-center p-6 bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl">
                        <div class="text-3xl font-black text-purple-600 mb-2">
                            {{Helper::bnNumber($totalNews ?? 0) }}
                        </div>
                        <div class="text-sm text-gray-600 font-semibold">সংবাদ নিবন্ধ</div>
                    </div>
                    
                    <div class="stat-card text-center p-6 bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl">
                        <div class="text-3xl font-black text-green-600 mb-2">
                            {{Helper::bnNumber($totalComments ?? 0) }}
                        </div>
                        <div class="text-sm text-gray-600 font-semibold">মন্তব্য</div>
                    </div>
                    
                    <div class="stat-card text-center p-6 bg-gradient-to-br from-orange-50 to-red-50 rounded-2xl">
                        <div class="text-3xl font-black text-orange-600 mb-2">
                            {{Helper::bnNumber($totalViews ?? 0) }}
                        </div>
                        <div class="text-sm text-gray-600 font-semibold">মোট ভিউ</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    

    <!-- Vue Component Section -->
    <section id="author" class="relative">
        <div class="container mx-auto px-4">
            @include('partial.frontend_vue_load')
        </div>
    </section>

    <!-- Share Profile Section (Footer) -->
    <section class="social-section py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h3 class="text-2xl md:text-3xl font-black text-gray-900 mb-4">
                 শেয়ার করুন
                </h3>
                <p class="text-gray-600 mb-8">
                    {{ @$author->name }}-এর অসাধারণ কন্টেন্ট অন্যদের সাথে শেয়ার করুন
                </p>
                
                <div class="flex gap-4 justify-center flex-wrap">
                    <!-- Facebook Share -->
                    <button onclick="shareOnFacebook()" 
                            class="share-btn bg-blue-600 text-white hover:bg-blue-700"
                            title="ফেসবুকে শেয়ার করুন">
                        <i class="fab fa-facebook-f text-xl"></i>
                    </button>
                    
                    <!-- Twitter Share -->
                    <button onclick="shareOnTwitter()" 
                            class="share-btn bg-black text-white hover:bg-gray-800"
                            title="টুইটারে শেয়ার করুন">
                        <i class="fab fa-x-twitter text-xl"></i>
                    </button>
                    
                    <!-- LinkedIn Share -->
                    <button onclick="shareOnLinkedIn()" 
                            class="share-btn bg-blue-700 text-white hover:bg-blue-800"
                            title="লিংকডইনে শেয়ার করুন">
                        <i class="fab fa-linkedin-in text-xl"></i>
                    </button>
                    
                    <!-- WhatsApp Share -->
                    <button onclick="shareOnWhatsApp()" 
                            class="share-btn bg-green-500 text-white hover:bg-green-600"
                            title="হোয়াটসঅ্যাপে শেয়ার করুন">
                        <i class="fab fa-whatsapp text-xl"></i>
                    </button>
                    
                    <!-- Telegram Share -->
                    <button onclick="shareOnTelegram()" 
                            class="share-btn bg-blue-500 text-white hover:bg-blue-600"
                            title="টেলিগ্রামে শেয়ার করুন">
                        <i class="fab fa-telegram-plane text-xl"></i>
                    </button>
                    
                    <!-- Copy Link -->
                    <button onclick="copyProfileLink()" 
                            class="share-btn bg-gray-700 text-white hover:bg-gray-800"
                            title="লিংক কপি করুন"
                            id="copyLinkBtn">
                        <i class="fas fa-link text-xl"></i>
                    </button>
                </div>
                
                <!-- Copy Success Message -->
                <div id="copySuccess" class="hidden mt-4">
                    <span class="inline-block px-4 py-2 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                        <i class="fas fa-check mr-2"></i>লিংক কপি হয়েছে!
                    </span>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('js')
<script>
const profileUrl = "{{ url()->current() }}";
const profileTitle = "{{ @$author->name }} - {{ @$author->profile->position ?? 'লেখক প্রোফাইল' }}";
const profileDescription = "{{ @$author->information ? Str::limit(@$author->information, 100) : 'এই অসাধারণ লেখকের প্রোফাইল দেখুন' }}";

// Social Share Functions
function shareOnFacebook() {
    const url = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(profileUrl)}`;
    window.open(url, '_blank', 'width=600,height=400');
}

function shareOnTwitter() {
    const url = `https://twitter.com/intent/tweet?url=${encodeURIComponent(profileUrl)}&text=${encodeURIComponent(profileTitle)}`;
    window.open(url, '_blank', 'width=600,height=400');
}

function shareOnLinkedIn() {
    const url = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(profileUrl)}`;
    window.open(url, '_blank', 'width=600,height=400');
}

function shareOnWhatsApp() {
    const url = `https://wa.me/?text=${encodeURIComponent(profileTitle + ' ' + profileUrl)}`;
    window.open(url, '_blank');
}

function shareOnTelegram() {
    const url = `https://t.me/share/url?url=${encodeURIComponent(profileUrl)}&text=${encodeURIComponent(profileTitle)}`;
    window.open(url, '_blank');
}

function copyProfileLink() {
    navigator.clipboard.writeText(profileUrl).then(() => {
        const successMsg = document.getElementById('copySuccess');
        const copyBtn = document.getElementById('copyLinkBtn');
        
        // Show success message
        successMsg.classList.remove('hidden');
        copyBtn.innerHTML = '<i class="fas fa-check text-xl"></i>';
        copyBtn.classList.add('bg-green-600');
        copyBtn.classList.remove('bg-gray-700');
        
        // Reset after 2 seconds
        setTimeout(() => {
            successMsg.classList.add('hidden');
            copyBtn.innerHTML = '<i class="fas fa-link text-xl"></i>';
            copyBtn.classList.remove('bg-green-600');
            copyBtn.classList.add('bg-gray-700');
        }, 2000);
    }).catch(err => {
        console.error('Failed to copy:', err);
        alert('লিংক কপি করতে ব্যর্থ হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।');
    });
}
</script>
@endpush
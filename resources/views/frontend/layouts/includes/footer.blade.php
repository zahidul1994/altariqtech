<footer class="bg-gray-900 text-white py-16 px-4">
    <div class="container mx-auto max-w-6xl">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
            <div class="md:col-span-2">
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-8 h-8 bg-gradient-to-br from-white-600 to-purple-600 rounded-lg flex items-center justify-center">
                      <img src="{{ Storage::url(@Helper::setting()->favicon) }}" alt="{{@Helper::setting()->website_name}}" class="text-white text-sm">
                    </div>
                    <span class="text-xl font-bold">{{@Helper::setting()->website_name}}</span>
                </div>
                <p class="text-gray-400 mb-6">
                    {{ @Helper::setting()->footer_information }}
                </p>
                <div class="flex space-x-4">
                    <a href="{{@Helper::setting()->facebook}}" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-colors">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="{{@Helper::setting()->linkedin}}" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-colors">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="{{@Helper::setting()->twitter}}" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-colors">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="{{@Helper::setting()->youtube}}" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-colors">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="{{@Helper::setting()->instagram}}" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-colors">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="{{@Helper::setting()->github}}" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-colors">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="{{@Helper::setting()->upwork}}" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-colors">
                        <i class="fab fa-upwork"></i>
                    </a>
                </div>
            </div>
            <div>
                <h3 class="font-bold mb-4">আপনার জ্ঞাতার্থে</h3>
                <ul class="space-y-3">
                    <li><a href="{{url('blogs')}}" class="text-gray-400 hover:text-white transition-colors">ব্লগ</a></li>
                    <li><a href="{{url('news')}}" class="text-gray-400 hover:text-white transition-colors">সংবাদ</a></li>
                    <li><a href="{{url('gift-cards')}}" class="text-gray-400 hover:text-white transition-colors">গিফট কার্ড</a></li>
                    <li><a href="{{url('tools')}}" class="text-gray-400 hover:text-white transition-colors">টুলস</a></li>
                    <li><a href="{{url('medicines')}}" class="text-gray-400 hover:text-white transition-colors">মেডিসিন</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-bold mb-4">আমাদের সম্পর্কে</h3>
                <ul class="space-y-3">

                    <li><a href="{{url('page/about-us')}}" class="text-gray-400 hover:text-white transition-colors">আমাদের সম্পর্কে</a></li>
                    <li><a href="{{url('page/privacy-policy')}}" class="text-gray-400 hover:text-white transition-colors">গোপনীয়তা নীতি</a></li>
                    <li><a href="{{url('page/terms-and-condition')}}" class="text-gray-400 hover:text-white transition-colors">শর্তাবলী এবং নিয়মাবলী</a></li>
                    <li><a href="{{url('page/contact-us')}}" class="text-gray-400 hover:text-white transition-colors">যোগাযোগ</a></li>
                    <li><a href="{{url('page/advertisement-on-sohibd')}}" class="text-gray-400 hover:text-white transition-colors">বিজ্ঞাপন</a></li>
                </ul>
            </div>
        </div>
        <div class="pt-8 border-t border-gray-800 text-center text-gray-400">
            <p>&copy;  {{ date('Y') }} {{@Helper::setting()->website_name}}. সর্বস্বত্ব সংরক্ষিত.</p>
        </div>
    </div>
</footer>

<!-- Scroll to Top Button -->
<button
    id="scrollToTop"
    title="Back to top"
    aria-label="Scroll to top"
    class="fixed bottom-8 right-8 z-50 rounded-full bg-gradient-to-br from-blue-600 to-purple-600 text-white shadow-lg hover:shadow-purple-500/40"
    style="width:48px; height:48px; opacity:0; transform:translateY(20px); pointer-events:none; transition:opacity 0.3s ease, transform 0.3s ease; display:grid; place-items:center;"
>
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="display:block; margin:auto;">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
    </svg>
</button>

<script>
(function () {
    var btn = document.getElementById('scrollToTop');
    if (!btn) return;

    window.addEventListener('scroll', function () {
        if (window.scrollY > 300) {
            btn.style.opacity = '1';
            btn.style.transform = 'translateY(0)';
            btn.style.pointerEvents = 'auto';
        } else {
            btn.style.opacity = '0';
            btn.style.transform = 'translateY(20px)';
            btn.style.pointerEvents = 'none';
        }
    }, { passive: true });

    btn.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
})();
</script>

<!-- ══ Floating WhatsApp Button (global) ══ -->
<style>
    #wa-float {
        position: fixed;
        bottom: 90px;
        right: 20px;
        z-index: 9999;
        display: flex;
        flex-direction: row-reverse;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        animation: waSlideIn 0.7s cubic-bezier(0.34, 1.56, 0.64, 1) 1s both;
    }
    @keyframes waSlideIn {
        from { transform: translateY(80px); opacity: 0; }
        to   { transform: translateY(0);    opacity: 1; }
    }

    /* Icon circle */
    #wa-float .wa-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #25d366;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 24px rgba(37, 211, 102, 0.5);
        flex-shrink: 0;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    #wa-float:hover .wa-icon {
        transform: scale(1.1);
        box-shadow: 0 8px 32px rgba(37, 211, 102, 0.7);
    }

    /* Pulse ring */
    #wa-float .wa-pulse {
        position: absolute;
        inset: 0;
        border-radius: 50%;
        background: rgba(37, 211, 102, 0.3);
        animation: waPulse 2.2s ease-out infinite;
    }
    @keyframes waPulse {
        0%   { transform: scale(1);   opacity: 0.8; }
        70%  { transform: scale(1.75); opacity: 0;  }
        100% { transform: scale(1.75); opacity: 0;  }
    }

    /* Expandable label */
    #wa-float .wa-label {
        max-width: 0;
        overflow: hidden;
        white-space: nowrap;
        opacity: 0;
        background: #25d366;
        color: #fff;
        font-weight: 700;
        font-size: 0.85rem;
        border-radius: 999px;
        padding: 0;
        transition: max-width 0.4s ease, opacity 0.3s ease, padding 0.3s ease;
        box-shadow: 0 4px 14px rgba(37, 211, 102, 0.4);
    }
    #wa-float:hover .wa-label {
        max-width: 160px;
        opacity: 1;
        padding: 8px 16px;
    }
</style>

<a
    id="wa-float"
    href="{{ @Helper::setting()->whatsapp ?? 'https://wa.me/' }}"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Chat with us on WhatsApp"
    title="Let's Talk on WhatsApp"
>
    {{-- Hover label --}}
    <span class="wa-label">Let's Talk 💬</span>

    {{-- Icon + pulse --}}
    <span class="relative inline-flex">
        <span class="wa-pulse"></span>
        <span class="wa-icon">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="white" xmlns="http://www.w3.org/2000/svg">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                <path d="M12.004 2.003C6.465 2.003 2 6.468 2 12.007c0 1.76.455 3.442 1.243 4.914L2 22l5.236-1.208A9.978 9.978 0 0012.004 22c5.539 0 10.004-4.465 10.004-10.003S17.543 2.003 12.004 2.003zm0 18.33a8.297 8.297 0 01-4.232-1.158l-.303-.18-3.106.816.83-3.037-.197-.312A8.3 8.3 0 013.7 12.007c0-4.584 3.72-8.307 8.304-8.307 4.582 0 8.303 3.723 8.303 8.307 0 4.586-3.721 8.326-8.303 8.326z"/>
            </svg>
        </span>
    </span>
</a>

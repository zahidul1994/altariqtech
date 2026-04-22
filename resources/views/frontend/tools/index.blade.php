@extends('frontend.layouts.app')
@push('css')
<style>
    .faq-item.active .faq-answer {
        max-height: 1000px;
        padding-top: 1rem;
    }
    .faq-item .faq-icon {
        transform: rotate(0deg);
        transition: transform 0.3s ease;
    }
    .faq-item.active .faq-icon {
        transform: rotate(180deg);
    }
    .glass-effect {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.4);
    }
    .dark .glass-effect {
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.5s ease, padding-top 0.3s ease;
    }
    @keyframes gradient-shift {
        0%, 100% { background-position: 0% 50%; }
        50%       { background-position: 100% 50%; }
    }
    .animate-gradient {
        background-size: 200% 200%;
        animation: gradient-shift 6s ease infinite;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-gray-950 dark:via-slate-900 dark:to-indigo-950">

    {{-- ── Hero Section ── --}}
    <section class="relative py-20 overflow-hidden">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-10 left-10 w-72 h-72 bg-cyan-500/20 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-10 right-10 w-80 h-80 bg-indigo-500/20 rounded-full blur-3xl animate-pulse" style="animation-delay:1s"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center max-w-4xl mx-auto space-y-6">

                <div class="inline-flex items-center gap-2 px-5 py-2.5 bg-white/20 dark:bg-white/5 backdrop-blur-xl rounded-full border border-white/30 dark:border-white/10 shadow-lg">
                    <span class="w-2 h-2 bg-cyan-500 rounded-full animate-pulse"></span>
                    <span class="text-sm font-bold bg-gradient-to-r from-cyan-600 to-indigo-600 dark:from-cyan-400 dark:to-indigo-400 text-transparent bg-clip-text">
                        Latest Tools & Updates
                    </span>
                </div>

                <h1 class="text-5xl md:text-6xl lg:text-7xl font-black leading-tight">
                    <span class="bg-gradient-to-r from-cyan-600 via-blue-600 to-indigo-700 dark:from-cyan-400 dark:via-blue-400 dark:to-indigo-400 text-transparent bg-clip-text">
                        {{ @$tools->page_name }}
                    </span>
                </h1>

                <p class="text-lg md:text-xl text-slate-600 dark:text-slate-300 leading-relaxed max-w-3xl mx-auto">
                    {{ @$tools->introduction }}
                </p>

                <div class="flex items-center justify-center gap-2 pt-2">
                    <span class="w-2 h-2 bg-cyan-500 rounded-full animate-bounce"></span>
                    <span class="w-2 h-2 bg-blue-500 rounded-full animate-bounce" style="animation-delay:.1s"></span>
                    <span class="w-2 h-2 bg-indigo-500 rounded-full animate-bounce" style="animation-delay:.2s"></span>
                </div>

            </div>
        </div>

        <div class="absolute bottom-0 left-0 right-0">
            <div class="h-px bg-gradient-to-r from-transparent via-blue-500/40 to-transparent"></div>
            <div class="h-16 bg-gradient-to-b from-blue-500/5 to-transparent"></div>
        </div>
    </section>

    {{-- ── Tools Vue Component ── --}}
    <section class="relative py-4">
        <div class="container mx-auto px-4">
            @include('partial.frontend_vue_load')
        </div>
    </section>

    {{-- ── FAQ Section ── --}}
    @if(@$tools->faqs && is_array(json_decode(@$tools->faqs, true)))
    <section class="py-24 relative">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-1/4 right-0 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-1/4 left-0 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto">

                {{-- FAQ Header --}}
                <div class="text-center mb-16">
                    <span class="inline-flex items-center gap-2 px-6 py-3 mb-6 text-sm font-bold bg-gradient-to-r from-purple-500 via-pink-500 to-rose-500 text-white rounded-full shadow-xl shadow-purple-500/30">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        প্রশ্ন ও উত্তর
                    </span>

                    <h2 class="text-5xl md:text-6xl font-black mb-4">
                        <span class="bg-gradient-to-r from-purple-600 via-pink-600 to-rose-600 dark:from-purple-400 dark:via-pink-400 dark:to-rose-400 text-transparent bg-clip-text">
                            সাধারণ জিজ্ঞাসা
                        </span>
                    </h2>
                    <p class="text-lg text-slate-500 dark:text-slate-400">
                        আপনার প্রশ্নের উত্তর এখানে পাবেন
                    </p>
                </div>

                {{-- FAQ Items --}}
                <div class="space-y-4 faq-container">
                    @foreach (json_decode($tools->faqs, true) as $index => $faq)
                    <div class="faq-item group glass-effect rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden border-l-4 border-transparent hover:border-purple-500">

                        <button type="button"
                            class="faq-question w-full text-left px-7 py-6 flex items-center justify-between gap-4"
                            onclick="toggleFaq({{ $index }})">

                            <div class="flex items-center gap-5 flex-1">
                                <div class="shrink-0 w-11 h-11 bg-gradient-to-br from-purple-500 via-pink-500 to-rose-500 rounded-xl flex items-center justify-center shadow-lg shadow-purple-500/30 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                    <span class="text-white font-black text-sm">{{ $index + 1 }}</span>
                                </div>
                                <h3 class="text-lg lg:text-xl font-bold text-slate-800 dark:text-white group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors duration-300 pr-4 leading-snug">
                                    {{ $faq['question'] ?? '' }}
                                </h3>
                            </div>

                            <div class="shrink-0 w-9 h-9 bg-purple-50 dark:bg-purple-900/30 rounded-xl flex items-center justify-center group-hover:bg-purple-100 dark:group-hover:bg-purple-900/60 transition-colors duration-300">
                                <svg class="faq-icon w-5 h-5 text-purple-600 dark:text-purple-400"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </button>

                        <div class="faq-answer">
                            <div class="px-7 pb-7 pl-24 lg:pl-28">
                                <div class="h-px bg-gradient-to-r from-purple-200 via-pink-200 to-transparent dark:from-purple-800 dark:via-pink-900 mb-5"></div>
                                <div class="text-slate-600 dark:text-slate-300 leading-relaxed text-base prose dark:prose-invert max-w-none prose-a:text-purple-600 dark:prose-a:text-purple-400 prose-strong:text-slate-900 dark:prose-strong:text-white">
                                    {!! $faq['answer'] ?? '' !!}
                                </div>
                            </div>
                        </div>

                    </div>
                    @endforeach
                </div>

                {{-- Contact CTA --}}
                <div class="mt-16">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl">
                        <div class="absolute inset-0 bg-gradient-to-br from-purple-600 via-pink-600 to-rose-600 animate-gradient"></div>
                        <div class="absolute inset-0 opacity-10"
                            style="background-image:url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9ImdyaWQiIHdpZHRoPSI2MCIgaGVpZ2h0PSI2MCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTSA2MCAwIEwgMCAwIDAgNjAiIGZpbGw9Im5vbmUiIHN0cm9rZT0id2hpdGUiIHN0cm9rZS13aWR0aD0iMSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0idXJsKCNncmlkKSIvPjwvc3ZnPg==')">
                        </div>

                        <div class="relative z-10 p-12 lg:p-16 text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 backdrop-blur-xl rounded-2xl mb-6 shadow-xl">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                            </div>
                            <h3 class="text-3xl lg:text-4xl font-black text-white mb-3">
                                আপনার প্রশ্নের উত্তর পাননি?
                            </h3>
                            <p class="text-white/80 text-lg mb-8 max-w-xl mx-auto">
                                আমাদের সাথে যোগাযোগ করুন, আমরা সাহায্য করতে প্রস্তুত
                            </p>
                            <a href="{{ url('page/contact-us') }}"
                                class="inline-flex items-center gap-3 px-10 py-4 bg-white hover:bg-slate-50 text-purple-600 font-bold rounded-2xl shadow-2xl hover:shadow-white/20 hover:-translate-y-1 hover:scale-105 transition-all duration-300 group">
                                <svg class="w-5 h-5 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                                <span class="text-lg">যোগাযোগ করুন</span>
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
    const items = document.querySelectorAll('.faq-item');
    const current = items[index];
    const isActive = current.classList.contains('active');
    items.forEach((item, i) => { if (i !== index) item.classList.remove('active'); });
    isActive ? current.classList.remove('active') : current.classList.add('active');
}
document.addEventListener('DOMContentLoaded', function () {
    const first = document.querySelector('.faq-item');
    if (first) setTimeout(() => toggleFaq(0), 400);
});
</script>
@endpush



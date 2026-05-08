@extends('frontend.layouts.app')

@push('css')
<style>
    .gradient-text {
        background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 50%, #ec4899 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .reveal { opacity: 0; transform: translateY(30px); transition: opacity 0.6s ease, transform 0.6s ease; }
    .reveal.visible { opacity: 1; transform: translateY(0); }

    .faq-answer { max-height: 0; overflow: hidden; transition: max-height 0.4s ease; }
    .faq-answer.open { max-height: 600px; }

    .order-input {
        width: 100%; border-radius: 0.75rem;
        border: 1px solid #e5e7eb; background: #f9fafb;
        padding: 0.625rem 1rem; font-size: 0.875rem;
        color: #111827; transition: border 0.2s, box-shadow 0.2s; outline: none;
    }
    .order-input:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.12); }
    .dark .order-input { background: #1f2937; border-color: #374151; color: #f9fafb; }
    .dark .order-input:focus { border-color: #818cf8; box-shadow: 0 0 0 3px rgba(99,102,241,0.2); }
</style>
@endpush

@section('content')

@php
    $servicePrices = $services->pluck('minimum_price', 'id')->toJson();
@endphp

<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-purple-50 dark:from-gray-950 dark:via-gray-900 dark:to-gray-950 pb-20">

    {{-- Hero Banner --}}
    <div class="relative w-full overflow-hidden" style="min-height:340px;">
        <img src="{{ $service->photo }}" alt="{{ $service->service_name }}" class="absolute inset-0 w-full h-full object-cover"/>
        <div class="absolute inset-0 bg-gradient-to-b from-gray-950/70 via-gray-950/60 to-gray-950"></div>
        <div class="relative z-10 flex flex-col items-center justify-center text-center px-4 py-24">
            @if($service->icon_name)
            <div class="mb-4 inline-flex items-center gap-2 px-5 py-2 rounded-full bg-white/10 border border-white/20 backdrop-blur-sm text-white text-sm font-semibold">
                <i class="{{ $service->icon_name }}"></i>
                <span>{{ $service->en_service_name ?? $service->service_name }}</span>
            </div>
            @endif
            <h1 class="text-3xl md:text-5xl font-extrabold text-white leading-tight mb-4 drop-shadow-lg max-w-3xl">
                {{ $service->service_name }}
            </h1>
            @if($service->introduction)
            <p class="text-gray-300 text-lg max-w-2xl leading-relaxed">{{ $service->introduction }}</p>
            @endif
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <div class="flex items-center gap-2 bg-white/10 border border-white/15 backdrop-blur-sm rounded-full px-4 py-2 text-white text-sm">
                    <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="font-bold text-green-300" id="hero_min_price">{{ number_format($service->minimum_price) }}</span>
                    <span class="text-white/70">{{ __('service.starting_from') }}</span>
                </div>
                <div class="flex items-center gap-2 bg-white/10 border border-white/15 backdrop-blur-sm rounded-full px-4 py-2 text-white text-sm">
                    <svg class="w-4 h-4 text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <span class="font-bold">{{ number_format($service->total_orders ?? 0) }}</span>
                    <span class="text-white/70">{{ __('service.orders') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto max-w-5xl px-4 -mt-6 relative z-10">

        {{-- WhatsApp CTA --}}
        @php
            $waMsg  = urlencode(__('service.wa_message', ['title' => $service->service_name]));
            $waBase = @Helper::setting()->whatsapp ?? 'https://wa.me/';
            $waLink = rtrim($waBase, '/') . '?text=' . $waMsg;
        @endphp
        <div class="mb-8 reveal rounded-2xl bg-gradient-to-r from-green-500 to-emerald-600 p-6 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-xl shadow-green-500/20">
            <div class="text-white">
                <p class="font-bold text-lg">{{ __('service.wa_cta_heading') }}</p>
                <p class="text-green-100 text-sm">{{ __('service.wa_cta_sub') }}</p>
            </div>
            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer"
               class="flex-shrink-0 inline-flex items-center gap-2 bg-white text-green-600 font-bold px-6 py-3 rounded-xl hover:bg-green-50 transition shadow">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12.004 2.003C6.465 2.003 2 6.468 2 12.007c0 1.76.455 3.442 1.243 4.914L2 22l5.236-1.208A9.978 9.978 0 0012.004 22c5.539 0 10.004-4.465 10.004-10.003S17.543 2.003 12.004 2.003zm0 18.33a8.297 8.297 0 01-4.232-1.158l-.303-.18-3.106.816.83-3.037-.197-.312A8.3 8.3 0 013.7 12.007c0-4.584 3.72-8.307 8.304-8.307 4.582 0 8.303 3.723 8.303 8.307 0 4.586-3.721 8.326-8.303 8.326z"/></svg>
                {{ __('service.wa_cta_btn') }}
            </a>
        </div>

        {{-- Order Form --}}
        <div class="mb-8 reveal rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 shadow-sm p-8">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2 flex items-center gap-2">
                <span class="inline-block w-1 h-6 rounded-full bg-gradient-to-b from-blue-500 to-indigo-600"></span>
                {{ __('service.order_heading') }}
            </h2>
            <p class="text-gray-500 dark:text-gray-400 text-sm mb-6">{{ __('service.order_sub') }}</p>

            {{-- Success Alert --}}
            @if(session('success'))
            <div class="mb-6 flex items-center gap-3 p-4 rounded-xl bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
            @endif

            {{-- Error Alert --}}
            @if(session('error'))
            <div class="mb-6 flex items-center gap-3 p-4 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('error') }}
            </div>
            @endif

            <form method="POST" action="{{ route('orderStore') }}" class="space-y-5">
                @csrf

                {{-- Service Select & Name --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                            {{ __('service.select_service') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="service_id" id="service_select" required class="order-input" onchange="updateMinPrice(this.value)">
                            <option value=" " disabled selected>{{ __('service.placeholder_select_service') }}</option>
                            @foreach($services as $srv)
                                <option value="{{ $srv->id }}" {{ old('service_id', $service->id) == $srv->id ? 'selected' : '' }}>
                                    {{ $srv->service_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('service_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                            {{ __('service.label_name') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" required placeholder="{{ __('service.placeholder_name') }}"
                            class="order-input" value="{{ auth()->check() ? auth()->user()->name : old('name') }}">
                        @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Phone & Email --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                            {{ __('service.label_phone') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" name="phone" required placeholder="{{ __('service.placeholder_phone') }}"
                            class="order-input" value="{{ auth()->check() ? auth()->user()->phone : old('phone') }}">
                        @error('phone')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                            {{ __('service.label_email') }}
                        </label>
                        <input type="email" name="email" placeholder="{{ __('service.placeholder_email') }}"
                            class="order-input" value="{{ auth()->check() ? auth()->user()->email : old('email') }}">
                        @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Budget & Location --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                            {{ __('service.label_budget') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="budget_input" name="budget" required
                            placeholder="{{ __('service.placeholder_budget') }}"
                            class="order-input" value="{{ old('budget') }}"
                            min="{{ $service->minimum_price }}">
                        <p class="mt-1 text-xs text-indigo-500 font-medium">
                            {{ __('service.min_price_hint') }}:
                            <span id="min_price_value">{{ number_format($service->minimum_price) }}</span>
                            {{ __('service.currency') }}
                        </p>
                        @error('budget')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                            {{ __('service.label_location') }}
                        </label>
                        <input type="text" name="location" placeholder="{{ __('service.placeholder_location') }}"
                            class="order-input" value="{{ auth()->check() ? auth()->user()->location : old('location') }}">
                    </div>
                </div>

                {{-- Message --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                        {{ __('service.label_message') }} <span class="text-red-500">*</span>
                    </label>
                    <textarea name="message" required rows="4" placeholder="{{ __('service.placeholder_message') }}"
                        class="order-input resize-none">{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                {{-- Submit --}}
                <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-base shadow-lg shadow-blue-500/25 transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-blue-500/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    {{ __('service.btn_submit_order') }}
                </button>
            </form>
        </div>

        {{-- FAQ Section --}}
        @php $faqs = json_decode($service->faqs, true); @endphp
        @if(!empty($faqs))
        <div class="mb-8 reveal rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 shadow-sm p-8">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                <span class="inline-block w-1 h-6 rounded-full bg-gradient-to-b from-purple-500 to-pink-500"></span>
                {{ __('service.faq_heading') }}
            </h2>
            <div class="space-y-3">
                @foreach($faqs as $i => $faq)
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <button type="button" onclick="toggleFaq({{ $i }})"
                        class="w-full flex items-center justify-between gap-4 px-5 py-4 text-left bg-gray-50 dark:bg-gray-800 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                        <span class="font-semibold text-gray-900 dark:text-white">{{ $faq['question'] ?? '' }}</span>
                        <svg id="faq-icon-{{ $i }}" class="w-5 h-5 flex-shrink-0 text-gray-400 dark:text-gray-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div id="faq-answer-{{ $i }}" class="faq-answer px-5">
                        <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed py-4">{{ $faq['answer'] ?? '' }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>

@endsection

@push('js')
<script>
    const servicePrices = {!! $servicePrices !!};

    function updateMinPrice(serviceId) {
        const min = servicePrices[serviceId] ?? 0;
        const budgetInput = document.getElementById('budget_input');
        const minPriceValue = document.getElementById('min_price_value');
        const heroMinPrice = document.getElementById('hero_min_price');

        budgetInput.min = min;
        minPriceValue.textContent = min.toLocaleString();
        if (heroMinPrice) heroMinPrice.textContent = min.toLocaleString();

        if (budgetInput.value && parseFloat(budgetInput.value) < min) {
            budgetInput.value = '';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Reveal animation
        const revealEls = document.querySelectorAll('.reveal');
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); } });
        }, { threshold: 0.1 });
        revealEls.forEach(el => io.observe(el));

        // Set min price on load
        const select = document.getElementById('service_select');
        if (select && select.value) updateMinPrice(select.value);

        // Auto-dismiss alerts after 5s
        setTimeout(() => {
            document.querySelectorAll('.alert-success-box, .alert-error-box').forEach(el => {
                el.style.transition = 'opacity 0.5s ease';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 500);
            });
        }, 5000);
    });

    function toggleFaq(index) {
        const answer = document.getElementById('faq-answer-' + index);
        const icon   = document.getElementById('faq-icon-' + index);
        const isOpen = answer.classList.contains('open');
        document.querySelectorAll('.faq-answer').forEach(a => a.classList.remove('open'));
        document.querySelectorAll('[id^="faq-icon-"]').forEach(i => i.style.transform = '');
        if (!isOpen) {
            answer.classList.add('open');
            icon.style.transform = 'rotate(180deg)';
        }
    }
</script>
@endpush
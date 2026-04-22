@extends('frontend.layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-white to-gray-50 dark:from-gray-950 dark:to-gray-900">
    <!-- Hero Section -->
    <section id="hero" class="pt-32 pb-20 px-4 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-purple-50 dark:from-blue-950/20 dark:to-purple-950/20"></div>
        <div id="heroBlob1" class="absolute top-20 left-10 w-72 h-72 bg-blue-400/10 rounded-full blur-3xl"></div>
        <div id="heroBlob2" class="absolute bottom-20 right-10 w-96 h-96 bg-purple-400/10 rounded-full blur-3xl"></div>
        
        <div class="container mx-auto max-w-6xl relative z-10">
            <div class="text-center">
                <div id="heroBadge" class="inline-flex items-center px-4 py-2 bg-blue-100 dark:bg-blue-900/30 rounded-full mb-6">
                    <i class="fas fa-rocket text-blue-600 dark:text-blue-400 mr-2"></i>
                    <span class="text-sm font-semibold text-blue-600 dark:text-blue-400">New: Laravel 11 Components Available</span>
                </div>
                
                <h1 id="heroTitle" class="text-5xl md:text-7xl font-bold mb-6 leading-tight">
                    <span class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">
                        Premium Laravel
                    </span>
                    <br />
                    <span class="text-gray-900 dark:text-white">Components & Templates</span>
                </h1>
                
                <p id="heroDescription" class="text-xl text-gray-600 dark:text-gray-400 mb-10 max-w-3xl mx-auto leading-relaxed">
                    Build stunning web applications faster with our collection of beautifully designed, production-ready Laravel components and templates. Tailwind CSS powered and fully customizable.
                </p>
                
                <div id="heroButtons" class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <button class="px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl font-semibold text-lg hover:shadow-2xl transform hover:-translate-y-1 transition-all">
                        <i class="fas fa-download mr-2"></i>Browse Components
                    </button>
                    <button class="px-8 py-4 bg-white dark:bg-gray-800 text-gray-900 dark:text-white rounded-xl font-semibold text-lg border-2 border-gray-200 dark:border-gray-700 hover:border-blue-600 dark:hover:border-blue-600 transition-all">
                        <i class="fab fa-github mr-2"></i>View on GitHub
                    </button>
                </div>

                <div id="heroFeatures" class="mt-12 flex items-center justify-center gap-8 text-sm text-gray-600 dark:text-gray-400">
                    <div class="flex items-center hero-feature">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span>Laravel 11 Ready</span>
                    </div>
                    <div class="flex items-center hero-feature">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span>Tailwind CSS 3+</span>
                    </div>
                    <div class="flex items-center hero-feature">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span>Dark Mode</span>
                    </div>
                </div>
            </div>

            <!-- Hero Image/Demo -->
            <div id="heroImage" class="mt-20 relative">
                <div class="absolute inset-0 bg-gradient-to-t from-white dark:from-gray-950 to-transparent z-10 h-32 bottom-0"></div>
                <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=1200&h=600&fit=crop" alt="Dashboard Preview" class="rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-800">
            </div>
        </div>
    </section>
    @include('frontend.home.slider')

    <!-- Features Section -->
    <section id="components" class="py-20 px-4">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-16 section-header">
                <h2 class="text-4xl md:text-5xl font-bold mb-4 text-gray-900 dark:text-white">Powerful Features</h2>
                <p class="text-xl text-gray-600 dark:text-gray-400">Everything you need to build modern web applications</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="feature-card p-8 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 hover:shadow-xl transition-all hover:-translate-y-1">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-bolt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Lightning Fast</h3>
                    <p class="text-gray-600 dark:text-gray-400">Optimized components that load instantly and perform flawlessly.</p>
                </div>

                <div class="feature-card p-8 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 hover:shadow-xl transition-all hover:-translate-y-1">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-mobile-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Fully Responsive</h3>
                    <p class="text-gray-600 dark:text-gray-400">Every component works perfectly on all devices and screen sizes.</p>
                </div>

                <div class="feature-card p-8 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 hover:shadow-xl transition-all hover:-translate-y-1">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-palette text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Customizable</h3>
                    <p class="text-gray-600 dark:text-gray-400">Easy to customize with Tailwind CSS utility classes.</p>
                </div>

                <div class="feature-card p-8 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 hover:shadow-xl transition-all hover:-translate-y-1">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-moon text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Dark Mode</h3>
                    <p class="text-gray-600 dark:text-gray-400">Built-in dark mode support for all components and templates.</p>
                </div>

                <div class="feature-card p-8 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 hover:shadow-xl transition-all hover:-translate-y-1">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-code text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Clean Code</h3>
                    <p class="text-gray-600 dark:text-gray-400">Well-structured, maintainable code following best practices.</p>
                </div>

                <div class="feature-card p-8 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 hover:shadow-xl transition-all hover:-translate-y-1">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-shield-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Production Ready</h3>
                    <p class="text-gray-600 dark:text-gray-400">Battle-tested components used by thousands of developers.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Components Showcase -->
    <section class="py-20 px-4 bg-gray-50 dark:bg-gray-900/50">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-16 section-header">
                <h2 class="text-4xl md:text-5xl font-bold mb-4 text-gray-900 dark:text-white">Component Library</h2>
                <p class="text-xl text-gray-600 dark:text-gray-400">50+ production-ready components</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="component-card bg-white dark:bg-gray-900 rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-800 hover:shadow-2xl transition-all">
                    <div class="h-48 bg-gradient-to-br from-blue-100 to-purple-100 dark:from-blue-900/20 dark:to-purple-900/20 flex items-center justify-center">
                        <i class="fas fa-edit text-6xl text-blue-600 dark:text-blue-400"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Forms & Inputs</h3>
                            <span class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-semibold rounded-full">
                                12 variants
                            </span>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">Beautiful form components with validation and error handling.</p>
                        <button class="text-blue-600 dark:text-blue-400 font-semibold hover:underline">
                            View Components <i class="fas fa-arrow-right ml-1"></i>
                        </button>
                    </div>
                </div>

                <div class="component-card bg-white dark:bg-gray-900 rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-800 hover:shadow-2xl transition-all">
                    <div class="h-48 bg-gradient-to-br from-blue-100 to-purple-100 dark:from-blue-900/20 dark:to-purple-900/20 flex items-center justify-center">
                        <i class="fas fa-bars text-6xl text-blue-600 dark:text-blue-400"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Navigation</h3>
                            <span class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-semibold rounded-full">
                                8 variants
                            </span>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">Responsive navigation menus, sidebars, and breadcrumbs.</p>
                        <button class="text-blue-600 dark:text-blue-400 font-semibold hover:underline">
                            View Components <i class="fas fa-arrow-right ml-1"></i>
                        </button>
                    </div>
                </div>

                <div class="component-card bg-white dark:bg-gray-900 rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-800 hover:shadow-2xl transition-all">
                    <div class="h-48 bg-gradient-to-br from-blue-100 to-purple-100 dark:from-blue-900/20 dark:to-purple-900/20 flex items-center justify-center">
                        <i class="fas fa-table text-6xl text-blue-600 dark:text-blue-400"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Cards & Tables</h3>
                            <span class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-semibold rounded-full">
                                15 variants
                            </span>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">Data tables, cards, and grid layouts for content display.</p>
                        <button class="text-blue-600 dark:text-blue-400 font-semibold hover:underline">
                            View Components <i class="fas fa-arrow-right ml-1"></i>
                        </button>
                    </div>
                </div>

                <div class="component-card bg-white dark:bg-gray-900 rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-800 hover:shadow-2xl transition-all">
                    <div class="h-48 bg-gradient-to-br from-blue-100 to-purple-100 dark:from-blue-900/20 dark:to-purple-900/20 flex items-center justify-center">
                        <i class="fas fa-window-restore text-6xl text-blue-600 dark:text-blue-400"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Modals & Alerts</h3>
                            <span class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-semibold rounded-full">
                                10 variants
                            </span>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">Interactive modals, notifications, and alert components.</p>
                        <button class="text-blue-600 dark:text-blue-400 font-semibold hover:underline">
                            View Components <i class="fas fa-arrow-right ml-1"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Code Example -->
    <section id="codeSection" class="py-20 px-4">
        <div class="container mx-auto max-w-5xl">
            <div class="text-center mb-12 section-header">
                <h2 class="text-4xl md:text-5xl font-bold mb-4 text-gray-900 dark:text-white">Easy to Use</h2>
                <p class="text-xl text-gray-600 dark:text-gray-400">Copy, paste, and customize in seconds</p>
            </div>

            <div id="codeBlock" class="bg-gray-900 rounded-2xl overflow-hidden border border-gray-800">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-800">
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                        <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                    </div>
                    <span class="text-gray-400 text-sm">component.blade.php</span>
                    <button class="text-gray-400 hover:text-white transition-colors">
                        <i class="fas fa-copy"></i>
                    </button>
                </div>
                <pre class="p-6 overflow-x-auto"><code class="text-sm text-gray-300">&lt;x-card class="max-w-md"&gt;
    &lt;x-card-header&gt;
        &lt;h3 class="text-lg font-semibold"&gt;Beautiful Components&lt;/h3&gt;
    &lt;/x-card-header&gt;
    &lt;x-card-body&gt;
        &lt;p class="text-gray-600"&gt;
            Ready to use, fully customizable.
        &lt;/p&gt;
    &lt;/x-card-body&gt;
    &lt;x-card-footer&gt;
        &lt;x-button variant="primary"&gt;Get Started&lt;/x-button&gt;
    &lt;/x-card-footer&gt;
&lt;/x-card&gt;</code></pre>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="py-20 px-4 bg-gray-50 dark:bg-gray-900/50">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-16 section-header">
                <h2 class="text-4xl md:text-5xl font-bold mb-4 text-gray-900 dark:text-white">Simple Pricing</h2>
                <p class="text-xl text-gray-600 dark:text-gray-400">Choose the plan that works for you</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="pricing-card bg-white dark:bg-gray-900 rounded-2xl p-8 border-2 border-gray-200 dark:border-gray-800 transition-all hover:shadow-2xl hover:-translate-y-2">
                    <h3 class="text-2xl font-bold mb-2 text-gray-900 dark:text-white">Starter</h3>
                    <div class="mb-6">
                        <span class="text-5xl font-bold text-gray-900 dark:text-white">$29</span>
                        <span class="text-gray-600 dark:text-gray-400">/month</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">50+ Components</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">Basic Templates</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">Email Support</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">Lifetime Updates</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">Commercial License</span>
                        </li>
                    </ul>
                    <button class="w-full py-3 rounded-xl font-semibold bg-gray-200 dark:bg-gray-800 text-gray-900 dark:text-white hover:bg-gray-300 dark:hover:bg-gray-700 transition-all">
                        Get Started
                    </button>
                </div>

                <div class="pricing-card bg-white dark:bg-gray-900 rounded-2xl p-8 border-2 border-blue-600 shadow-xl scale-105 transition-all hover:shadow-2xl hover:-translate-y-2">
                    <div class="inline-block px-4 py-1 bg-blue-600 text-white text-sm font-semibold rounded-full mb-4">
                        Most Popular
                    </div>
                    <h3 class="text-2xl font-bold mb-2 text-gray-900 dark:text-white">Professional</h3>
                    <div class="mb-6">
                        <span class="text-5xl font-bold text-gray-900 dark:text-white">$79</span>
                        <span class="text-gray-600 dark:text-gray-400">/month</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">150+ Components</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">Premium Templates</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">Priority Support</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">Lifetime Updates</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">Commercial License</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">Figma Files</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">Private Discord</span>
                        </li>
                    </ul>
                    <button class="w-full py-3 rounded-xl font-semibold bg-gradient-to-r from-blue-600 to-purple-600 text-white hover:shadow-lg transition-all">
                        Start Free Trial
                    </button>
                </div>

                <div class="pricing-card bg-white dark:bg-gray-900 rounded-2xl p-8 border-2 border-gray-200 dark:border-gray-800 transition-all hover:shadow-2xl hover:-translate-y-2">
                    <h3 class="text-2xl font-bold mb-2 text-gray-900 dark:text-white">Enterprise</h3>
                    <div class="mb-6">
                        <span class="text-5xl font-bold text-gray-900 dark:text-white">$199</span>
                        <span class="text-gray-600 dark:text-gray-400">/month</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">Unlimited Components</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">All Templates</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">24/7 Support</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">Lifetime Updates</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">Extended License</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">Figma Files</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">Private Discord</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                            <span class="text-gray-600 dark:text-gray-400">Custom Development</span>
                        </li>
                    </ul>
                    <button class="w-full py-3 rounded-xl font-semibold bg-gray-200 dark:bg-gray-800 text-gray-900 dark:text-white hover:bg-gray-300 dark:hover:bg-gray-700 transition-all">
                        Contact Sales
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-20 px-4">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-16 section-header">
                <h2 class="text-4xl md:text-5xl font-bold mb-4 text-gray-900 dark:text-white">Loved by Developers</h2>
                <p class="text-xl text-gray-600 dark:text-gray-400">See what our customers are saying</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="testimonial-card bg-white dark:bg-gray-900 rounded-2xl p-8 border border-gray-200 dark:border-gray-800">
                    <div class="flex text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 mb-6 italic">"StackByte saved me weeks of development time. The components are beautiful and work flawlessly."</p>
                    <div class="flex items-center">
                        <img src="https://ui-avatars.com/api/?name=Sarah+Johnson&background=0D8ABC&color=fff" alt="Sarah Johnson" class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <div class="font-bold text-gray-900 dark:text-white">Sarah Johnson</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Senior Developer at TechCorp</div>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card bg-white dark:bg-gray-900 rounded-2xl p-8 border border-gray-200 dark:border-gray-800">
                    <div class="flex text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 mb-6 italic">"Best investment I've made for my Laravel projects. The quality is outstanding and support is excellent."</p>
                    <div class="flex items-center">
                        <img src="https://ui-avatars.com/api/?name=Michael+Chen&background=6366F1&color=fff" alt="Michael Chen" class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <div class="font-bold text-gray-900 dark:text-white">Michael Chen</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Freelance Developer</div>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card bg-white dark:bg-gray-900 rounded-2xl p-8 border border-gray-200 dark:border-gray-800">
                    <div class="flex text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 mb-6 italic">"We use StackByte for all our client projects. The components are production-ready and highly customizable."</p>
                    <div class="flex items-center">
                        <img src="https://ui-avatars.com/api/?name=Emily+Rodriguez&background=EC4899&color=fff" alt="Emily Rodriguez" class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <div class="font-bold text-gray-900 dark:text-white">Emily Rodriguez</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">CTO at StartupHub</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="ctaSection" class="py-20 px-4">
        <div class="container mx-auto max-w-4xl">
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-3xl p-12 text-center text-white relative overflow-hidden">
                <div id="ctaBlob1" class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
                <div id="ctaBlob2" class="absolute bottom-0 left-0 w-64 h-64 bg-white/10 rounded-full -ml-32 -mb-32"></div>
                <div class="relative z-10">
                    <h2 class="text-4xl md:text-5xl font-bold mb-6">Ready to Get Started?</h2>
                    <p class="text-xl mb-8 text-blue-100">Join thousands of developers building amazing applications</p>
                    <button class="px-8 py-4 bg-white text-blue-600 rounded-xl font-semibold text-lg hover:shadow-2xl transform hover:-translate-y-1 transition-all">
                        Start Building Today
                    </button>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Hero Section Animations
    gsap.from('#heroBadge', {
        y: -50,
        opacity: 0,
        duration: 0.8,
        ease: 'power3.out'
    });

    gsap.from('#heroTitle', {
        y: 50,
        opacity: 0,
        duration: 1,
        delay: 0.2,
        ease: 'power3.out'
    });

    gsap.from('#heroDescription', {
        y: 30,
        opacity: 0,
        duration: 0.8,
        delay: 0.4,
        ease: 'power2.out'
    });

    gsap.from('#heroButtons', {
        y: 30,
        opacity: 0,
        duration: 0.8,
        delay: 0.6,
        ease: 'power2.out'
    });

    gsap.from('.hero-feature', {
        y: 20,
        opacity: 0,
        duration: 0.6,
        stagger: 0.1,
        delay: 0.8,
        ease: 'power2.out'
    });

    gsap.from('#heroImage', {
        y: 100,
        opacity: 0,
        duration: 1,
        delay: 1,
        ease: 'power3.out'
    });

    // Floating blobs animation
    gsap.to('#heroBlob1', {
        x: 30,
        y: -30,
        duration: 6,
        repeat: -1,
        yoyo: true,
        ease: 'sine.inOut'
    });

    gsap.to('#heroBlob2', {
        x: -30,
        y: 30,
        duration: 8,
        repeat: -1,
        yoyo: true,
        ease: 'sine.inOut'
    });

    // Section Headers Animation
    gsap.utils.toArray('.section-header').forEach((header) => {
        gsap.from(header, {
            y: 50,
            opacity: 0,
            duration: 0.8,
            scrollTrigger: {
                trigger: header,
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            }
        });
    });

    // Feature Cards Animation
    gsap.from('.feature-card', {
        y: 80,
        opacity: 0,
        duration: 0.8,
        stagger: 0.1,
        scrollTrigger: {
            trigger: '.feature-card',
            start: 'top 80%',
            toggleActions: 'play none none reverse'
        }
    });

    // Component Cards Animation
    gsap.from('.component-card', {
        scale: 0.8,
        opacity: 0,
        duration: 0.8,
        stagger: 0.2,
        scrollTrigger: {
            trigger: '.component-card',
            start: 'top 80%',
            toggleActions: 'play none none reverse'
        }
    });

    // Code Block Animation
    gsap.from('#codeBlock', {
        x: -100,
        opacity: 0,
        duration: 1,
        scrollTrigger: {
            trigger: '#codeBlock',
            start: 'top 80%',
            toggleActions: 'play none none reverse'
        }
    });

    // Pricing Cards Animation
    gsap.from('.pricing-card', {
        y: 100,
        opacity: 0,
        duration: 0.8,
        stagger: 0.15,
        scrollTrigger: {
            trigger: '.pricing-card',
            start: 'top 80%',
            toggleActions: 'play none none reverse'
        }
    });

    // Testimonial Cards Animation
    gsap.from('.testimonial-card', {
        rotateY: 90,
        opacity: 0,
        duration: 0.8,
        stagger: 0.2,
        scrollTrigger: {
            trigger: '.testimonial-card',
            start: 'top 80%',
            toggleActions: 'play none none reverse'
        }
    });

    // CTA Section Animation
    gsap.from('#ctaSection .relative.z-10', {
        scale: 0.8,
        opacity: 0,
        duration: 1,
        scrollTrigger: {
            trigger: '#ctaSection',
            start: 'top 80%',
            toggleActions: 'play none none reverse'
        }
    });

    // CTA Blobs Animation
    gsap.to('#ctaBlob1', {
        x: -50,
        y: 50,
        rotation: 45,
        duration: 10,
        repeat: -1,
        yoyo: true,
        ease: 'sine.inOut'
    });

    gsap.to('#ctaBlob2', {
        x: 50,
        y: -50,
        rotation: -45,
        duration: 12,
        repeat: -1,
        yoyo: true,
        ease: 'sine.inOut'
    });

    // Parallax effect on scroll
    gsap.to('#hero', {
        backgroundPosition: '50% 100%',
        ease: 'none',
        scrollTrigger: {
            trigger: '#hero',
            start: 'top top',
            end: 'bottom top',
            scrub: true
        }
    });
});
</script>
@endsection
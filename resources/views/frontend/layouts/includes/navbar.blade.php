<nav id="topNav"
    class="fixed left-0 right-0 top-0 z-50 border-b border-gray-200 bg-white/80 backdrop-blur-xl dark:border-gray-800 dark:bg-gray-950/80">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="group flex items-center space-x-2">
                <div id="logoIcon"
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-blue-600 to-purple-600">
                    <img src="{{ Storage::url(@Helper::setting()->favicon) }}"
                        alt="{{ @Helper::setting()->website_name }}" class="text-sm text-white">
                </div>
                <span
                    class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-xl font-bold text-transparent">{{ @Helper::setting()->website_name }}</span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden items-center space-x-8 lg:flex">
                <a href="{{ url('/') }}"
                    class="nav-link inline-flex items-center gap-2 font-medium text-gray-700 transition-colors hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400">
                    <i class="fas fa-home text-sm"></i>
                    <span>{{ __('navbar.home') }}</span>
                </a>
              <a href="{{ url('contact') }}"
                    class="nav-link inline-flex items-center gap-2 font-medium text-gray-700 transition-colors hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400">
                    <i class="fas fa-envelope text-sm"></i>
                    <span>{{ __('navbar.contact') }}</span>
                </a>

              <a href="{{ url('services') }}"
                    class="nav-link inline-flex items-center gap-2 font-medium text-gray-700 transition-colors hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400">
                    <i class="fas fa-cogs text-sm"></i>
                    <span>{{ __('navbar.services') }}</span>
                </a>

  <a href="{{ url('order') }}"
                    class="nav-link inline-flex items-center gap-2 font-medium text-gray-700 transition-colors hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400">
                    <i class="fas fa-shopping-cart text-sm"></i>
                    <span>{{ __('navbar.order') }}</span>
                </a>

                <ul>

                </ul>




            </div>

            <!-- Right Menu -->
            <div class="flex items-center space-x-4">
                <button onclick="toggleSearchForm()"
                    class="rounded-lg p-2 transition-colors hover:bg-gray-100 dark:hover:bg-gray-800" title="Search">
                    <i class="fas fa-search text-gray-700 dark:text-gray-300"></i>
                </button>

                <button onclick="toggleDarkMode()"
                    class="rounded-lg p-2 transition-colors hover:bg-gray-100 dark:hover:bg-gray-800">
                    <i class="fas fa-moon text-gray-700 dark:hidden"></i>
                    <i class="fas fa-sun hidden text-gray-300 dark:block"></i>
                </button>

                <!-- Language Switcher Dropdown -->
                <div class="group relative">
                    <button type="button"
                        class="flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 shadow-sm transition-all hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:hover:bg-gray-800">
                        <i class="fas fa-globe text-sm text-blue-600 dark:text-blue-400"></i>
                        <span class="text-sm font-semibold uppercase text-gray-700 dark:text-gray-200">
                            {{ app()->getLocale() == 'ar' ? 'AR' : 'EN' }}
                        </span>
                        <i
                            class="fas fa-chevron-down text-xs text-gray-500 transition-transform duration-200 group-hover:rotate-180 dark:text-gray-400"></i>
                    </button>

                    <div
                        class="invisible absolute right-0 z-50 mt-2 w-44 overflow-hidden rounded-xl border border-gray-200 bg-white opacity-0 shadow-xl transition-all duration-200 group-hover:visible group-hover:opacity-100 dark:border-gray-800 dark:bg-gray-900">
                        <div class="border-b border-gray-100 px-3 py-2 dark:border-gray-800">
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">
                                Select Language</p>
                        </div>
                        <a href="{{ route('lang.switch', 'en') }}"
                            class="{{ app()->getLocale() == 'en' ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 font-semibold' : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800' }} flex items-center gap-3 px-4 py-3 text-sm transition-colors">
                            <span class="text-lg">🇬🇧</span>
                            <div>
                                <p class="font-medium leading-none">English</p>
                                <p class="mt-0.5 text-xs text-gray-400 dark:text-gray-500">English</p>
                            </div>
                            @if (app()->getLocale() == 'en')
                                <i class="fas fa-check ml-auto text-xs text-blue-600 dark:text-blue-400"></i>
                            @endif
                        </a>
                        <a href="{{ route('lang.switch', 'ar') }}"
                            class="{{ app()->getLocale() == 'ar' ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 font-semibold' : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800' }} flex items-center gap-3 px-4 py-3 text-sm transition-colors">
                            <span class="text-lg">🇸🇦</span>
                            <div>
                                <p class="font-medium leading-none">Arabic</p>
                                <p class="mt-0.5 text-xs text-gray-400 dark:text-gray-500">العربية</p>
                            </div>
                            @if (app()->getLocale() == 'ar')
                                <i class="fas fa-check ml-auto text-xs text-blue-600 dark:text-blue-400"></i>
                            @endif
                        </a>
                    </div>
                </div>

                @guest
                    <a id="ctaButton" href="{{ url('login') }}"
                        class="hidden transform rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-2 font-semibold text-white transition-all hover:-translate-y-0.5 hover:shadow-lg lg:block">লগইন</a>
                @else
                    <a id="ctaButton" href="{{ url('portal/dashboard') }}"
                        class="hidden transform rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-2 font-semibold text-white transition-all hover:-translate-y-0.5 hover:shadow-lg lg:block">ড্যাশবোর্ড</a>
                @endguest
            </div>

            <!-- Search Panel -->
            <div id="navbarSearchPanel"
                class="fixed left-0 right-0 top-16 z-40 hidden border-b border-gray-200 bg-white/95 backdrop-blur dark:border-gray-800 dark:bg-gray-950/95">
                <div class="container mx-auto px-4 py-3 lg:px-8">
                    <form action="{{ url('/search') }}" method="GET" class="flex items-center gap-2">
                        <div class="relative w-full">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" name="q" placeholder="খুঁজুন..."
                                class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-10 pr-4 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                        </div>
                        <button type="submit"
                            class="rounded-lg bg-blue-600 px-4 py-2.5 font-medium text-white transition-colors hover:bg-blue-700">
                            সার্চ
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</nav>

<!-- Bottom Navigation for Mobile -->
<nav id="bottomNav"
    class="pb-safe fixed bottom-0 left-0 right-0 z-50 border-t border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-950 lg:hidden">
    <div class="flex h-16 items-center justify-around">
        <!-- Home -->
        <a href="{{ url('/') }}"
            class="bottom-nav-item flex flex-1 flex-col items-center justify-center py-2 text-blue-600 dark:text-blue-400">
            <i class="fas fa-home mb-1 text-xl"></i>
            <span class="text-xs font-medium text-blue-600 dark:text-blue-400">হোম</span>
        </a>

        <!-- Offers -->
        <a href="{{ @Helper::setting()->calendar_url }}"
            class="bottom-nav-item flex flex-1 flex-col items-center justify-center py-2 text-blue-600 dark:text-blue-400">
            <i class="fas fa-star mb-1 text-xl"></i>
            <span class="text-xs font-medium text-blue-600 dark:text-blue-400">ছুটি</span>
        </a>


        <a href="{{ @Helper::setting()->hot_url }}"
            class="bottom-nav-item -mt-6 flex flex-1 flex-col items-center justify-center py-2">
            <div
                class="mb-1 flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-blue-600 to-purple-600 shadow-lg">
                <i class="fas fa-fire text-xl text-white"></i>
            </div>
            <span class="text-xs font-medium text-blue-600 dark:text-blue-400">হট </span>
        </a>

        <!-- Compare -->
        <a href="{{ url('/news') }}"
            class="bottom-nav-item flex flex-1 flex-col items-center justify-center py-2 text-blue-600 dark:text-blue-400">
            <i class="fas fa-newspaper mb-1 text-xl"></i>
            <span class="text-xs font-medium text-blue-600 dark:text-blue-400">নিউজ </span>
        </a>

        <!-- Reviews -->
        <a href="{{ url('/salat-time') }}"
            class="bottom-nav-item flex flex-1 flex-col items-center justify-center py-2 text-blue-600 dark:text-blue-400">
            <i class="fas fa-clock mb-1 text-xl"></i>
            <span class="text-xs font-medium text-blue-600 dark:text-blue-400">সালাত</span>
        </a>

    </div>
</nav>

<!-- Mobile Search Panel (slides up from bottom) -->
<div id="mobileSearchPanel"
    class="fixed bottom-16 left-0 right-0 z-40 hidden rounded-t-2xl border-t border-gray-200 bg-white shadow-xl dark:border-gray-800 dark:bg-gray-950 lg:hidden">
    <div class="px-4 py-4">
        <div class="mb-3 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">🔍 সার্চ করুন</h3>
            <button onclick="toggleMobileSearch()"
                class="rounded-lg p-1 transition-colors hover:bg-gray-100 dark:hover:bg-gray-800">
                <i class="fas fa-times text-gray-500 dark:text-gray-400"></i>
            </button>
        </div>
        <form action="{{ url('/search') }}" method="GET" class="flex items-center gap-2">
            <div class="relative w-full">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input id="mobileSearchInput" type="text" name="q" placeholder="কী খুঁজছেন?"
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 py-2.5 pl-10 pr-4 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
            </div>
            <button type="submit"
                class="whitespace-nowrap rounded-xl bg-blue-600 px-4 py-2.5 font-medium text-white transition-colors hover:bg-blue-700">
                সার্চ
            </button>
        </form>
    </div>
</div>

<script>
    function toggleSearchForm() {
        const searchPanel = document.getElementById('navbarSearchPanel');
        searchPanel.classList.toggle('hidden');
    }

    function toggleMobileSearch() {
        const panel = document.getElementById('mobileSearchPanel');
        panel.classList.toggle('hidden');
        if (!panel.classList.contains('hidden')) {
            document.getElementById('mobileSearchInput').focus();
        }
    }

    // Close mobile search when clicking outside
    document.addEventListener('click', function(e) {
        const panel = document.getElementById('mobileSearchPanel');
        const isSearchBtn = e.target.closest('[onclick="toggleMobileSearch()"]');
        if (!panel.classList.contains('hidden') && !panel.contains(e.target) && !isSearchBtn) {
            panel.classList.add('hidden');
        }
    });
</script>

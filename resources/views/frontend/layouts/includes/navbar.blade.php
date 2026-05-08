<nav id="topNav"
    class="fixed left-0 right-0 top-0 z-50 border-b border-gray-200 bg-white/80 backdrop-blur-xl dark:border-gray-800 dark:bg-gray-950/80">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="group flex items-center space-x-2">
                <div id="logoIcon"
                    class="flex h-8 w-8 items-center justify-center rounded-lg">
                    <img src="{{ Storage::url(@Helper::setting()->logo) }}"
                        alt="{{Helper::setting()->website_name }}" class="img-fluid">
                </div>
               
            </a>

            <!-- Desktop Menu -->
            <div class="hidden items-center space-x-8 lg:flex">
                <a href="{{ url('/') }}"
                    class="nav-link inline-flex items-center gap-2 font-medium text-gray-700 transition-colors hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400">
                    <i class="fas fa-home text-sm"></i>
                    <span>{{ __('navbar.home') }}</span>
                </a>
              
              <a href="{{ url('service') }}"
                    class="nav-link inline-flex items-center gap-2 font-medium text-gray-700 transition-colors hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400">
                    <i class="fas fa-shopping-cart text-sm"></i>
                    <span>{{ __('navbar.services') }}</span>
                </a>
                  <a href="{{ url('/gallery') }}"
                    class="nav-link inline-flex items-center gap-2 font-medium text-gray-700 transition-colors hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400">
                    <i class="fas fa-image text-sm"></i>
                    <span>{{ __('navbar.gallery') }}</span>
                </a>
                  <a href="{{ url('page/contact-us') }}"
                    class="nav-link inline-flex items-center gap-2 font-medium text-gray-700 transition-colors hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400">
                    <i class="fas fa-envelope text-sm"></i>
                    <span>{{ __('navbar.contact') }}</span>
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
                <div class="relative" id="langDropdownWrapper">
                    <button type="button" onclick="toggleLangDropdown()"
                        class="flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 shadow-sm transition-all hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:hover:bg-gray-800">
                        <i class="fas fa-globe text-sm text-blue-600 dark:text-blue-400"></i>
                        <span class="text-sm font-semibold uppercase text-gray-700 dark:text-gray-200">
                            {{ app()->getLocale() == 'ar' ? 'AR' : 'EN' }}
                        </span>
                        <i id="langChevron"
                            class="fas fa-chevron-down text-xs text-gray-500 transition-transform duration-200 dark:text-gray-400"></i>
                    </button>

                    <div id="langDropdownMenu"
                        class="absolute right-0 z-50 mt-2 w-44 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xl dark:border-gray-800 dark:bg-gray-900 hidden">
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

                @auth
                    <a id="ctaButton" href="{{ url('portal/dashboard') }}"
                        class="hidden transform rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-2 font-semibold text-white transition-all hover:-translate-y-0.5 hover:shadow-lg lg:block">{{ __('navbar.dashboard') }}</a>
                @else
                    <a id="ctaButton" href="{{ url('login') }}"
                        class="hidden transform rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-2 font-semibold text-white transition-all hover:-translate-y-0.5 hover:shadow-lg lg:block">{{ __('navbar.login') }}</a>
                @endauth
            </div>

            <!-- Search Panel -->
            <div id="navbarSearchPanel"
                class="fixed left-0 right-0 top-16 z-40 hidden border-b border-gray-200 bg-white/95 backdrop-blur dark:border-gray-800 dark:bg-gray-950/95">
                <div class="container mx-auto px-4 py-3 lg:px-8">
                    <form action="{{ url('/search') }}" method="GET" class="flex items-center gap-2">
                        <div class="relative w-full">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" name="q" placeholder="{{ __('Search...') }}"
                                class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-10 pr-4 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                        </div>
                        <button type="submit"
                            class="rounded-lg bg-blue-600 px-4 py-2.5 font-medium text-white transition-colors hover:bg-blue-700">
                            {{ __('navbar.search') }}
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
            <span class="text-xs font-medium text-blue-600 dark:text-blue-400">{{ __('navbar.home') }}</span>
        </a>

    

@guest
        <a href="{{{ url('/service') }}}"
            class="bottom-nav-item -mt-6 flex flex-1 flex-col items-center justify-center py-2">
            <div
                class="mb-1 flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-blue-600 to-purple-600 shadow-lg">
                <i class="fas fa-shopping-cart text-xl text-white"></i>
            </div>
            <span class="text-xs font-medium text-blue-600 dark:text-blue-400">{{ __('navbar.services') }}</span>
        </a>


        <a href="{{ url('/gallery') }}"
            class="bottom-nav-item flex flex-1 flex-col items-center justify-center py-2 text-blue-600 dark:text-blue-400">
            <i class="fas fa-image mb-1 text-xl"></i>
            <span class="text-xs font-medium text-blue-600 dark:text-blue-400">{{ __('navbar.gallery') }}</span>
        </a>
@else
 <a href="{{{ url('/portal/order') }}}"
            class="bottom-nav-item -mt-6 flex flex-1 flex-col items-center justify-center py-2">
            <div
                class="mb-1 flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-blue-600 to-purple-600 shadow-lg">
                <i class="fas fa-shopping-cart text-xl text-white"></i>
            </div>
            <span class="text-xs font-medium text-blue-600 dark:text-blue-400">{{ __('navbar.order') }}</span>
        </a>
        <a href="{{ url('/portal/dashboard') }}"
            class="bottom-nav-item flex flex-1 flex-col items-center justify-center py-2 text-blue-600 dark:text-blue-400">
            <i class="fas fa-user mb-1 text-xl"></i>
            <span class="text-xs font-medium text-blue-600 dark:text-blue-400">{{ __('navbar.dashboard') }}</span>
        </a>
@endguest

       

    </div>
</nav>

<!-- Mobile Search Panel (slides up from bottom) -->
<div id="mobileSearchPanel"
    class="fixed bottom-16 left-0 right-0 z-40 hidden rounded-t-2xl border-t border-gray-200 bg-white shadow-xl dark:border-gray-800 dark:bg-gray-950 lg:hidden">
    <div class="px-4 py-4">
        <div class="mb-3 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">🔍 {{ __('navbar.search') }}</h3>
            <button onclick="toggleMobileSearch()"
                class="rounded-lg p-1 transition-colors hover:bg-gray-100 dark:hover:bg-gray-800">
                <i class="fas fa-times text-gray-500 dark:text-gray-400"></i>
            </button>
        </div>
        <form action="{{ url('/search') }}" method="GET" class="flex items-center gap-2">
            <div class="relative w-full">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input id="mobileSearchInput" type="text" name="q" placeholder="{{ __('navbar.search_placeholder') }}"
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 py-2.5 pl-10 pr-4 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
            </div>
            <button type="submit"
                class="whitespace-nowrap rounded-xl bg-blue-600 px-4 py-2.5 font-medium text-white transition-colors hover:bg-blue-700">
                {{ __('navbar.search') }}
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

    function toggleLangDropdown() {
        const menu = document.getElementById('langDropdownMenu');
        const chevron = document.getElementById('langChevron');
        menu.classList.toggle('hidden');
        chevron.classList.toggle('rotate-180');
    }

    // Close lang dropdown when clicking outside
    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('langDropdownWrapper');
        const menu = document.getElementById('langDropdownMenu');
        const chevron = document.getElementById('langChevron');
        if (!wrapper.contains(e.target)) {
            menu.classList.add('hidden');
            chevron.classList.remove('rotate-180');
        }
    });
</script>

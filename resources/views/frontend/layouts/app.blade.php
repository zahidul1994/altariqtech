<!doctype html>
<html class="dark" lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="apple-touch-icon" sizes="76x76" href="{{ Storage::url(@Helper::setting()->favicon) }}">
    <link rel="icon" type="image/png" href="{{ Storage::url(@Helper::setting()->favicon) }}">
    <meta property="fb:app_id" content="{{ @Helper::setting()->fb_page_id }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="api-base-url" content="{{ url('/') }}" />
    {!! SEO::generate() !!}
    {{-- @laravelPWA --}}
    @vite('resources/css/app.css')
    @stack('css')
    @if (filled(Helper::setting()->google_tag_script))
        {!! Helper::setting()->google_tag_script !!}
    @endif
</head>

<body class="bg-white text-gray-800 transition-colors duration-300 dark:bg-black dark:text-gray-200" id="topApp">
    @if (filled(Helper::setting()->google_tag_manager))
        {!! Helper::setting()->google_tag_manager !!}
    @endif
    @include('frontend.layouts.includes.navbar')
    @yield('content')
    @include('frontend.layouts.includes.footer')
    @vite('resources/js/app.js')

    <script type="text/javascript">
        var url = "{{ URL::to('/') }}";

        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia(
                '(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        function toggleDarkMode() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.theme = 'light';
            } else {
                document.documentElement.classList.add('dark');
                localStorage.theme = 'dark';
            }
        }

       
    </script>
    @stack('js')
</body>

</html>

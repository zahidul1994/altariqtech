
@include('layouts.include.header')
<body>
   @yield('content')



   <script src="{{ asset('frontend/js/jquery-3.7.1.js') }}"></script>
   <script>
       var url = "{{ URL::to('/') }}";
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>

    @stack('js')
</body>
</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ Storage::url(@Helper::setting()->favicon) }}">
    <link rel="icon" type="image/png" href="{{ Storage::url(@Helper::setting()->favicon) }}">
    <title>@yield('title')</title>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="api-base-url" content="{{ url('/portal') }}" />
    @laravelPWA
    <link href="{{ asset('backend/assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="{{ asset('backend/assets/js/frontawesomekit.js') }}" crossorigin="anonymous"></script>
    <link href="{{ asset('backend/assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- CSS Files -->
    <link id="pagestyle" href="{{ asset('backend/assets/css/argon-dashboard.css') }}" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('backend/assets/css/toastr.min.css') }}">
    
    <style>
        .ui-corner-all {
            font-size: 20px;
            color: blue;
        }

        #preloader {
            position: fixed;
            top: 5%;
            left: 10%;
            width: 100%;
            height: 100%;
            z-index: 1000;
        }

        #preloader #preloader-inner {
            display: block;
            position: relative;
            left: 50%;
            top: 50%;
            width: 150px;
            height: 150px;
            margin: -75px 0 0 -75px;
            border-radius: 50%;
            border: 3px solid transparent;
            border-top-color: #3498db;
            animation: spin 2s linear infinite
        }

        #preloader #preloader-inner:before {
            content: "";
            position: absolute;
            top: 5px;
            left: 5px;
            right: 5px;
            bottom: 5px;
            border-radius: 50%;
            border: 3px solid transparent;
            border-top-color: #e74c3c;
            animation: spin 3s linear infinite
        }

        #preloader #preloader-inner:after {
            content: "";
            position: absolute;
            top: 15px;
            left: 15px;
            right: 15px;
            bottom: 15px;
            border-radius: 50%;
            border: 3px solid transparent;
            border-top-color: #f9c922;
            animation: spin 1.5s linear infinite
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg)
            }
            to {
                transform: rotate(1turn)
            }
        }

        /* Toast notification styles */
        .toast-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            padding: 16px 24px;
            max-width: 400px;
            z-index: 9999;
            animation: slideInRight 0.3s ease-out;
        }

        .toast-notification.success {
            border-left: 4px solid #10b981;
        }

        .toast-notification.error {
            border-left: 4px solid #ef4444;
        }

        .toast-notification.info {
            border-left: 4px solid #3b82f6;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
    @stack('css')
    
</head>

<body class="g-sidenav-show bg-gray-100" style="font-family: 'Camber' !important">
    <div class="min-height-300 bg-primary position-absolute w-100"></div>
   @if (Session::has('panelLogin'))
    <div class="container">
            <div class="alert alert-warning alert-dismissible text-white mx-auto" role="alert" style="width: 80%">
                &nbsp; Your Are login As Panel Member &nbsp;<a href="{{url('portal/my-login/'.encrypt(Session::get('panelLogin')))}}" class="alert-link text-white"> &nbsp; &nbsp; Back To Main Panel</a>
                <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
        </div>
    @endif

    @include('backend.includes.sidebar')
    <!-- /sidebar menu end -->

    <main class="main-content position-relative border-radius-lg ">
        <!-- header start -->
        @include('backend.includes.header')
        <!-- header end -->

        @yield('content')
        @include('backend.includes.footer')
    </main>

    <!--preloader-->
    <div id="preloader">
        <div id="preloader-inner"></div>
    </div>
    <!--preloader-->

    <!--   Core JS Files   -->
    <script src="{{ asset('backend/assets/js/jquery-3.6.3.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/jquery.preloader.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/toastr.min.js') }}"></script>

    <!-- Firebase Messaging -->
    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
        import { getMessaging, onMessage } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-messaging.js";

        const firebaseConfig = {
            apiKey: "AIzaSyAIFXvWkEni0LA4y7rXCWMXEWUvHsRR9Og",
            authDomain: "sohibdnotification.firebaseapp.com",
            projectId: "sohibdnotification",
            storageBucket: "sohibdnotification.firebasestorage.app",
            messagingSenderId: "296338227831",
            appId: "1:296338227831:web:b190226f9594feaa26bc72",
            measurementId: "G-06NW23CQ4J"
        };

        try {
            // Initialize Firebase
            const app = initializeApp(firebaseConfig);
            const messaging = getMessaging(app);

            // Handle foreground messages
            onMessage(messaging, (payload) => {
               const notification = payload.notification || {};
                const title = notification.title || 'New Notification';
                const body = notification.body || 'You have a new message';
                const icon = notification.icon || '/backend/assets/img/agency.ico';
                const data = payload.data || {};
        const listRoot = document.querySelector('[dropdown-menu-end]');
        if (listRoot) {
            const item = document.createElement('li');
           const timeLabel = data.time || new Date().toLocaleString();
            item.innerHTML = `<li>
                <a class="dropdown-item border-radius-md" href="#">
                    <div class="d-flex py-1">
                        <div class="d-flex flex-column justify-content-center">
                            <h6 class="text-sm font-weight-normal mb-1">
                                <span class="font-weight-bold">${body}</span>
                            </h6>
                            <p class="text-xs text-secondary mb-0">
                                <i class="fa fa-clock me-1"></i>${timeLabel}
                            </p>
                        </div>
                    </div>
                </a>
            </li>
            `;
            listRoot.prepend(item);
        }

        const badge = document.getElementById('seenNotify');
        if (badge) {
            const count = Number(badge.dataset.count || badge.textContent.match(/\d+/)?.[0] || 0) + 1;
            badge.dataset.count = count;
            badge.innerHTML = `<sup class="text-danger">${count}</sup>`;
        }
                // Show toastr notification
                if (typeof toastr !== 'undefined') {
                    toastr.info(body, title, {
                        timeOut: 5000,
                        positionClass: 'toast-top-right',
                        progressBar: true,
                        closeButton: true,
                        onShown: function() {
                            console.log('Toast notification shown');
                        }
                    });
                }

                // Show browser notification if permission granted
                if ('Notification' in window && Notification.permission === 'granted') {
                    new Notification(title, {
                        body: body,
                        icon: icon,
                        badge: '/backend/assets/img/agency.ico',
                        vibrate: [200, 100, 200],
                        data: data,
                        requireInteraction: false
                    });
                }
            });

            console.log('Firebase messaging initialized successfully');
        } catch (error) {
            console.error('Firebase initialization error:', error);
        }
    </script>

    <!-- Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/firebase-messaging-sw.js')
                .then((registration) => {
                    console.log('Service Worker registered:', registration);
                })
                .catch((error) => {
                    console.error('Service Worker registration failed:', error);
                });
        } else {
            console.warn('Service Workers not supported');
        }
    </script>

    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>

    <script src="{{ asset('backend/assets/js/buttons.js') }}"></script>
    <script src="{{ asset('backend/assets/js/argon-dashboard.js') }}"></script>

    <script type="text/javascript">
        var url = "{{ URL::to('/') }}";
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(window).preloader({
            delay: 300
        });

        $("#seenNotify").hover(function() {
            '{{auth()->user()->unreadNotifications->markAsRead()}}'
        });

       
    </script>

    {!! @Toastr::message() !!}

    @stack('js')
</body>

</html>

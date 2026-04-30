<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1, user-scalable=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{ Storage::url(@Helper::setting()->favicon) }}">
  <link rel="icon" type="image/png" href="{{ Storage::url(@Helper::setting()->favicon) }}">
  <title>Login</title>
  @laravelPWA
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="{{ asset('backend/assets/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('backend/assets/css/nucleo-svg.css') }}" rel="stylesheet" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <!-- CSS Files -->
  <link id="pagestyle" href="{{ asset('backend/assets/css/argon-dashboard.css?v=2.0.5') }}" rel="stylesheet" />
  <style>
    /* Base Responsive Styles */
    * {
      box-sizing: border-box;
    }

    body {
      overflow-x: hidden;
    }

    .page-header {
      padding: 20px 0;
      min-height: 100vh;
    }

    .container {
      padding-left: 15px;
      padding-right: 15px;
    }

    /* FCM Modal Styles */
    .fcm-modal-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 1000;
      justify-content: center;
      align-items: center;
      animation: fadeIn 0.3s ease-in;
      padding: 20px;
    }

    .fcm-modal-overlay.active {
      display: flex;
    }

    .fcm-modal-content {
      background: white;
      border-radius: 12px;
      padding: 30px 20px;
      max-width: 500px;
      width: 100%;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
      animation: slideUp 0.4s ease-out;
      text-align: center;
    }

    .fcm-modal-icon {
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 15px;
      font-size: 30px;
      color: white;
      animation: pulse 2s infinite;
    }

    .fcm-modal-title {
      font-size: 20px;
      font-weight: 700;
      color: #2d3436;
      margin-bottom: 8px;
    }

    .fcm-modal-subtitle {
      font-size: 13px;
      color: #636e72;
      margin-bottom: 20px;
      line-height: 1.5;
    }

    .fcm-modal-features {
      text-align: left;
      background: #f8f9fa;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 20px;
      font-size: 13px;
    }

    .fcm-feature-item {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 10px;
      color: #495057;
    }

    .fcm-feature-item:last-child {
      margin-bottom: 0;
    }

    .fcm-feature-item i {
      color: #10b981;
      font-weight: bold;
      min-width: 16px;
    }

    .fcm-modal-buttons {
      display: flex;
      flex-direction: column;
      gap: 10px;
      margin-top: 20px;
    }

    .fcm-btn {
      width: 100%;
      padding: 12px 20px;
      border: none;
      border-radius: 6px;
      font-weight: 600;
      font-size: 14px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .fcm-btn-primary {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .fcm-btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
    }

    .fcm-btn-secondary {
      background: #e9ecef;
      color: #495057;
    }

    .fcm-btn-secondary:hover {
      background: #dee2e6;
    }

    .fcm-loading {
      display: none;
      text-align: center;
    }

    .fcm-loading-spinner {
      width: 40px;
      height: 40px;
      border: 4px solid #f0f0f0;
      border-top: 4px solid #667eea;
      border-radius: 50%;
      animation: spin 1s linear infinite;
      margin: 0 auto 15px;
    }

    .success-message,
    .error-message {
      display: none;
      padding: 12px;
      border-radius: 6px;
      margin-bottom: 15px;
      animation: slideUp 0.4s ease-out;
      font-size: 13px;
    }

    .success-message {
      background: #d4edda;
      border: 1px solid #c3e6cb;
      color: #155724;
    }

    .error-message {
      background: #f8d7da;
      border: 1px solid #f5c6cb;
      color: #721c24;
    }

    /* Password Toggle Styles */
    .password-wrapper {
      position: relative;
    }

    .password-toggle {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #8392ab;
      transition: color 0.3s ease;
      z-index: 10;
      padding: 5px;
    }

    .password-toggle:hover {
      color: #344767;
    }

    .password-toggle i {
      font-size: 16px;
    }

    /* Enhanced Card Styles */
    .card {
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      border-radius: 16px;
      overflow: hidden;
      margin-bottom: 20px;
    }

    .card-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      padding: 25px 20px;
    }

    .card-header h5 {
      color: white !important;
      font-size: 24px;
      font-weight: 700;
      margin: 0;
    }

    .card-body {
      padding: 20px !important;
    }

    /* Enhanced Input Styles */
    .form-control {
      border-radius: 8px;
      padding: 12px 15px;
      border: 2px solid #e9ecef;
      transition: all 0.3s ease;
      font-size: 14px;
    }

    .password-wrapper .form-control {
      padding-right: 45px;
    }

    .form-control:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    /* Enhanced Button */
    .btn-primary {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      border-radius: 8px;
      padding: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
      font-size: 14px;
    }

    .btn-primary:hover:not(:disabled) {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
    }

    .btn-primary:disabled {
      background: #dee2e6;
      cursor: not-allowed;
    }

    /* Social Icons Enhancement */
    .reg-icons {
      display: flex;
      justify-content: center;
      gap: 12px;
      list-style: none;
      margin-top: 15px;
      padding: 0;
      flex-wrap: wrap;
    }

    .reg-icons li a {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: #f8f9fa;
      color: #495057;
      transition: all 0.3s ease;
      text-decoration: none;
    }

    .reg-icons li a:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .reg-icons li a i {
      font-size: 16px;
    }

    .reg-icons li:nth-child(1) a:hover {
      background: #3b5998;
      color: white;
    }

    .reg-icons li:nth-child(2) a:hover {
      background: #db4437;
      color: white;
    }

    .reg-icons li:nth-child(3) a:hover {
      background: #1da1f2;
      color: white;
    }

    .reg-icons li:nth-child(4) a:hover {
      background: #333;
      color: white;
    }

    /* Captcha Enhancement */
    .captcha-box {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      padding: 12px 8px;
      border-radius: 8px;
      font-weight: 700;
      color: #495057;
      text-align: center;
      font-size: 16px;
      letter-spacing: 1px;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100%;
    }

    /* Remember Me & Links */
    .form-check-label {
      font-weight: 500;
      color: #495057;
      font-size: 14px;
    }

    a {
      color: #667eea;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }

    a:hover {
      color: #764ba2;
    }

    .card-footer {
      padding: 15px 20px;
      background: transparent;
      border: none;
    }

    /* Mobile Optimizations */
    @media (max-width: 768px) {
      .page-header {
        padding: 15px 0;
      }

      .card-header h5 {
        font-size: 22px;
      }

      .card-body {
        padding: 15px !important;
      }

      .captcha-box {
        font-size: 14px;
        padding: 10px 5px;
        margin-bottom: 10px;
      }

      .form-control {
        padding: 10px 12px;
        font-size: 14px;
      }

      .password-wrapper .form-control {
        padding-right: 40px;
      }

      .password-toggle {
        right: 12px;
      }

      .password-toggle i {
        font-size: 14px;
      }

      .btn-primary {
        padding: 10px;
        font-size: 13px;
      }

      .reg-icons li a {
        width: 38px;
        height: 38px;
      }

      .reg-icons li a i {
        font-size: 14px;
      }

      .fcm-modal-content {
        padding: 25px 15px;
      }

      .fcm-modal-title {
        font-size: 18px;
      }

      .fcm-modal-subtitle {
        font-size: 12px;
      }

      .fcm-modal-icon {
        width: 50px;
        height: 50px;
        font-size: 25px;
      }

      .text-border {
        font-size: 13px !important;
      }

      .card-footer p {
        font-size: 13px;
      }
    }

    @media (max-width: 480px) {
      .container {
        padding-left: 10px;
        padding-right: 10px;
      }

      .card {
        border-radius: 12px;
      }

      .card-header {
        padding: 20px 15px;
      }

      .card-header h5 {
        font-size: 20px;
      }

      .form-control {
        font-size: 13px;
      }

      .captcha-box {
        font-size: 13px;
      }

      .reg-icons {
        gap: 8px;
      }

      .reg-icons li a {
        width: 36px;
        height: 36px;
      }

      .fcm-modal-buttons {
        gap: 8px;
      }

      .fcm-btn {
        padding: 10px 15px;
        font-size: 13px;
      }
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }
      to {
        opacity: 1;
      }
    }

    @keyframes slideUp {
      from {
        transform: translateY(30px);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    @keyframes pulse {
      0%, 100% {
        box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7);
      }
      50% {
        box-shadow: 0 0 0 10px rgba(102, 126, 234, 0);
      }
    }

    @keyframes spin {
      to {
        transform: rotate(360deg);
      }
    }
  </style>
</head>

<body class="">
  <main class="main-content main-content-bg mt-0">
    <div class="page-header min-vh-100" style="background-image: url('{{@Helper::setting()->background_image}}');">
      <span class="mask bg-gradient-dark opacity-6"></span>
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-4 col-md-7 col-sm-9 col-11">
            <div class="card border-0 mb-0">
              <div class="card-header bg-transparent">
                <h5 class="text-dark text-center mt-2 mb-3">Sign in</h5>
              </div>
              <div class="card-body px-lg-4 px-3 pt-0">
                @include('partial.formerror')
                <form role="form" class="text-start" method="post" action="{{ route('login') }}">
                  @csrf
                  <div class="mb-3">
                    <input type="email" class="form-control" value="{{ old('email') }}" required name="email" placeholder="Email" aria-label="Email">
                  </div>
                  <input type="hidden" name="fcm_token" id="fcm_token" value="">
                  
                  <div class="mb-3 password-wrapper">
                    <input type="password" class="form-control" name="password" id="password" placeholder="Password" aria-label="Password">
                    <span class="password-toggle" onclick="togglePassword()">
                      <i class="fas fa-eye" id="toggleIcon"></i>
                    </span>
                  </div>

                  <div class="mb-3">
                    <div class="row g-2">
                      <div class="col-5 col-sm-4">
                        <div class="captcha-box">
                          <span id="firstVal"></span> + <span id="secondVal"></span> = ?
                        </div>
                      </div>
                      <div class="col-7 col-sm-8">
                        <input type="text" required class="form-control" id="sumValue" placeholder="Enter sum">
                      </div>
                    </div>
                  </div>

                  <div class="form-check form-switch mb-2">
                    <input class="form-check-input" name="remember" type="checkbox" {{ old('remember') ? 'checked' : '' }} id="rememberMe">
                    <label class="form-check-label" for="rememberMe">Remember me</label>
                  </div>

                  <div class="text-end mb-3">
                    <a href="{{route('password.request')}}">
                      <i class="fas fa-lock"></i> Forgot Password?
                    </a>
                  </div>

                  <div class="text-center">
                    <button type="submit" class="btn btn-primary w-100 my-3 mb-2" disabled id="submit">
                      <i class="fas fa-sign-in-alt"></i> Sign in
                    </button>
                  </div>

                  <div class="mb-2 position-relative text-center">
                    <p class="text-sm font-weight-bold mb-2 text-secondary text-border d-inline z-index-2 bg-white px-3">
                      or sign in with
                    </p>
                    <ul class="ps-0 mb-0 reg-icons">
                      <li><a rel="no-follow noopener noreferrer" href="{{ url('login/facebook')}}"><i class="fab fa-facebook-f"></i></a></li>
                      <li><a rel="no-follow noopener noreferrer" href="{{ url('login/google')}}"><i class="fab fa-google"></i></a></li>
                      <li><a rel="no-follow noopener noreferrer" href="{{ url('login/x')}}"><i class="fab fa-x-twitter"></i></a></li>
                      <li><a rel="no-follow noopener noreferrer" href="{{ url('login/developer_link')}}"><i class="fab fa-developer_link"></i></a></li>
                    </ul>
                  </div>

                  <div class="card-footer text-center pt-0 px-sm-4 px-1">
                    <p class="mb-3 mx-auto">
                      Need an account?
                      <a href="https://www.sohibd.com/page/contact-us" class="text-primary font-weight-bold">Contact Us</a>
                    </p>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- FCM Modal -->
  <div class="fcm-modal-overlay" id="fcmModal">
    <div class="fcm-modal-content">
      <div class="fcm-modal-icon">
        <i class="fas fa-bell"></i>
      </div>

      <div class="fcm-modal-title">Enable Notifications</div>
      <div class="fcm-modal-subtitle">
        Get real-time updates about your orders and important notifications
      </div>

      <div class="success-message" id="fcmSuccessMsg">
        <i class="fas fa-check-circle"></i> Notifications enabled successfully!
      </div>

      <div class="error-message" id="fcmErrorMsg">
        <i class="fas fa-exclamation-circle"></i> <span id="fcmErrorText"></span>
      </div>

      <div class="fcm-modal-features">
        <div class="fcm-feature-item">
          <i class="fas fa-check"></i>
          <span>Order status updates</span>
        </div>
        <div class="fcm-feature-item">
          <i class="fas fa-check"></i>
          <span>Payment confirmation</span>
        </div>
        <div class="fcm-feature-item">
          <i class="fas fa-check"></i>
          <span>Delivery alerts</span>
        </div>
        <div class="fcm-feature-item">
          <i class="fas fa-check"></i>
          <span>Special offers & promotions</span>
        </div>
      </div>

      <div class="fcm-loading" id="fcmLoading">
        <div class="fcm-loading-spinner"></div>
        <p>Setting up notifications...</p>
      </div>

      <div class="fcm-modal-buttons">
        <button type="button" class="fcm-btn fcm-btn-primary" id="fcmEnableBtn">
          <i class="fas fa-bell"></i> Enable
        </button>
        <button type="button" class="fcm-btn fcm-btn-secondary" id="fcmSkipBtn">
          Skip
        </button>
      </div>
    </div>
  </div>

  <script src="{{ asset('backend/assets/js/jquery-3.6.3.min.js') }}"></script>
  <script src="{{ asset('backend/assets/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('backend/assets/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('backend/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
  <script src="{{ asset('backend/assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
  <!-- Kanban scripts -->
  <script src="{{ asset('backend/assets/js/plugins/dragula/dragula.min.js') }}"></script>
  <script src="{{ asset('backend/assets/js/plugins/jkanban/jkanban.js') }}"></script>

  <script type="module">
    // Import the functions you need from the SDKs you need
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getMessaging, getToken } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-messaging.js";

    // Your web app's Firebase configuration
    const firebaseConfig = {
      apiKey: "AIzaSyAIFXvWkEni0LA4y7rXCWMXEWUvHsRR9Og",
      authDomain: "sohibdnotification.firebaseapp.com",
      projectId: "sohibdnotification",
      storageBucket: "sohibdnotification.firebasestorage.app",
      messagingSenderId: "296338227831",
      appId: "1:296338227831:web:b190226f9594feaa26bc72",
      measurementId: "G-06NW23CQ4J"
    };

    // Initialize Firebase
    const app = initializeApp(firebaseConfig);
    const messaging = getMessaging(app);

    // Request permission and get FCM token
    async function requestPermissionAndGetToken() {
      try {
        // Check if browser supports notifications
        if (!('Notification' in window)) {
          showError('This browser does not support notifications.');
          return;
        }

        // Check if service worker is supported
        if (!('serviceWorker' in navigator)) {
          showError('Service Worker is not supported in this browser.');
          return;
        }

        showLoading(true);

        // Register service worker first
        const registration = await navigator.serviceWorker.register('/firebase-messaging-sw.js');

        // Wait for service worker to be ready
        await navigator.serviceWorker.ready;

        // Request notification permission
        const permission = await Notification.requestPermission();
        
        if (permission === 'granted') {
          // Get FCM token with service worker registration
          const token = await getToken(messaging, {
            vapidKey: 'BHVP5XohxLR7Cudiw-tSA5y_hcaJav4aoMTBpEQF1p2mH1nQMZnIIAKMVOE75esE-5sdZaAjFU9lTqwavtcxiqQ',
            serviceWorkerRegistration: registration
          });
          
          if (token) {
            document.getElementById('fcm_token').value = token;
            localStorage.setItem('fcm_token', token);
            showSuccess();
            setTimeout(() => {
              closeModal();
            }, 2000);
          } else {
            showError('Failed to get notification token.');
          }
        } else {
          showError('Notification permission was denied.');
        }
      } catch (error) {
        showError('Error: ' + error.message);
      } finally {
        showLoading(false);
      }
    }

    // Helper functions
    function showLoading(show) {
      document.getElementById('fcmLoading').style.display = show ? 'block' : 'none';
      document.getElementById('fcmEnableBtn').disabled = show;
    }

    function showSuccess() {
      document.getElementById('fcmSuccessMsg').style.display = 'block';
      document.getElementById('fcmErrorMsg').style.display = 'none';
    }

    function showError(message) {
      document.getElementById('fcmErrorMsg').style.display = 'block';
      document.getElementById('fcmErrorText').textContent = message;
      document.getElementById('fcmSuccessMsg').style.display = 'none';
      showLoading(false);
    }

    function openModal() {
      document.getElementById('fcmModal').classList.add('active');
    }

    function closeModal() {
      document.getElementById('fcmModal').classList.remove('active');
    }

    // Event listeners
    document.getElementById('fcmEnableBtn').addEventListener('click', requestPermissionAndGetToken);
    document.getElementById('fcmSkipBtn').addEventListener('click', closeModal);

    // Close modal on overlay click
    document.getElementById('fcmModal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeModal();
      }
    });

    // Initialize on page load
    window.addEventListener('load', () => {
      const existingToken = localStorage.getItem('fcm_token');
      if (!existingToken) {
        // Show modal after 1 second
        setTimeout(openModal, 1000);
      } else {
        document.getElementById('fcm_token').value = existingToken;
      }
    });
  </script>

  <script>
    // Password Toggle Function
    function togglePassword() {
      const passwordField = document.getElementById('password');
      const toggleIcon = document.getElementById('toggleIcon');
      
      if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
      } else {
        passwordField.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
      }
    }

    // CAPTCHA validation script
    var firstnum = Math.floor(1 + (Math.random() * Math.pow(8, 1)));
    $('#firstVal').html(firstnum);

    var secondnum = Math.floor(1 + (Math.random() * Math.pow(8, 1)));
    $('#secondVal').html(secondnum);
    var sumValue = firstnum + secondnum;

    $('#sumValue').on('keyup keypress', function(e) {
      typeVal = $(this).val();
      if (sumValue == typeVal) {
        $('#submit').prop("disabled", false);
      } else {
        $('#submit').prop("disabled", true);
      }
    });

    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = {
        damping: '0.5'
      }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
  </script>

  <script src="{{ asset('backend/assets/js/argon-dashboard.min.js?v=2.0.5') }}"></script>
</body>

</html>

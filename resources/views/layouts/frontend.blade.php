@include('layouts.include.header')
<body>
    
    @include('layouts.include.menu')
@yield('content')
    
  @include('layouts.include.footer')
    
    <script src="{{ asset('frontend/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Mobile Menu Functionality
        const menuIcon = document.querySelector('.menu-icon');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
        const mobileMenuClose = document.getElementById('mobileMenuClose');
        const body = document.body;
        
        // Open mobile menu
        menuIcon.addEventListener('click', () => {
            mobileMenu.classList.add('active');
            mobileMenuOverlay.classList.add('active');
            body.classList.add('mobile-menu-open');
        });
        
        // Close mobile menu
        function closeMobileMenu() {
            mobileMenu.classList.remove('active');
            mobileMenuOverlay.classList.remove('active');
            body.classList.remove('mobile-menu-open');
        }
        
        mobileMenuClose.addEventListener('click', closeMobileMenu);
        mobileMenuOverlay.addEventListener('click', closeMobileMenu);
        
        // Mobile submenu toggle
        const submenuToggles = document.querySelectorAll('[data-toggle="submenu"]');
        
        submenuToggles.forEach(toggle => {
            toggle.addEventListener('click', (e) => {
                e.preventDefault();
                const navItem = toggle.closest('.mobile-nav-item');
                navItem.classList.toggle('expanded');
            });
        });
        
        // Close mobile menu when window is resized to desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                closeMobileMenu();
            }
        });
        
        // Desktop menu active state management
        const navItems = document.querySelectorAll('.nav-item');
        
        navItems.forEach(item => {
            item.addEventListener('click', (e) => {
                // Remove active class from all items
                navItems.forEach(nav => nav.classList.remove('active'));
                // Add active class to clicked item
                item.classList.add('active');
            });
        });

        // Mobile footer accordion functionality
        document.querySelectorAll('.mobile-section-header').forEach(button => {
            button.addEventListener('click', () => {
                const content = button.nextElementSibling;
                const isActive = content.classList.contains('active');
                
                // Close all sections
                document.querySelectorAll('.mobile-section-content').forEach(section => {
                    section.classList.remove('active');
                });
                document.querySelectorAll('.mobile-section-header').forEach(header => {
                    header.classList.remove('active');
                });
                
                // Toggle current section
                if (!isActive) {
                    content.classList.add('active');
                    button.classList.add('active');
                }
            });
        });
    </script>
    
    <script>
        // Function to handle mobile footer bar fade out when reaching main footer
        function handleMobileFooterFadeOut() {
            const mobileFooterBar = document.getElementById('mobileFooterBar');
            const mainFooter = document.querySelector('.page-footer, .main-footer, footer:not(.Home-Page-Mobile-FooterBar)');
            
            if (!mobileFooterBar || !mainFooter) return;
            
            function checkFooterVisibility() {
                const mainFooterRect = mainFooter.getBoundingClientRect();
                const windowHeight = window.innerHeight;
                
                // If main footer is visible (top of main footer is within viewport)
                if (mainFooterRect.top <= windowHeight) {
                    mobileFooterBar.classList.add('fade-out');
                } else {
                    mobileFooterBar.classList.remove('fade-out');
                }
            }
            
            // Check on scroll and resize
            window.addEventListener('scroll', checkFooterVisibility);
            window.addEventListener('resize', checkFooterVisibility);
            
            // Initial check
            checkFooterVisibility();
        }
        
        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', handleMobileFooterFadeOut);
    </script>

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

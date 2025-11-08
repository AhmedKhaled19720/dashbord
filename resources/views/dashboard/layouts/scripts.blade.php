  <!-- Core JS -->

  <script src="{{asset('vendor/libs/jquery/jquery.js')}}"></script>

  <script src="{{asset('vendor/libs/popper/popper.js')}}"></script>
  <script src="{{asset('vendor/js/bootstrap.js')}}"></script>

  <script src="{{asset('vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>

  <script src="{{asset('vendor/js/menu.js')}}"></script>

  <!-- endbuild -->

  <!-- Vendors JS -->
  <script src="{{asset('vendor/libs/apex-charts/apexcharts.js')}}"></script>

  <!-- Main JS -->

  <script src="{{asset('js/main.js')}}"></script>

  <!-- Page JS -->
  <script src="{{asset('js/dashboards-analytics.js')}}"></script>

  <!-- Theme Toggle Script -->
  <script>
    (function() {
      'use strict';

      // Function to initialize theme toggle
      function initThemeToggle() {
        // Get theme toggle button
        const themeToggle = document.getElementById('theme-toggle');
        if (!themeToggle) {
          console.warn('Theme toggle button not found');
          return;
        }

        // Get current theme from localStorage or default to 'light'
        const getStoredTheme = () => {
          const stored = localStorage.getItem('theme');
          return stored || 'light';
        };

        const setStoredTheme = (theme) => {
          localStorage.setItem('theme', theme);
        };

        // Set theme
        const setTheme = (theme) => {
          // Set theme attribute on html element
          document.documentElement.setAttribute('data-bs-theme', theme);
          setStoredTheme(theme);

          // Update icon
          const icon = themeToggle.querySelector('i');
          if (icon) {
            if (theme === 'dark') {
              icon.classList.remove('bx-moon');
              icon.classList.add('bx-sun');
            } else {
              icon.classList.remove('bx-sun');
              icon.classList.add('bx-moon');
            }
          }
        };

        // Initialize theme on page load
        const currentTheme = getStoredTheme();
        setTheme(currentTheme);

        // Toggle theme on click
        themeToggle.addEventListener('click', function(e) {
          e.preventDefault();
          e.stopPropagation();

          const currentTheme = getStoredTheme();
          const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
          setTheme(newTheme);
        });
      }

      // Initialize when DOM is ready
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initThemeToggle);
      } else {
        // DOM is already ready
        initThemeToggle();
      }
    })();
  </script>

  @stack('scripts')

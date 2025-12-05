document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.querySelector('.modern-sidebar');
    const toggleBtns = document.querySelectorAll('.sidebar-toggle-btn, #sidebar-toggle');
    const body = document.body;
    const overlay = document.createElement('div');
    overlay.className = 'sidebar-overlay';
    document.body.appendChild(overlay);

    // Initialize state from localStorage
    const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    if (isCollapsed && window.innerWidth >= 1200) {
        body.classList.add('sidebar-collapsed');
    }

    // Toggle Sidebar
    toggleBtns.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation(); // Prevent bubbling to original theme handlers
            if (window.innerWidth >= 1200) {
                body.classList.toggle('sidebar-collapsed');
                localStorage.setItem('sidebarCollapsed', body.classList.contains('sidebar-collapsed'));
            } else {
                body.classList.toggle('sidebar-mobile-open');
            }
        });
    });

    // Close on overlay click (mobile)
    overlay.addEventListener('click', function () {
        body.classList.remove('sidebar-mobile-open');
    });

    // Submenu Toggles
    const menuToggles = document.querySelectorAll('.menu-toggle');
    menuToggles.forEach(toggle => {
        toggle.addEventListener('click', function (e) {
            e.preventDefault();
            const parent = this.parentElement;

            // Close other open menus (Accordion style - optional)
            // const otherOpens = document.querySelectorAll('.menu-item.open');
            // otherOpens.forEach(item => {
            //     if (item !== parent && !item.contains(parent)) {
            //         item.classList.remove('open');
            //     }
            // });

            parent.classList.toggle('open');
        });
    });

    // Handle Resize
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 1200) {
            body.classList.remove('sidebar-mobile-open');
        }
    });
});

// Lightweight layout menu toggle wrapper
// - toggles `layout-menu-collapsed` class on the root element
// - keeps state in localStorage under key 'layout_menu_collapsed'
// - updates `aria-expanded` on the toggle button

(function () {
    const STORAGE_KEY = 'layout_menu_collapsed';
    const toggleId = 'sidebar-toggle';
    const toggleEl = () => document.getElementById(toggleId);
    const root = () => document.documentElement;

    function isCollapsed() {
        return root().classList.contains('layout-menu-collapsed');
    }

    function setCollapsed(collapsed, save = true) {
        if (collapsed) {
            root().classList.add('layout-menu-collapsed');
            root().classList.remove('layout-menu-expanded');
        } else {
            root().classList.remove('layout-menu-collapsed');
            root().classList.add('layout-menu-expanded');
        }

        const btn = toggleEl();
        if (btn) btn.setAttribute('aria-expanded', (!collapsed).toString());

        if (save) localStorage.setItem(STORAGE_KEY, collapsed ? '1' : '0');
    }

    function restore() {
        try {
            const v = localStorage.getItem(STORAGE_KEY);
            if (v === null) return;
            const collapsed = v === '1';
            setCollapsed(collapsed, false);
            // If vendor Helpers exists, sync its internal state to match restored class
            try {
                if (window.Helpers && typeof window.Helpers.setCollapsed === 'function') {
                    window.Helpers.setCollapsed(collapsed, false);
                    if (typeof window.Helpers.update === 'function') window.Helpers.update();
                }
            } catch (err) {
                // ignore
            }
        } catch (e) {
            // ignore
        }
    }

    function init() {
        restore();

        const btn = toggleEl();
        if (!btn) return;

        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const shouldCollapse = !isCollapsed();
            setCollapsed(shouldCollapse, true);

            // If vendor Helpers exists, sync its internal state instead of toggling twice
            try {
                if (window.Helpers) {
                    if (typeof window.Helpers.setCollapsed === 'function') {
                        window.Helpers.setCollapsed(shouldCollapse, true);
                    }
                    if (typeof window.Helpers.update === 'function') {
                        window.Helpers.update();
                    }
                }
            } catch (err) {
                // swallow errors
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();

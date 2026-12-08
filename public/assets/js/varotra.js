document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('appSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggleBtn = document.getElementById('sidebarToggle');

    if (sidebar) {
        document.body.classList.add('has-sidebar');

        // Highlight active nav item matching current path
        const currentPath = window.location.pathname.replace(/\/+$/, '');
        const navItems = sidebar.querySelectorAll('.nav-item[href]');
        let bestMatch = null;
        let bestLen = -1;

        navItems.forEach((item) => {
            try {
                const url = new URL(item.href, window.location.origin);
                const itemPath = url.pathname.replace(/\/+$/, '');
                if (currentPath === itemPath || (itemPath.length > 1 && currentPath.startsWith(itemPath + '/'))) {
                    if (itemPath.length > bestLen) {
                        bestLen = itemPath.length;
                        bestMatch = item;
                    }
                }
            } catch (e) {
                // ignore invalid URLs
            }
        });

        if (bestMatch) {
            bestMatch.classList.add('active');
        }
    }

    const closeSidebar = () => {
        if (sidebar) sidebar.classList.remove('show');
        if (backdrop) backdrop.classList.remove('show');
    };

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            if (backdrop) backdrop.classList.toggle('show');
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeSidebar);
    }
});

export function bindMobileMenus() {
    document.querySelectorAll('[data-app-shell]').forEach(initAppShell);
}

function initAppShell(root) {
    const menuId = root.dataset.menuId;

    if (! menuId) {
        return;
    }

    const overlay = document.getElementById(menuId);

    if (! overlay) {
        return;
    }

    const panel = overlay.querySelector('[data-mobile-menu-panel]');
    const backdrop = overlay.querySelector('[data-mobile-menu-backdrop]');
    const toggles = root.querySelectorAll('[data-mobile-menu-toggle]');
    const desktopAside = root.querySelector('[data-desktop-sidebar]');
    const desktopAsideInner = root.querySelector('[data-desktop-sidebar-inner]');

    let mobileOpen = false;
    let desktopOpen = true;

    const breakpoint = root.dataset.menuBreakpoint === 'md' ? 768 : 1024;
    const isDesktop = () => window.matchMedia(`(min-width: ${breakpoint}px)`).matches;

    const syncToggleButtons = () => {
        const open = isDesktop() ? desktopOpen : mobileOpen;

        toggles.forEach((button) => {
            button.classList.toggle('ui-hamburger-active', open);
            button.setAttribute('aria-expanded', String(open));
        });
    };

    const setMobileOpen = (open) => {
        mobileOpen = open;
        overlay.classList.toggle('hidden', ! open);
        overlay.setAttribute('aria-hidden', open ? 'false' : 'true');
        document.body.classList.toggle('overflow-hidden', open && ! isDesktop());
        syncToggleButtons();
    };

    const setDesktopOpen = (open) => {
        desktopOpen = open;

        if (desktopAside) {
            desktopAside.classList.toggle('lg:w-64', open);
            desktopAside.classList.toggle('lg:w-0', ! open);
            desktopAside.classList.toggle('lg:overflow-hidden', ! open);
            desktopAside.classList.toggle('lg:border-0', ! open);
            desktopAsideInner?.classList.toggle('lg:invisible', ! open);
        }

        syncToggleButtons();
    };

    const onToggle = (event) => {
        event.stopPropagation();

        if (isDesktop()) {
            setDesktopOpen(! desktopOpen);

            return;
        }

        setMobileOpen(! mobileOpen);
    };

    toggles.forEach((button) => button.addEventListener('click', onToggle));

    backdrop?.addEventListener('click', (event) => {
        event.stopPropagation();
        setMobileOpen(false);
    });

    overlay.querySelectorAll('[data-mobile-menu-close]').forEach((element) => {
        element.addEventListener('click', () => setMobileOpen(false));
    });

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-mobile-menu-toggle]')) {
            return;
        }

        if (isDesktop()) {
            if (desktopOpen && desktopAside && ! desktopAside.contains(event.target)) {
                setDesktopOpen(false);
            }

            return;
        }

        if (! mobileOpen) {
            return;
        }

        if (panel?.contains(event.target)) {
            return;
        }

        setMobileOpen(false);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }

        if (isDesktop()) {
            if (desktopOpen && desktopAside) {
                setDesktopOpen(false);
            }

            return;
        }

        if (mobileOpen) {
            setMobileOpen(false);
        }
    });

    window.addEventListener('resize', () => {
        if (isDesktop() && mobileOpen) {
            setMobileOpen(false);
        }

        syncToggleButtons();
    });

    syncToggleButtons();
}

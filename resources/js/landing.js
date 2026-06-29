export function bindLandingPage() {
    const header = document.querySelector('[data-landing-header]');
    if (header) {
        const onScroll = () => {
            header.classList.toggle('ui-landing-header-scrolled', window.scrollY > 8);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    const navLinks = document.querySelectorAll('[data-landing-nav]');
    if (navLinks.length) {
        const sections = [...navLinks]
            .map((link) => {
                const id = link.getAttribute('href')?.replace('#', '');
                const el = id ? document.getElementById(id) : null;
                return el ? { link, el } : null;
            })
            .filter(Boolean);

        const highlightNav = () => {
            const scrollY = window.scrollY + 120;
            let current = sections[0]?.link;
            for (const { link, el } of sections) {
                if (el.offsetTop <= scrollY) {
                    current = link;
                }
            }
            navLinks.forEach((link) => {
                link.classList.toggle('ui-landing-nav-active', link === current);
            });
        };

        highlightNav();
        window.addEventListener('scroll', highlightNav, { passive: true });
    }

    const revealItems = document.querySelectorAll('[data-reveal]');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (revealItems.length && ! prefersReducedMotion && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('ui-reveal-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -40px 0px' },
        );
        revealItems.forEach((el) => observer.observe(el));
    } else {
        revealItems.forEach((el) => el.classList.add('ui-reveal-visible'));
    }
}

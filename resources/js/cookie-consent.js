const CONSENT_KEY = 'imobplus_cookie_consent';

export function bindCookieConsent() {
    const banner = document.getElementById('cookie-consent-banner');
    if (! banner) {
        return;
    }

    if (localStorage.getItem(CONSENT_KEY) === '1') {
        return;
    }

    banner.classList.remove('hidden');

    banner.querySelector('[data-cookie-consent-accept]')?.addEventListener('click', () => {
        localStorage.setItem(CONSENT_KEY, '1');
        banner.classList.add('hidden');
    });
}

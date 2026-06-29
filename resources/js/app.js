import Alpine from 'alpinejs';
import { bindMobileMenus } from './mobile-menu';
import { bindCookieConsent } from './cookie-consent';
import { bindLandingPage } from './landing';
import { bindConfirmDialogs } from './confirm-dialog';
import { bindKanban } from './kanban';
import { registerGlobalSearch } from './global-search';
import { bindLeadPolling } from './lead-polling';
import { bindCompare } from './compare';

window.Alpine = Alpine;

if (! window.__imobAlpineStarted) {
    registerGlobalSearch();
    Alpine.start();
    window.__imobAlpineStarted = true;
}

function bindUi() {
    bindMobileMenus();
    bindCookieConsent();
    bindLandingPage();
    bindConfirmDialogs();
    bindKanban();
    bindLeadPolling();
    bindCompare();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bindUi);
} else {
    bindUi();
}

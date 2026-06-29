import Alpine from 'alpinejs';
import { bindMobileMenus } from './mobile-menu';
import { bindCookieConsent } from './cookie-consent';
import { bindLandingPage } from './landing';
import { bindConfirmDialogs } from './confirm-dialog';
import { bindKanban } from './kanban';
import { registerGlobalSearch } from './global-search';
import { bindLeadPolling } from './lead-polling';
import { bindCompare } from './compare';
import { bindSiteMap } from './site-map';
import { bindOnboardingTour } from './onboarding-tour';
import { bindAiAssistant, bindAiImovelDescription, bindAiLeadSuggestion } from './ai-assistant';
import { bindLeadWhatsApp } from './lead-whatsapp';
import { bindPainelPush } from './painel-push';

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
    bindSiteMap();
    bindOnboardingTour();
    bindAiAssistant();
    bindAiImovelDescription();
    bindAiLeadSuggestion();
    bindLeadWhatsApp();
    bindPainelPush();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bindUi);
} else {
    bindUi();
}

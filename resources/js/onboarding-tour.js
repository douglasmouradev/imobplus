const STORAGE_KEY = 'imob_onboarding_tour_done';

const STEPS = [
    {
        selector: 'a[href*="/painel/imoveis"]',
        title: 'Cadastre imóveis',
        text: 'Comece publicando seus anúncios com fotos e endereço completo.',
    },
    {
        selector: 'a[href*="/painel/leads"]',
        title: 'Gerencie leads',
        text: 'Acompanhe o funil de vendas e mova oportunidades pelo kanban.',
    },
    {
        selector: 'a[href*="/painel/relatorios"]',
        title: 'Relatórios',
        text: 'Exporte dados e acompanhe métricas da sua operação.',
        optional: true,
    },
];

function createOverlay() {
    const overlay = document.createElement('div');
    overlay.id = 'onboarding-tour-overlay';
    overlay.className = 'fixed inset-0 z-[100] flex items-end justify-center bg-black/50 p-4 sm:items-center';
    overlay.innerHTML = `
        <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
            <p class="text-xs uppercase tracking-widest text-ink-muted" data-tour-step></p>
            <h3 class="mt-2 text-lg font-medium" data-tour-title></h3>
            <p class="mt-2 text-sm text-ink-muted" data-tour-text></p>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" data-tour-skip class="text-sm text-ink-muted hover:text-ink">Pular</button>
                <button type="button" data-tour-next class="rounded-lg bg-accent px-4 py-2 text-sm font-medium text-white">Próximo</button>
            </div>
        </div>
    `;
    document.body.appendChild(overlay);

    return overlay;
}

export function bindOnboardingTour() {
    const startButton = document.querySelector('[data-onboarding-tour-start]');

    if (! startButton) {
        return;
    }

    if (localStorage.getItem(STORAGE_KEY) === '1') {
        startButton.classList.add('hidden');

        return;
    }

    startButton.addEventListener('click', () => {
        runTour();
    });
}

function runTour() {
    const steps = STEPS.filter((step) => ! step.optional || document.querySelector(step.selector));

    if (steps.length === 0) {
        return;
    }

    const overlay = createOverlay();
    let index = 0;

    const finish = () => {
        localStorage.setItem(STORAGE_KEY, '1');
        overlay.remove();
        document.querySelector('[data-onboarding-tour-start]')?.classList.add('hidden');
        document.querySelectorAll('[data-tour-highlight]').forEach((el) => el.classList.remove('ring-2', 'ring-accent', 'ring-offset-2'));
    };

    const showStep = () => {
        const step = steps[index];
        const target = document.querySelector(step.selector);

        document.querySelectorAll('[data-tour-highlight]').forEach((el) => el.classList.remove('ring-2', 'ring-accent', 'ring-offset-2'));

        if (target) {
            target.setAttribute('data-tour-highlight', '1');
            target.classList.add('ring-2', 'ring-accent', 'ring-offset-2');
            target.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        overlay.querySelector('[data-tour-step]').textContent = `Passo ${index + 1} de ${steps.length}`;
        overlay.querySelector('[data-tour-title]').textContent = step.title;
        overlay.querySelector('[data-tour-text]').textContent = step.text;
        overlay.querySelector('[data-tour-next]').textContent = index === steps.length - 1 ? 'Concluir' : 'Próximo';
    };

    overlay.querySelector('[data-tour-skip]').addEventListener('click', finish);
    overlay.querySelector('[data-tour-next]').addEventListener('click', () => {
        if (index >= steps.length - 1) {
            finish();

            return;
        }

        index += 1;
        showStep();
    });

    showStep();
}

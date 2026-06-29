export function bindConfirmDialogs() {
    const dialog = document.getElementById('ui-confirm-dialog');
    if (! dialog) {
        return;
    }

    let pendingForm = null;
    const messageEl = dialog.querySelector('[data-confirm-message]');
    const cancelBtn = dialog.querySelector('[data-confirm-cancel]');
    const acceptBtn = dialog.querySelector('[data-confirm-accept]');

    const close = () => {
        dialog.classList.add('hidden');
        dialog.setAttribute('aria-hidden', 'true');
        pendingForm = null;
    };

    const open = (form, message) => {
        pendingForm = form;
        if (messageEl) {
            messageEl.textContent = message;
        }
        dialog.classList.remove('hidden');
        dialog.setAttribute('aria-hidden', 'false');
        acceptBtn?.focus();
    };

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        const message = form.dataset.confirm;
        if (! message || form.dataset.confirmBypass === '1') {
            return;
        }

        event.preventDefault();
        open(form, message);
    }, true);

    cancelBtn?.addEventListener('click', close);
    acceptBtn?.addEventListener('click', () => {
        if (! pendingForm) {
            return;
        }

        const form = pendingForm;
        close();
        form.dataset.confirmBypass = '1';
        form.requestSubmit();
        delete form.dataset.confirmBypass;
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog.querySelector('[data-confirm-backdrop]')) {
            close();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && ! dialog.classList.contains('hidden')) {
            close();
        }
    });
}

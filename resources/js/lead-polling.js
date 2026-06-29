export function bindLeadPolling() {
    const el = document.querySelector('[data-lead-polling]');

    if (! el) {
        return;
    }

    const endpoint = el.dataset.leadPolling;
    let since = new Date().toISOString();

    setInterval(async () => {
        try {
            const res = await fetch(`${endpoint}?since=${encodeURIComponent(since)}`, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (! res.ok) {
                return;
            }

            const data = await res.json();

            if (data.novos_leads > 0) {
                el.textContent = `${data.novos_leads} novo(s) lead(s)`;
                el.classList.remove('hidden');

                if ('Notification' in window && Notification.permission === 'granted') {
                    new Notification('Imob+ — novo lead', {
                        body: `${data.novos_leads} lead(s) aguardando contato`,
                        icon: '/favicon/android-chrome-192x192.png',
                    });
                }
            }

            if (data.atualizados?.length && document.querySelector('[data-kanban]')) {
                document.dispatchEvent(new CustomEvent('kanban:refresh', { detail: data.atualizados }));
            }

            since = data.server_time ?? since;
        } catch {
            // ignore
        }
    }, 60000);
}

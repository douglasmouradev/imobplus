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
            }

            since = data.server_time ?? since;
        } catch {
            // ignore
        }
    }, 60000);
}

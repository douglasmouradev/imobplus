export function bindLeadWhatsApp() {
    const root = document.querySelector('[data-lead-whatsapp]');

    if (! root) {
        return;
    }

    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    const sendUrl = root.dataset.sendUrl;
    const textarea = root.querySelector('textarea[name="mensagem"]');

    root.querySelector('[data-whatsapp-send]')?.addEventListener('click', async () => {
        const mensagem = textarea?.value?.trim();

        if (! mensagem) {
            return;
        }

        try {
            const response = await fetch(sendUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': token ?? '',
                },
                body: JSON.stringify({ mensagem }),
            });

            const data = await response.json();

            if (! response.ok) {
                throw new Error(data.message || 'Não foi possível enviar.');
            }

            if (data.mode === 'link' && data.url) {
                window.open(data.url, '_blank', 'noopener');
            }

            window.location.reload();
        } catch (error) {
            alert(error.message);
        }
    });

    document.addEventListener('lead:ai-suggestion', (event) => {
        if (textarea && event.detail?.mensagem) {
            textarea.value = event.detail.mensagem;
        }
    });
}

export async function sendLeadWhatsAppFromAi(url, message) {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;

    const response = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': token ?? '',
        },
        body: JSON.stringify({ mensagem: message }),
    });

    const data = await response.json();

    if (! response.ok) {
        throw new Error(data.message || 'Falha ao enviar WhatsApp.');
    }

    if (data.url && data.mode === 'link') {
        window.open(data.url, '_blank', 'noopener');
    }

    return data;
}

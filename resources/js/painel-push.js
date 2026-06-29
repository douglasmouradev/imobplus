function urlBase64ToUint8Array(base64String) {
    const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
    const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
    const raw = atob(base64);

    return Uint8Array.from([...raw].map((c) => c.charCodeAt(0)));
}

export async function bindPainelPush() {
    if (! ('serviceWorker' in navigator) || ! window.isSecureContext) {
        return;
    }

    const meta = document.querySelector('[data-push-enabled]');

    if (! meta) {
        return;
    }

    try {
        const keyResponse = await fetch(meta.dataset.pushKeyUrl, {
            headers: { Accept: 'application/json' },
        });
        const keyData = await keyResponse.json();

        if (! keyData.enabled || ! keyData.public_key) {
            return;
        }

        const registration = await navigator.serviceWorker.ready;

        let subscription = await registration.pushManager.getSubscription();

        if (! subscription && Notification.permission === 'default') {
            const banner = document.getElementById('push-permission-banner');

            if (banner) {
                banner.classList.remove('hidden');
                banner.querySelector('[data-push-enable]')?.addEventListener('click', async () => {
                    await Notification.requestPermission();
                    banner.classList.add('hidden');
                    bindPainelPush();
                });
            }
        }

        if (Notification.permission === 'granted' && ! subscription) {
            subscription = await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(keyData.public_key),
            });
        }

        if (subscription) {
            const json = subscription.toJSON();

            await fetch(meta.dataset.pushSubscribeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                },
                body: JSON.stringify(json),
            });
        }
    } catch {
        // push opcional
    }
}

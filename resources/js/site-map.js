function loadLeaflet() {
    if (window.L) {
        return Promise.resolve(window.L);
    }

    return new Promise((resolve, reject) => {
        const link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
        document.head.appendChild(link);

        const script = document.createElement('script');
        script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
        script.onload = () => resolve(window.L);
        script.onerror = reject;
        document.head.appendChild(script);
    });
}

function formatMoney(value) {
    return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL', maximumFractionDigits: 0 }).format(value);
}

export async function bindSiteMap() {
    const container = document.getElementById('site-map');

    if (! container || ! window.__imobMapDataUrl) {
        return;
    }

    try {
        const response = await fetch(window.__imobMapDataUrl);
        const data = await response.json();
        const imoveis = data.imoveis ?? [];

        if (imoveis.length === 0) {
            container.classList.add('hidden');

            return;
        }

        const L = await loadLeaflet();
        const map = L.map(container).setView([imoveis[0].lat, imoveis[0].lng], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap',
        }).addTo(map);

        const bounds = [];

        imoveis.forEach((imovel) => {
            bounds.push([imovel.lat, imovel.lng]);
            const marker = L.marker([imovel.lat, imovel.lng]).addTo(map);
            marker.bindPopup(
                `<strong>${imovel.titulo}</strong><br>${formatMoney(imovel.valor)}<br><a href="${imovel.url}">Ver detalhes</a>`,
            );
        });

        if (bounds.length > 1) {
            map.fitBounds(bounds, { padding: [24, 24] });
        }

        const locateBtn = document.getElementById('site-map-locate');

        if (locateBtn && navigator.geolocation) {
            locateBtn.addEventListener('click', () => {
                navigator.geolocation.getCurrentPosition((pos) => {
                    const { latitude, longitude } = pos.coords;
                    map.setView([latitude, longitude], 14);
                    L.circleMarker([latitude, longitude], { radius: 8, color: '#2d6a5e' })
                        .addTo(map)
                        .bindPopup('Você está aqui');
                });
            });
        }
    } catch {
        container.classList.add('hidden');
    }
}

import Sortable from 'sortablejs';

function createCard(lead, estagiosOptions = '') {
    const card = document.createElement('div');
    card.className = 'ui-kanban-card';
    card.dataset.leadId = String(lead.id);
    card.dataset.updateUrl = lead.update_url;

    if (lead.can_update) {
        card.dataset.kanbanDraggable = '';
    }

    card.innerHTML = `
        <a href="${lead.show_url}" class="font-medium hover:text-accent">${lead.nome}</a>
        ${lead.imovel_titulo ? `<p class="mt-1 text-xs text-ink-muted line-clamp-1">${lead.imovel_titulo}</p>` : ''}
        <p class="mt-2 text-xs text-ink-muted">${lead.email ?? lead.telefone ?? '—'}</p>
    `;

    return card;
}

export function bindKanban() {
    const root = document.querySelector('[data-kanban]');

    if (! root) {
        return;
    }

    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    const columnUrl = root.dataset.kanbanColumnUrl;

    root.querySelectorAll('[data-kanban-list]').forEach((list) => {
        Sortable.create(list, {
            group: 'leads',
            animation: 150,
            draggable: '[data-kanban-draggable]',
            ghostClass: 'opacity-50',
            onEnd: async (evt) => {
                if (evt.from === evt.to) {
                    return;
                }

                const card = evt.item;
                const url = card.dataset.updateUrl;
                const estagio = evt.to.closest('[data-estagio]')?.dataset.estagio;

                if (! url || ! estagio) {
                    return;
                }

                try {
                    const response = await fetch(url, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            Accept: 'application/json',
                            'X-CSRF-TOKEN': token ?? '',
                        },
                        body: JSON.stringify({ estagio }),
                    });

                    if (! response.ok) {
                        throw new Error('Falha ao atualizar estágio');
                    }
                } catch {
                    const reference = evt.from.children[evt.oldIndex] ?? null;
                    evt.from.insertBefore(card, reference);
                }
            },
        });
    });

    root.querySelectorAll('[data-kanban-load-more]').forEach((button) => {
        button.addEventListener('click', async () => {
            if (! columnUrl) {
                return;
            }

            const estagio = button.dataset.estagio;
            const offset = button.dataset.offset ?? '0';
            button.disabled = true;

            try {
                const response = await fetch(`${columnUrl}?estagio=${estagio}&offset=${offset}`, {
                    headers: { Accept: 'application/json' },
                });

                if (! response.ok) {
                    throw new Error('Falha ao carregar');
                }

                const data = await response.json();
                const list = button.closest('[data-estagio]')?.querySelector('[data-kanban-list]');

                if (! list) {
                    return;
                }

                data.leads.forEach((lead) => {
                    list.appendChild(createCard(lead));
                });

                button.dataset.offset = String(Number(offset) + data.leads.length);

                if (! data.has_more) {
                    button.remove();
                } else {
                    button.disabled = false;
                }
            } catch {
                button.disabled = false;
            }
        });
    });

    document.addEventListener('kanban:refresh', (event) => {
        const updates = event.detail ?? [];
        const root = document.querySelector('[data-kanban]');

        if (! root) {
            return;
        }

        updates.forEach((lead) => {
            const card = root.querySelector(`[data-lead-id="${lead.id}"]`);

            if (! card) {
                return;
            }

            const targetList = root.querySelector(`[data-estagio="${lead.estagio}"] [data-kanban-list]`);

            if (targetList && card.parentElement !== targetList) {
                targetList.prepend(card);
            }
        });
    });
}

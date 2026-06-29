function csrfHeaders(root) {
    return {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': root.dataset.csrf,
    };
}

function formatAiText(text) {
    return text
        .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
        .replace(/\n/g, '<br>');
}

function appendMessage(container, role, content) {
    const bubble = document.createElement('div');
    bubble.className = role === 'user'
        ? 'ml-8 rounded-xl bg-accent/10 px-3 py-2 text-ink'
        : 'mr-4 rounded-xl bg-surface px-3 py-2 text-ink-muted leading-relaxed';

    if (role === 'assistant') {
        bubble.innerHTML = formatAiText(content);
    } else {
        bubble.textContent = content;
    }

    container.appendChild(bubble);
    container.scrollTop = container.scrollHeight;
}

function setLoading(container, on) {
    let el = container.querySelector('[data-ai-loading]');

    if (on && ! el) {
        el = document.createElement('p');
        el.dataset.aiLoading = '1';
        el.className = 'text-xs text-ink-muted animate-pulse';
        el.textContent = 'Pensando…';
        container.appendChild(el);
        container.scrollTop = container.scrollHeight;
    } else if (! on && el) {
        el.remove();
    }
}

async function postJson(url, root, body) {
    const response = await fetch(url, {
        method: 'POST',
        headers: csrfHeaders(root),
        body: JSON.stringify(body),
    });

    const data = await response.json().catch(() => ({}));

    if (! response.ok) {
        throw new Error(data.message || 'Não foi possível obter resposta da IA.');
    }

    return data;
}

function getAiRoot() {
    return document.getElementById('ai-assistant-root');
}

function aiIsAvailable(root) {
    return root?.dataset.available === '1';
}

export function bindAiAssistant() {
    const root = getAiRoot();

    if (! root) {
        return;
    }

    const panel = document.getElementById('ai-assistant-panel');
    const toggle = document.getElementById('ai-assistant-toggle');
    const messages = document.getElementById('ai-assistant-messages');
    const form = document.getElementById('ai-assistant-form');
    const input = form?.querySelector('input[name="message"]');
    let loaded = false;

    const open = () => {
        panel?.classList.remove('hidden');
        toggle?.setAttribute('aria-expanded', 'true');

        if (! loaded) {
            loadHistory();
        }

        input?.focus();
    };

    const close = () => {
        panel?.classList.add('hidden');
        toggle?.setAttribute('aria-expanded', 'false');
    };

    toggle?.addEventListener('click', () => {
        if (panel?.classList.contains('hidden')) {
            open();
        } else {
            close();
        }
    });

    root.querySelector('[data-ai-close]')?.addEventListener('click', close);

    root.querySelectorAll('[data-ai-prompt]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (! aiIsAvailable(root)) {
                return;
            }

            if (input) {
                input.value = btn.dataset.aiPrompt || '';
            }

            form?.requestSubmit();
        });
    });

    async function loadHistory() {
        try {
            const response = await fetch(root.dataset.historyUrl, {
                headers: { Accept: 'application/json' },
            });
            const data = await response.json();

            if (data.messages?.length) {
                data.messages.forEach((m) => appendMessage(messages, m.role, m.content));
            } else if (data.available) {
                const intro = data.mode === 'local'
                    ? 'Olá! Estou em modo demonstração local. Posso ajudar com imóveis, leads e visitas. Configure uma chave OpenAI para respostas com GPT.'
                    : 'Olá! Sou o assistente Imob+. Posso ajudar com imóveis, leads, visitas e boas práticas de vendas.';

                appendMessage(messages, 'assistant', intro);
            }

            loaded = true;
        } catch {
            loaded = true;
        }
    }

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();

        const text = input?.value?.trim();

        if (! text || ! aiIsAvailable(root)) {
            return;
        }

        appendMessage(messages, 'user', text);
        input.value = '';
        setLoading(messages, true);

        try {
            const data = await postJson(root.dataset.chatUrl, root, {
                message: text,
                contexto: document.body.dataset.pageContext || null,
            });

            appendMessage(messages, 'assistant', data.reply);
        } catch (error) {
            appendMessage(messages, 'assistant', error.message);
        } finally {
            setLoading(messages, false);
        }
    });
}

function collectImovelPayload(form) {
    const payload = {};

    form.querySelectorAll('input, select, textarea').forEach((el) => {
        if (! el.name || el.name === 'descricao' || el.type === 'file' || el.type === 'hidden') {
            return;
        }

        if (el.type === 'checkbox') {
            if (el.checked) {
                const key = el.name.replace('[]', '');

                if (el.name.endsWith('[]')) {
                    payload[key] = payload[key] || [];
                    payload[key].push(el.value);
                } else {
                    payload[key] = el.value;
                }
            }

            return;
        }

        if (el.value) {
            payload[el.name.replace('[]', '')] = el.value;
        }
    });

    return payload;
}

export function bindAiImovelDescription() {
    document.querySelectorAll('[data-ai-imovel-descricao]').forEach((button) => {
        button.addEventListener('click', async () => {
            const form = button.closest('form');
            const root = getAiRoot();

            if (! form || ! root) {
                return;
            }

            if (! aiIsAvailable(root)) {
                alert('Assistente indisponível. Ative IMOBPLUS_AI_ENABLED no .env.');

                return;
            }

            const textarea = form.querySelector('textarea[name="descricao"]');
            const original = button.textContent;

            button.disabled = true;
            button.textContent = 'Gerando…';

            try {
                const data = await postJson(button.dataset.url, root, collectImovelPayload(form));

                if (textarea && data.descricao) {
                    textarea.value = data.descricao;
                }
            } catch (error) {
                alert(error.message);
            } finally {
                button.disabled = false;
                button.textContent = original;
            }
        });
    });
}

export function bindAiLeadSuggestion() {
    const root = getAiRoot();
    const button = document.querySelector('[data-ai-lead-sugestao]');
    const output = document.getElementById('ai-lead-sugestao-result');

    if (! button || ! output) {
        return;
    }

    button.addEventListener('click', async () => {
        if (! root || ! aiIsAvailable(root)) {
            alert('Assistente indisponível. Ative IMOBPLUS_AI_ENABLED no .env.');

            return;
        }

        const original = button.textContent;

        button.disabled = true;
        button.textContent = 'Analisando…';
        output.classList.add('hidden');

        try {
            const data = await postJson(button.dataset.url, root, {});
            output.innerHTML = `
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-sm font-medium">Score de engajamento: ${data.score}/100</p>
                    <div class="flex gap-2">
                        <button type="button" data-ai-copy-msg class="text-xs font-medium text-accent hover:underline">Copiar mensagem</button>
                        <button type="button" data-ai-whatsapp-send class="text-xs font-medium text-accent hover:underline">Enviar WhatsApp</button>
                    </div>
                </div>
                <p class="mt-3 text-sm text-ink-muted whitespace-pre-line" data-ai-msg>${escapeHtml(data.mensagem)}</p>
                ${data.proximos_passos?.length ? `<ul class="mt-3 list-inside list-disc text-sm text-ink-muted">${data.proximos_passos.map((p) => `<li>${escapeHtml(p)}</li>`).join('')}</ul>` : ''}
            `;
            output.querySelector('[data-ai-copy-msg]')?.addEventListener('click', () => {
                navigator.clipboard?.writeText(data.mensagem);
            });
            output.querySelector('[data-ai-whatsapp-send]')?.addEventListener('click', async () => {
                const waRoot = document.querySelector('[data-lead-whatsapp]');
                const sendUrl = waRoot?.dataset.sendUrl;

                if (! sendUrl) {
                    return;
                }

                try {
                    const { sendLeadWhatsAppFromAi } = await import('./lead-whatsapp');
                    await sendLeadWhatsAppFromAi(sendUrl, data.mensagem);
                    document.dispatchEvent(new CustomEvent('lead:ai-suggestion', { detail: { mensagem: data.mensagem } }));
                    window.location.reload();
                } catch (error) {
                    alert(error.message);
                }
            });
            document.dispatchEvent(new CustomEvent('lead:ai-suggestion', { detail: { mensagem: data.mensagem } }));
            output.classList.remove('hidden');
        } catch (error) {
            output.innerHTML = `<p class="text-sm text-danger">${escapeHtml(error.message)}</p>`;
            output.classList.remove('hidden');
        } finally {
            button.disabled = false;
            button.textContent = original;
        }
    });
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;

    return div.innerHTML;
}

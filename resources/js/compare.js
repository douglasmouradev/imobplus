const COMPARE_KEY = 'imob_compare';

export function bindCompare() {
    document.querySelectorAll('[data-compare-add]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();

            const id = parseInt(btn.dataset.compareAdd, 10);
            const ids = getCompareIds();

            if (! ids.includes(id) && ids.length < 3) {
                ids.push(id);
                localStorage.setItem(COMPARE_KEY, JSON.stringify(ids));
            }

            btn.textContent = 'Adicionado';
        });
    });
}

export function getCompareIds() {
    try {
        return JSON.parse(localStorage.getItem(COMPARE_KEY) || '[]');
    } catch {
        return [];
    }
}

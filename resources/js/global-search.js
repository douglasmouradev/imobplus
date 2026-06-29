export function registerGlobalSearch() {
    if (! window.Alpine) {
        return;
    }

    window.Alpine.data('globalSearch', (endpoint) => ({
        query: '',
        results: [],
        open: false,
        async search() {
            if (this.query.length < 2) {
                this.results = [];
                this.open = false;

                return;
            }

            const res = await fetch(`${endpoint}?q=${encodeURIComponent(this.query)}`, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (! res.ok) {
                return;
            }

            const data = await res.json();
            this.results = data.results ?? [];
            this.open = true;
        },
    }));
}

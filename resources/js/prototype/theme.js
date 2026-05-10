const THEME_KEY = 'ipi-theme';

export function bootTheme() {
    const root = document.documentElement;

    const stored = safeGet(THEME_KEY);
    const initial = stored || 'dark';
    setThemeClass(root, initial);

    root.dataset.theme = initial;
    window.IPI = window.IPI || {};
    window.IPI.theme = {
        get() {
            return root.dataset.theme || 'dark';
        },
        set(next) {
            const v = next === 'light' ? 'light' : 'dark';
            root.dataset.theme = v;
            safeSet(THEME_KEY, v);
            setThemeClass(root, v);
        },
        toggle() {
            const cur = root.dataset.theme || 'dark';
            const next = cur === 'dark' ? 'light' : 'dark';
            this.set(next);
        },
    };

    document.addEventListener('click', (e) => {
        const t = e.target;
        if (!(t instanceof HTMLElement)) return;
        const btn = t.closest('[data-theme-toggle]');
        if (!btn) return;
        window.IPI.theme.toggle();
    });
}

function setThemeClass(root, theme) {
    if (theme === 'dark') root.classList.add('dark');
    else root.classList.remove('dark');
}

function safeGet(key) {
    try {
        return localStorage.getItem(key);
    } catch {
        return null;
    }
}

function safeSet(key, value) {
    try {
        localStorage.setItem(key, value);
    } catch {
        return;
    }
}


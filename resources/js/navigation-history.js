const page = document.documentElement;
const scope = page.dataset.navigationScope;

if (scope === 'public' || scope === 'admin') {
    const key = `luqya.${scope}.locale`;
    try {
        localStorage.setItem(key, page.lang);
    } catch {
        // Navigation remains available when browser storage is disabled.
    }

    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) return;
        let changedLanguage = false;
        try {
            const latestLocale = localStorage.getItem(key);
            changedLanguage = Boolean(latestLocale && latestLocale !== page.lang);
        } catch {
            // Revalidate restored pages if their language preference cannot be checked.
            changedLanguage = true;
        }
        if (changedLanguage || page.hasAttribute('data-auth-entry')) {
            window.location.reload();
        }
    });
}

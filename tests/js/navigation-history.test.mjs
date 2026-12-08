import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';
import vm from 'node:vm';

const source = readFileSync(new URL('../../resources/js/navigation-history.js', import.meta.url), 'utf8');

function page(storage, lang, { scope = 'public', authEntry = false } = {}) {
    let restored;
    let reloads = 0;
    vm.runInNewContext(source, {
        document: { documentElement: { lang, dataset: { navigationScope: scope }, hasAttribute: () => authEntry } },
        localStorage: {
            setItem: (key, value) => storage.set(key, value),
            getItem: (key) => storage.get(key) ?? null,
        },
        window: { addEventListener: (name, callback) => { if (name === 'pageshow') restored = callback; }, location: { reload: () => reloads++ } },
    });
    return { show: (persisted) => restored({ persisted }), reloads: () => reloads };
}

test('going back through two Arabic snapshots revalidates both after selecting English', () => {
    const storage = new Map();
    const first = page(storage, 'ar');
    const second = page(storage, 'ar');
    const english = page(storage, 'en');
    english.show(false);
    second.show(true);
    first.show(true);
    assert.equal(first.reloads(), 1);
    assert.equal(second.reloads(), 1);
    assert.equal(english.reloads(), 0);
    assert.equal(storage.get('luqya.public.locale'), 'en');
});

test('normal back navigation in the same language does not force a reload', () => {
    const storage = new Map();
    const first = page(storage, 'en');
    page(storage, 'en');
    first.show(true);
    assert.equal(first.reloads(), 0);
});

test('restored login forms recheck the session without reloading on first entry', () => {
    const login = page(new Map(), 'ar', { authEntry: true });
    login.show(false);
    assert.equal(login.reloads(), 0);
    login.show(true);
    assert.equal(login.reloads(), 1);
});

test('admin and public language histories are independent', () => {
    const storage = new Map();
    const publicPage = page(storage, 'en');
    const adminPage = page(storage, 'ar', { scope: 'admin' });
    publicPage.show(true);
    adminPage.show(true);
    assert.equal(publicPage.reloads(), 0);
    assert.equal(adminPage.reloads(), 0);
});

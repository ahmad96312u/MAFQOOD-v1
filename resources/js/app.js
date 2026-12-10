import { translate } from './i18n.js';
import './navigation-history.js';
document.querySelectorAll('[data-report-strip]').forEach((strip) => {
    const track = strip.querySelector('[data-report-track]');
    if (!track || track.children.length < 2) return;

    const desktop = matchMedia('(min-width: 768px) and (hover: hover) and (pointer: fine)');
    const sign = getComputedStyle(track).direction === 'rtl' ? -1 : 1;
    const originals = Array.from(track.children);
    const copies = originals.map((card) => {
        const copy = card.cloneNode(true);
        copy.setAttribute('aria-hidden', 'true');
        copy.querySelector('a').tabIndex = -1;
        return copy;
    });
    track.append(...copies);
    track.style.scrollSnapType = 'none';

    let position = 0;
    let lastFrame = 0;
    let resumeAt = 0;
    let touching = false;

    function pause() {
        resumeAt = performance.now() + 2000;
    }

    track.addEventListener('pointerdown', () => {
        touching = true;
        pause();
    }, { passive: true });

    function release() {
        if (!touching) return;
        touching = false;
        pause();
    }

    window.addEventListener('pointerup', release, { passive: true });
    window.addEventListener('pointercancel', release, { passive: true });
    track.addEventListener('wheel', pause, { passive: true });
    track.addEventListener('scrollend', () => {
        if (performance.now() < resumeAt) pause();
    });

    function animate(now) {
        const elapsed = Math.min(now - lastFrame, 50) / 1000;
        lastFrame = now;
        const loopWidth = Math.abs(copies[0].offsetLeft - originals[0].offsetLeft);
        const current = sign * track.scrollLeft;

        if (touching || now < resumeAt || track.querySelector('a:focus-visible') || !loopWidth) {
            position = current;
        } else {
            const pixelsPerSecond = desktop.matches ? 44 : 30;
            position = (Math.max(0, position) + pixelsPerSecond * elapsed) % loopWidth;
            track.scrollLeft = sign * position;
        }

        requestAnimationFrame(animate);
    }

    requestAnimationFrame(animate);
});


const heroSearch = document.querySelector('[data-hero-search]');

if (heroSearch) {
    const examples = [translate('bag'), translate('phone'), translate('laptop'), translate('keys'), translate('wallet'), translate('id_card'), translate('watch')];
    let currentExample = 0;

    window.setInterval(() => {
        if (document.hidden || heroSearch.value || document.activeElement === heroSearch) return;

        currentExample = (currentExample + 1) % examples.length;
        heroSearch.placeholder = translate('search_prompt', { example: examples[currentExample] });
    }, 2400);
}



document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const input = document.getElementById(button.dataset.passwordToggle);
    button.addEventListener('click', () => {
        const reveal = input.type === 'password';
        input.type = reveal ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(reveal));
        button.setAttribute('aria-label', translate(reveal ? 'hide_field' : 'show_field', { field: input.labels[0].textContent.trim() }));
        button.firstElementChild.className = reveal ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
    });
});


const messageAlert = document.querySelector('[data-message-alert]');
if (messageAlert) {
    const seen = new Set();
    let polling = false;
    messageAlert.querySelector('[data-message-dismiss]').addEventListener('click', () => {
        messageAlert.hidden = true;
    });

    let listVersion = 0;
    let renderedVersion = -1;
    let notificationRetryAt = 0;
    async function refreshMessages() {
        if (document.hidden || polling || Date.now() < notificationRetryAt) return;
        polling = true;
        const requestedVersion = listVersion;
        try {
            const response = await fetch(messageAlert.dataset.feed, { headers: { Accept: 'application/json' }, cache: 'no-store' });
            if (response.status === 429) {
                const retry = response.headers.get('Retry-After');
                const seconds = Number(retry);
                const until = retry && !Number.isFinite(seconds) ? Date.parse(retry) : Date.now() + (Number.isFinite(seconds) && seconds > 0 ? seconds : 60) * 1000;
                notificationRetryAt = Number.isFinite(until) ? Math.max(until, Date.now() + 1000) : Date.now() + 60000;
                return;
            }
            if (!response.ok || response.redirected) return;
            const data = await response.json();
            const list = document.querySelector('[data-notification-list]');
            if (list && (requestedVersion === listVersion && (renderedVersion !== listVersion || !list.closest('details')?.open))) {
                renderedVersion = requestedVersion;
                list.replaceChildren();
                (data.entries || []).forEach((entry) => {
                    const row = document.createElement('div');
                    row.className = 'notification-entry';
                    row.style.background = entry.read ? '' : '#edf5ef';
                    const content = document.createElement(entry.url ? 'a' : 'div');
                    if (entry.url) {
                        content.href = entry.url;
                        content.dataset.notificationRead = entry.read_url;
                    }
                    const title = document.createElement('strong');
                    title.textContent = entry.title;
                    const body = document.createElement('span');
                    body.textContent = entry.body;
                    content.append(title, body);
                    row.append(content);
                    const actions = document.createElement('div');
                    actions.className = 'flex gap-3 mt-2 text-xs';
                    const options = entry.read ? [[translate('delete'), 'DELETE', entry.delete_url]] : [[translate('make_read'), 'PATCH', entry.read_url], [translate('delete'), 'DELETE', entry.delete_url]];
                    options.forEach(([label, method, url]) => {
                        const button = document.createElement('button');
                        button.type = 'button';
                        button.textContent = label;
                        button.className = 'underline p-1';
                        button.addEventListener('click', async () => {
                            button.disabled = true;
                            try {
                                const response = await fetch(url, {
                                    method,
                                    headers: { Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                                });
                                if (!response.ok) throw new Error('Request failed');
                                listVersion++;
                                await refreshMessages();
                            } catch {
                                button.textContent = translate('action_failed');
                            } finally { button.disabled = false; }
                        });
                        actions.append(button);
                    });
                    row.append(actions);
                    list.append(row);
                });
                if (!list.children.length) {
                    const empty = document.createElement('p');
                    empty.textContent = translate('no_notifications_now');
                    list.append(empty);
                }
            }
            const badge = document.querySelector('[data-notification-count]');
            if (badge) {
                badge.textContent = data.count > 99 ? '99+' : data.count;
                badge.hidden = !data.count;
            }
            const latest = data.messages.find((message) => !seen.has(message.id));
            data.messages.forEach((message) => seen.add(message.id));
            if (latest && new URL(latest.url, location.origin).pathname !== location.pathname) {
                messageAlert.querySelector('[data-message-sender]').textContent = latest.sender;
                messageAlert.querySelector('[data-message-body]').textContent = latest.body;
                messageAlert.querySelector('[data-message-link]').href = latest.url;
                messageAlert.querySelector('[data-message-link]').dataset.notificationRead = latest.read_url;
                messageAlert.hidden = false;
            }
        } catch {
            // Retry on the next poll when the connection returns.
        } finally {
            polling = false;
        }
    }
    refreshMessages();
    setInterval(refreshMessages, 5000);
    document.addEventListener('visibilitychange', refreshMessages);
}


const chat = document.querySelector('[data-chat-url]');
if (chat) {
    let busy = false;
    setInterval(async () => {
        if (document.hidden || busy || chat.dataset.chatLive === 'false') return;
        busy = true;
        try {
            const response = await fetch(chat.dataset.chatUrl, { headers: { Accept: 'application/json' }, cache: 'no-store' });
            if (!response.ok || response.redirected) return;
            const data = await response.json();
            if (chat.innerHTML !== data.html) {
                const nearBottom = chat.scrollHeight - chat.clientHeight - chat.scrollTop < 80;
                const previousScroll = chat.scrollTop;
                chat.innerHTML = data.html;
                if (!nearBottom) chat.scrollTop = previousScroll;
                if (nearBottom) chat.scrollTop = chat.scrollHeight;
            }
        } catch {
            // Keep the existing conversation visible while offline.
        } finally { busy = false; }
    }, 4000);
}


const navMenus = [...document.querySelectorAll('details[name="site-navigation"]')];
function closeMenu(menu, restoreFocus) {
    menu.open = false;
    if (restoreFocus) menu.querySelector('summary').focus();
}
document.addEventListener('click', (event) => {
    for (const menu of navMenus) {
        if (menu.open && !menu.contains(event.target)) closeMenu(menu, menu.contains(document.activeElement));
    }
    const close = event.target.closest('[data-close-notifications]');
    if (close) closeMenu(close.closest('details'), true);
});
document.addEventListener('keydown', (event) => {
    const open = navMenus.find((menu) => menu.open);
    if (open && event.key === 'Escape') closeMenu(open, true);
});
const latestButton = document.querySelector('[data-chat-latest]');
if (chat && latestButton) {
    function updateLatest() {
        latestButton.hidden = chat.scrollHeight - chat.scrollTop - chat.clientHeight < 100;
    }
    chat.addEventListener('scroll', updateLatest, { passive: true });
    latestButton.addEventListener('click', () => chat.scrollTo({ top: chat.scrollHeight, behavior: 'smooth' }));
    updateLatest();
}

if (document.querySelector('[data-admin-charts]')) {
    import('./admin-charts.js').catch(() => {
        document.querySelectorAll('.admin-data-summary').forEach((details) => { details.open = true; });
        document.querySelectorAll('.admin-chart-wrap').forEach((chart) => { chart.hidden = true; });
    });
}


// Persist read state in the background; ordinary links keep native navigation.
document.addEventListener('click', (event) => {
    if (event.target.closest('button,form')) return;
    const link = event.target.closest('[data-notification-read]');
    if (!link || event.defaultPrevented || event.button !== 0) return;
    const destination = link.href || link.dataset.notificationDestination;
    const sameTab = !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey && link.target !== '_blank';
    if (!link.dataset.notificationPending) {
        link.dataset.notificationPending = 'true';
        fetch(link.dataset.notificationRead, {
            method: 'PATCH', keepalive: true,
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        }).then(async (response) => {
            if (!response.ok) return;
            const data = await response.json();
            document.querySelectorAll('[data-notification-count]').forEach((badge) => {
                badge.textContent = data.unread_count > 99 ? '99+' : data.unread_count;
                badge.hidden = !data.unread_count;
            });
            link.closest('.notification-entry')?.style.removeProperty('background');
            const card = link.closest('[data-notification-card]');
            card?.classList.remove('bg-primary-50/50');
            card?.querySelector('form')?.remove();
        }).catch(() => {
            // Navigation must remain available even if marking as read fails.
        }).finally(() => { delete link.dataset.notificationPending; });
    }
    if (!link.href && sameTab && destination) window.location.assign(destination);
});

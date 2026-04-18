/**
 * OTT — Pure JS notification system
 * No Pusher, no Firebase, no WebSocket infrastructure needed.
 * Uses: fetch polling + Web Audio API + Web Notification API
 */

const POLL_MS    = 8000;
const STORE_KEY  = 'ott_last_notif_id';

// ── Sound ─────────────────────────────────────────────────────────────────────
function beep(freq = 760, dur = 0.22) {
    try {
        const ctx  = new (window.AudioContext || window.webkitAudioContext)();
        const osc  = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.type = 'sine';
        osc.frequency.setValueAtTime(freq, ctx.currentTime);
        gain.gain.setValueAtTime(0.28, ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + dur);
        osc.start(ctx.currentTime);
        osc.stop(ctx.currentTime + dur);
        // second harmonic for a richer "ding"
        const osc2 = ctx.createOscillator();
        osc2.connect(gain);
        osc2.type = 'sine';
        osc2.frequency.setValueAtTime(freq * 1.5, ctx.currentTime);
        gain.gain.setValueAtTime(0.12, ctx.currentTime);
        osc2.start(ctx.currentTime);
        osc2.stop(ctx.currentTime + dur * 0.6);
    } catch (_) {}
}

// ── In-page toast ─────────────────────────────────────────────────────────────
function showToast(title, body, link) {
    const el = document.createElement('div');
    el.style.cssText = [
        'position:fixed', 'bottom:20px', 'right:20px', 'z-index:99999',
        'background:#111827', 'color:#fff', 'border-radius:16px',
        'padding:14px 16px', 'display:flex', 'align-items:flex-start',
        'gap:12px', 'max-width:340px', 'box-shadow:0 20px 60px rgba(0,0,0,.45)',
        'cursor:pointer', 'transition:opacity .4s',
        'animation:ottSlideIn .3s ease',
    ].join(';');

    el.innerHTML = `
        <div style="width:34px;height:34px;background:#f97316;border-radius:10px;
                    display:flex;align-items:center;justify-content:center;
                    flex-shrink:0;font-weight:800;font-size:11px;font-family:sans-serif;">OTT</div>
        <div style="flex:1;min-width:0">
            <p style="font-weight:700;font-size:13px;margin:0;font-family:sans-serif">${escHtml(title)}</p>
            <p style="font-size:12px;color:#9ca3af;margin:3px 0 0;font-family:sans-serif;line-height:1.4">${escHtml(body)}</p>
        </div>
        <button style="background:none;border:none;color:#6b7280;cursor:pointer;
                       font-size:16px;padding:0;line-height:1;flex-shrink:0">&times;</button>
    `;

    if (link) el.querySelector('div[style*="flex:1"]').addEventListener('click', () => location.href = link);
    el.querySelector('button').addEventListener('click', e => { e.stopPropagation(); el.remove(); });

    document.body.appendChild(el);
    setTimeout(() => { el.style.opacity = '0'; }, 4600);
    setTimeout(() => el.remove(), 5100);
}

// ── Browser notification ──────────────────────────────────────────────────────
function browserNotify(title, body, link) {
    if (typeof Notification === 'undefined' || Notification.permission !== 'granted') return;
    try {
        const n = new Notification(title, {
            body,
            icon: '/logo.jpeg',
            badge: '/logo.jpeg',
            tag: 'ott-notif',
            renotify: true,
        });
        if (link) n.onclick = () => { window.focus(); location.href = link; n.close(); };
        setTimeout(() => n.close(), 7000);
    } catch (_) {}
}

// ── Escape html ───────────────────────────────────────────────────────────────
function escHtml(s) {
    return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

// ── Poller ────────────────────────────────────────────────────────────────────
async function poll() {
    const lastId = parseInt(localStorage.getItem(STORE_KEY) || '0', 10);
    try {
        const res = await fetch(`/notifications/poll?after=${lastId}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            credentials: 'same-origin',
        });
        if (!res.ok) return;
        const data = await res.json();
        if (!Array.isArray(data.items) || !data.items.length) return;

        // Store the highest ID seen
        const maxId = Math.max(...data.items.map(n => n.id));
        localStorage.setItem(STORE_KEY, maxId);

        // Skip firing notifications on very first load (avoids replaying old ones)
        if (lastId === 0) return;

        data.items.forEach((notif, i) => {
            setTimeout(() => {
                beep(700 + i * 30);
                showToast(notif.title, notif.body, notif.link);
                browserNotify(notif.title, notif.body, notif.link);
            }, i * 700);
        });
    } catch (_) {}
}

// ── Init ──────────────────────────────────────────────────────────────────────
export function initNotificationPoller() {
    // Only run when a user is logged in
    if (!document.querySelector('meta[name="user-id"]')?.content) return;

    // Request permission on first user gesture (browsers require interaction)
    if (typeof Notification !== 'undefined' && Notification.permission === 'default') {
        document.addEventListener('click', () => {
            Notification.requestPermission();
        }, { once: true });
    }

    // Inject animation keyframe once
    if (!document.getElementById('ott-notif-style')) {
        const s = document.createElement('style');
        s.id = 'ott-notif-style';
        s.textContent = `@keyframes ottSlideIn{from{transform:translateX(110%);opacity:0}to{transform:translateX(0);opacity:1}}`;
        document.head.appendChild(s);
    }

    poll();
    setInterval(poll, POLL_MS);
}

import './bootstrap';

import Alpine from 'alpinejs';
import { initPushNotifications } from './notifications';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Alpine = Alpine;
Alpine.start();

// ─── Laravel Echo (Real-time WebSockets) ─────────────────────────────────────
window.Pusher = Pusher;
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    wsHost: import.meta.env.VITE_PUSHER_HOST ?? window.location.hostname,
    wsPort: import.meta.env.VITE_PUSHER_PORT ?? 6001,
    wssPort: import.meta.env.VITE_PUSHER_PORT ?? 443,
    forceTLS: (import.meta.env.VITE_PUSHER_SCHEME ?? 'https') === 'https',
    enabledTransports: ['ws', 'wss'],
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'mt1',
    disableStats: true,
});

// ─── Push Notifications ────────────────────────────────────────────────────
const userId = document.querySelector('meta[name="user-id"]')?.content;
if (userId) {
    initPushNotifications(userId);
}

// ─── Admin: Desktop notification sound on new messages ─────────────────────
window.addEventListener('justinex:notification', e => {
    const isAdmin = document.querySelector('meta[name="user-role"]')?.content === 'admin';
    if (isAdmin) {
        const toast = document.createElement('div');
        toast.className = 'fixed top-4 right-4 z-50 bg-gray-900 text-white px-5 py-4 rounded-2xl shadow-2xl flex items-start gap-3 max-w-sm';
        toast.innerHTML = `
            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0 font-black text-sm">J</div>
            <div>
                <p class="font-bold text-sm">${e.detail.title}</p>
                <p class="text-gray-300 text-xs mt-0.5">${e.detail.body}</p>
            </div>
        `;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 5000);
    }
});

/**
 * JustineX Push Notification Manager
 * Handles Firebase FCM registration for both users and admin.
 */

const firebaseConfig = {
    apiKey: import.meta.env.VITE_FIREBASE_API_KEY,
    authDomain: import.meta.env.VITE_FIREBASE_AUTH_DOMAIN,
    projectId: import.meta.env.VITE_FIREBASE_PROJECT_ID,
    messagingSenderId: import.meta.env.VITE_FIREBASE_MESSAGING_SENDER_ID,
    appId: import.meta.env.VITE_FIREBASE_APP_ID,
};
const vapidKey = import.meta.env.VITE_FIREBASE_VAPID_KEY;

export async function initPushNotifications(userId) {
    if (!('Notification' in window) || !('serviceWorker' in navigator)) return;
    if (!vapidKey || vapidKey === 'your_vapid_key') return; // not configured yet

    try {
        const { initializeApp } = await import('https://www.gstatic.com/firebasejs/9.0.0/firebase-app.js');
        const { getMessaging, getToken, onMessage } = await import('https://www.gstatic.com/firebasejs/9.0.0/firebase-messaging.js');

        const app = initializeApp(firebaseConfig);
        const messaging = getMessaging(app);

        const reg = await navigator.serviceWorker.register('/firebase-messaging-sw.js');
        // Pass config to the SW
        reg.active?.postMessage({ type: 'INIT_FIREBASE', config: firebaseConfig });

        const permission = await Notification.requestPermission();
        if (permission !== 'granted') return;

        const token = await getToken(messaging, { vapidKey, serviceWorkerRegistration: reg });

        if (token) {
            await fetch('/fcm-token', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ token, device_type: 'web' }),
            });
        }

        // Foreground messages — show browser notification + sound
        onMessage(messaging, payload => {
            const { title, body } = payload.notification;

            // Play a sound
            const audio = new Audio('/sounds/notification.mp3');
            audio.play().catch(() => {});

            // Show notification
            if (Notification.permission === 'granted') {
                new Notification(title, {
                    body,
                    icon: '/icons/icon-192.png',
                });
            }

            // Also show in-app toast
            window.dispatchEvent(new CustomEvent('justinex:notification', {
                detail: { title, body, data: payload.data }
            }));
        });

    } catch (err) {
        console.warn('Push notification setup failed:', err.message);
    }
}

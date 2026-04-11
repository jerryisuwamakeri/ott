importScripts('https://www.gstatic.com/firebasejs/9.0.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/9.0.0/firebase-messaging-compat.js');

// This file is auto-served at /firebase-messaging-sw.js
// Actual config values are injected at runtime via the web app
self.addEventListener('message', event => {
    if (event.data && event.data.type === 'INIT_FIREBASE') {
        firebase.initializeApp(event.data.config);
        const messaging = firebase.messaging();
        messaging.onBackgroundMessage(payload => {
            const { title, body } = payload.notification;
            self.registration.showNotification(title, {
                body,
                icon: '/icons/icon-192.png',
                badge: '/icons/icon-192.png',
                data: payload.data,
            });
        });
    }
});

// Handle notification click
self.addEventListener('notificationclick', event => {
    event.notification.close();
    const url = event.notification.data?.url || '/';
    event.waitUntil(clients.openWindow(url));
});

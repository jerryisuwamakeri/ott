import './bootstrap';
import { initNotificationPoller } from './notifications';

// Pure JS polling — no Pusher, no Firebase, no WebSocket server needed.
initNotificationPoller();

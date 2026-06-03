import axios from 'axios';
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

// Mendeteksi IP secara otomatis berdasarkan URL yang diketik di browser
const wsHost = window.location.hostname;
const wsPort = import.meta.env.VITE_REVERB_PORT ?? 8080;

console.log(`[Echo] Mencoba terhubung ke WebSocket di ws://${wsHost}:${wsPort}`);

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: wsHost,
    wsPort: wsPort,
    wssPort: wsPort,
    forceTLS: false,
    enabledTransports: ['ws', 'wss'],
    authEndpoint: '/broadcasting/auth',
});
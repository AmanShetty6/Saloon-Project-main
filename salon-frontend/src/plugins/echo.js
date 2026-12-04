import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

const echo = new Echo({
     broadcaster: 'pusher',
     key: import.meta.env.VITE_APP_PUSHER_KEY,
     wsHost: import.meta.env.VITE_APP_WS_HOST,
     wsPort: import.meta.env.VITE_APP_WS_PORT,
     cluster: import.meta.env.VITE_APP_PUSHER_CLUSTER,
     authEndpoint: 'http://localhost:8000/broadcasting/auth',
     forceTLS: false,
     disableStats: true,
     enabledTransports: ['ws', 'wss'],
     auth: {
       headers: {
         Authorization: `Bearer ${localStorage.getItem('auth_token')}`
       }
     }
   });
   
   export default echo;

// export default new Echo({
//   broadcaster: 'pusher',
//   key: 'local',
//   wsHost: '127.0.0.1',
//   wsPort: 6001,
//   forceTLS: false,
//   disableStats: true,
//   cluster: import.meta.env.VITE_APP_PUSHER_CLUSTER,
//   encrypted: false,
//   enabledTransports: ['ws', 'wss'],
//   authEndpoint: 'http://localhost:8000/broadcasting/auth',
//   auth: {
//     headers: {
//       Authorization: `Bearer ${localStorage.getItem('auth_token')}`,
//     },
//   },
// });


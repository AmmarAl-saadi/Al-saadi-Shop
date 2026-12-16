import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

declare global {
  interface Window {
    Pusher: typeof Pusher;
    Echo: Echo;
  }
}

export default defineNuxtPlugin(() => {
  if (process.server) return;

  window.Pusher = Pusher;

  const config = useRuntimeConfig();

  const echo = new Echo({
    broadcaster: 'pusher',
    key: 'b7a7fd87e57d26312010',
    cluster: 'ap2',
    forceTLS: true,
  });

  return {
    provide: {
      echo: echo
    }
  };
});

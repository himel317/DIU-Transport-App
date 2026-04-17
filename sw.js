self.addEventListener('install', (e) => {
  self.skipWaiting();
});

self.addEventListener('activate', (e) => {
  return self.clients.claim();
});

self.addEventListener('fetch', (e) => {
  // Simple pass-through fetch to satisfy PWA requirements
  e.respondWith(
    fetch(e.request).catch(() => {
      // Return a basic fallback if offline
      return new Response('You are offline. Please connect to the internet.');
    })
  );
});

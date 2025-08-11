self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open('vendor-app-cache').then((cache) => {
            return cache.addAll([
                '/index.php',
                '/css/style.css',
                '/js/app.js',
                '/uploads/icon-192.png'
            ]);
        })
    );
});

self.addEventListener('fetch', (event) => {
    event.respondWith(
        caches.match(event.request).then((response) => {
            return response || fetch(event.request);
        })
    );
});

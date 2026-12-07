/* sw.js - penghancur service worker lama.
   Versi aplikasi yang lampau memasang service worker dengan cache halaman;
   berkasnya sudah lama dihapus dari kode, tetapi peramban yang pernah
   berkunjung masih menyimpan dan menjalankannya - akibatnya halaman bisa
   terlawas (aset lama) atau jatuh ke halaman offline padahal server hidup.
   Berkas pengganti ini sengaja tidak menyimpan apa pun: begitu terpasang ia
   menghapus semua cache lama, melepas registrasinya sendiri, lalu menyerahkan
   kembali semua permintaan langsung ke server. */
self.addEventListener('install', function () {
  self.skipWaiting();
});

self.addEventListener('activate', function (event) {
  event.waitUntil((async function () {
    var nama = await caches.keys();
    await Promise.all(nama.map(function (n) { return caches.delete(n); }));
    await self.registration.unregister();
    var klien = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
    klien.forEach(function (c) { c.navigate(c.url).catch(function () {}); });
  })());
});

self.addEventListener('fetch', function () { /* tanpa intersepsi: semua langsung ke server */ });

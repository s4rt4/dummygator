// app.js - File JavaScript Utama (Minimalis)

$(document).ready(function() {
    console.log("DummyGator app initialized.");
    // Jika ada fungsi global atau setup tab yang kompleks, bisa ditambahkan di sini.
    // Untuk saat ini, logika utama ada di file js/ terpisah.

    // Cek awal apakah Faker dimuat (opsional, karena tiap modul juga mengecek)
    if (typeof window.faker === 'undefined') {
         console.warn("Faker library seems not loaded globally yet. Ensure it loads before module scripts.");
    }
});
// Pesan selamat datang di console browser
console.log("Website Laravel Lora berhasil dimuat!");

// Logika interaktif untuk tombol di halaman Portfolio
document.addEventListener("DOMContentLoaded", function() {
    const tombol = document.getElementById("btnAlert");
    if(tombol) {
        tombol.addEventListener("click", function() {
            alert("Halo! Terima kasih telah mengunjungi halaman kreasi saya.");
        });
    }
});
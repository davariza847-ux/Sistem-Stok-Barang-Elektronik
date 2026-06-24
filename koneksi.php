<?php

// ============================================================
// FILE: koneksi.php
// FUNGSI: Membuat koneksi ke database MySQL menggunakan MySQLi
// ============================================================

// mysqli_connect() menerima 4 parameter:
// 1. hostname server (localhost = server lokal)
// 2. username database (default XAMPP = "root")
// 3. password database (default XAMPP = "" / kosong)
// 4. nama database yang digunakan
$conn = mysqli_connect("localhost", "root", "", "toko_elektronik");

// Cek apakah koneksi berhasil atau tidak
// Jika gagal, tampilkan pesan error dan hentikan eksekusi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Mengatur encoding karakter koneksi ke UTF-8
// Agar karakter seperti huruf Indonesia (é, ñ, dll) tidak error
mysqli_set_charset($conn, "utf8");
?>

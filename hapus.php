<?php

// ============================================================
// FILE: hapus.php
// FUNGSI: Menghapus satu baris data barang dari database
//         berdasarkan idbarang yang dikirim melalui URL (?id=...)
// ============================================================

// Sertakan file koneksi agar variabel $conn tersedia
include 'koneksi.php';

// Validasi: pastikan parameter 'id' ada di URL sebelum diproses
// Jika tidak ada, hentikan eksekusi dengan pesan error
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan!");
}

// Ambil nilai id dari parameter URL
$id = $_GET['id'];

// Konversi $id ke integer (angka bulat) menggunakan intval()
// Ini mencegah SQL Injection karena hanya angka yang lolos
// Contoh: intval("5; DROP TABLE barang") → 5
$id = intval($id);

// Validasi tambahan: id harus lebih dari 0 agar tidak menghapus data sembarangan
if ($id <= 0) {
    die("ID tidak valid!");
}

// Susun query DELETE untuk menghapus baris dengan idbarang tertentu
$query = "DELETE FROM barang WHERE idbarang = $id";

// Jalankan query ke database
mysqli_query($conn, $query);

// Cek apakah ada error saat query dijalankan
if (mysqli_error($conn)) {
    die("Error hapus data: " . mysqli_error($conn));
}

// mysqli_affected_rows() mengembalikan jumlah baris yang terpengaruh query
// Jika > 0 berarti ada data yang berhasil dihapus
if (mysqli_affected_rows($conn) > 0) {
    // Redirect ke index.php dengan pesan sukses di URL
    header("Location: index.php?pesan=hapus_berhasil");
} else {
    // Jika tidak ada baris yang terhapus (id tidak ditemukan di database)
    header("Location: index.php?pesan=hapus_gagal");
}

// Hentikan eksekusi script setelah redirect
// Tanpa exit, kode di bawah header() masih bisa ikut dieksekusi
exit;
?>

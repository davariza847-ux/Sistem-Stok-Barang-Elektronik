<?php

// ============================================================
// FILE: fungsi.php
// FUNGSI: Berisi fungsi-fungsi untuk operasi CRUD ke database
//         Saat ini berisi fungsi tambahBarang()
// ============================================================

// Sertakan file koneksi agar variabel $conn tersedia di fungsi ini
include 'koneksi.php';

// -----------------------------------------------------------
// FUNGSI: tambahBarang()
// PARAMETER:
//   $namabarang → nama produk yang ingin ditambahkan
//   $kategori   → kategori produk (Laptop, Mouse, dll)
//   $stok       → jumlah stok awal
//   $keterangan → deskripsi tambahan produk
// RETURN: void (tidak mengembalikan nilai)
// -----------------------------------------------------------
function tambahBarang($namabarang, $kategori, $stok, $keterangan) {

    // Gunakan $conn dari scope global karena fungsi tidak bisa akses
    // variabel luar secara langsung tanpa kata kunci 'global'
    global $conn;

    // Bersihkan setiap input dari karakter berbahaya
    // mysqli_real_escape_string() mencegah SQL Injection
    $namabarang = mysqli_real_escape_string($conn, $namabarang);
    $kategori   = mysqli_real_escape_string($conn, $kategori);
    $keterangan = mysqli_real_escape_string($conn, $keterangan);

    // Pastikan stok berupa angka bulat (integer) agar aman dimasukkan ke kolom INT
    $stok = (int) $stok;

    // Susun query INSERT untuk menambah satu baris baru ke tabel barang
    // Nama kolom 'Kategori' pakai K besar sesuai struktur tabel di database
    $query = "INSERT INTO barang (namabarang, Kategori, stokbarang, keterangan)
              VALUES ('$namabarang', '$kategori', '$stok', '$keterangan')";

    // Jalankan query ke database
    mysqli_query($conn, $query);

    // Cek apakah ada error saat query dijalankan
    // mysqli_error() mengembalikan string kosong jika tidak ada error
    if (mysqli_error($conn)) {
        // Jika ada error, tampilkan pesan dan hentikan eksekusi
        die("Error tambah data: " . mysqli_error($conn));
    }
}
?>

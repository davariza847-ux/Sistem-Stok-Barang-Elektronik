<?php

// ============================================================
// FILE: array.php
// FUNGSI: Mengambil data barang dari database dan mengembalikannya
//         sebagai array PHP. Mendukung fitur pencarian (search).
// ============================================================

// Menghubungkan file koneksi agar variabel $conn tersedia
include 'koneksi.php';

// Fungsi ambilArray() menerima satu parameter opsional: $keyword
// Jika $keyword diisi → query akan filter data sesuai keyword
// Jika $keyword kosong/null → query akan ambil semua data
function ambilArray($keyword = null) {

    // Menggunakan variabel $conn dari scope global (dari koneksi.php)
    global $conn;

    if ($keyword) {
        // Bersihkan keyword dari karakter berbahaya untuk mencegah SQL Injection
        $keyword = mysqli_real_escape_string($conn, $keyword);

        // Query SELECT dengan filter LIKE pada 3 kolom:
        // namabarang, Kategori (K besar sesuai database), dan keterangan
        // Tanda % di kiri-kanan berarti "mengandung" keyword
        $query = "SELECT * FROM barang 
                  WHERE namabarang LIKE '%$keyword%' 
                  OR Kategori LIKE '%$keyword%'
                  OR keterangan LIKE '%$keyword%'";
    } else {
        // Jika tidak ada keyword, ambil seluruh data tanpa filter
        $query = "SELECT * FROM barang";
    }

    // Jalankan query ke database menggunakan koneksi $conn
    $result = mysqli_query($conn, $query);

    // Jika query gagal (misalnya tabel tidak ada), tampilkan error dan stop
    if (!$result) {
        die("Query error: " . mysqli_error($conn));
    }

    // Siapkan array kosong sebagai wadah data
    $data = [];

    // Loop: ambil setiap baris hasil query satu per satu
    // mysqli_fetch_assoc() mengembalikan baris sebagai array asosiatif
    // (key = nama kolom, value = nilai kolom)
    while ($row = mysqli_fetch_assoc($result)) {
        // Tambahkan baris ke array $data
        $data[] = $row;
    }

    // Kembalikan array berisi semua data barang ke pemanggil fungsi
    return $data;
}
?>

<?php

// ============================================================
// FILE: proses.php
// FUNGSI: Memproses data dari form tambah barang di index.php
//         lalu memanggil fungsi tambahBarang() dari fungsi.php
// ============================================================

// Sertakan fungsi.php — di dalamnya sudah ada include koneksi.php
// sehingga tidak perlu include koneksi.php lagi di sini
include 'fungsi.php';

// Cek apakah tombol submit sudah ditekan
// isset() mengembalikan TRUE jika variabel ada dan tidak NULL
// $_POST['submit'] ada karena tombol HTML punya atribut name="submit"
if (isset($_POST['submit'])) {

    // Ambil nilai dari setiap field form menggunakan $_POST
    // trim() menghapus spasi di awal dan akhir string
    $nama       = trim($_POST['nama']);
    $kategori   = trim($_POST['kategori']);
    $stok       = $_POST['stok'];       // angka, tidak perlu trim
    $keterangan = trim($_POST['keterangan']);

    // Panggil fungsi tambahBarang() dengan data yang sudah diambil
    // Fungsi ini akan menjalankan query INSERT ke database
    tambahBarang($nama, $kategori, $stok, $keterangan);

    // Setelah data berhasil disimpan, redirect ke halaman utama
    // header("Location: ...") mengirim perintah redirect ke browser
    // exit; wajib dipanggil setelah header() agar script berhenti
    header("Location: index.php?pesan=tambah_berhasil");
    exit;
}
?>

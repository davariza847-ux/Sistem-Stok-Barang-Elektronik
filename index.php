<?php

// ============================================================
// FILE: index.php
// FUNGSI: Halaman utama — menampilkan form tambah barang,
//         kotak pencarian, tombol print, dan tabel data barang
// ============================================================

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Stok Barang Elektronik</title>

    <!-- Menghubungkan file CSS untuk mengatur tampilan halaman -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <!-- ── JUDUL HALAMAN ─────────────────────────────────── -->
    <h2>📦 Sistem Stok Barang Elektronik</h2>

    <!-- ── NOTIFIKASI PESAN ──────────────────────────────── -->
    <?php
    // Cek apakah ada parameter 'pesan' di URL (dikirim dari file lain via redirect)
    // Contoh URL: index.php?pesan=tambah_berhasil
    if (isset($_GET['pesan'])) {
        switch ($_GET['pesan']) {
            case 'tambah_berhasil':
                echo "<div class='notif sukses'>✅ Data berhasil ditambahkan!</div>";
                break;
            case 'edit_berhasil':
                echo "<div class='notif info'>✏️ Data berhasil diupdate!</div>";
                break;
            case 'hapus_berhasil':
                echo "<div class='notif hapus'>🗑️ Data berhasil dihapus!</div>";
                break;
            case 'hapus_gagal':
                echo "<div class='notif gagal'>⚠️ Hapus gagal: data tidak ditemukan.</div>";
                break;
        }
    }
    ?>

    <!-- ── BAR ATAS: SEARCH + TOMBOL PRINT ──────────────── -->
    <!--
        Menggunakan class 'bar-atas' agar search dan tombol print
        tampil sejajar (horizontal) menggunakan flexbox di CSS
    -->
    <div class="bar-atas">

        <!-- Form pencarian — method GET agar keyword muncul di URL -->
        <form method="GET">
            <?php
            // Ambil keyword dari URL agar tetap tampil setelah search ditekan
            // Jika belum pernah search, nilai default = string kosong ''
            $keyword_val = isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '';
            ?>
            <input type="text" name="keyword" placeholder="🔍 Cari barang..." value="<?= $keyword_val ?>">
            <button type="submit">Search</button>
        </form>

        <!-- Tombol Print — memanggil fungsi print() bawaan browser -->
        <!-- window.print() akan membuka dialog cetak browser -->
        <!-- CSS @media print di style.css akan menyembunyikan elemen yang tidak perlu -->
        <button class="btn-print" onclick="window.print()">🖨️ Print</button>

    </div>

    <!-- ── FORM TAMBAH DATA ──────────────────────────────── -->
    <!--
        action="proses.php" → data dikirim ke proses.php
        method="POST" → data tidak terlihat di URL
        class="form-tambah" → layout grid 2 kolom dari CSS
    -->
    <form action="proses.php" method="POST" class="form-tambah">

        <!-- Kelompok field Nama Barang -->
        <div class="form-group">
            <label>Nama Barang</label>
            <!-- required → field wajib diisi sebelum bisa submit -->
            <input type="text" name="nama" placeholder="Contoh: Laptop Asus" required>
        </div>

        <!-- Kelompok field Kategori -->
        <div class="form-group">
            <label>Kategori</label>
            <!-- Dropdown pilihan kategori sesuai nilai di database -->
            <select name="kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="Laptop">Laptop</option>
                <option value="Aksesoris">Aksesoris</option>
                <option value="Peripheral">Peripheral</option>
                <option value="Mouse">Mouse</option>
                <option value="Barang rumah tangga">Barang rumah tangga</option>
            </select>
        </div>

        <!-- Kelompok field Stok -->
        <div class="form-group">
            <label>Stok</label>
            <!-- type="number" dan min="0" agar hanya angka positif yang diterima -->
            <input type="number" name="stok" placeholder="Contoh: 10" min="0" required>
        </div>

        <!-- Kelompok field Keterangan -->
        <div class="form-group">
            <label>Keterangan</label>
            <input type="text" name="keterangan" placeholder="Contoh: baru/garansi" required>
        </div>

        <!-- Tombol submit span 2 kolom penuh (class full-width di CSS) -->
        <div class="full-width">
            <!-- name="submit" dideteksi oleh proses.php via isset($_POST['submit']) -->
            <button type="submit" name="submit">➕ Tambah Data</button>
        </div>

    </form>

    <!-- ── TABEL DATA BARANG ──────────────────────────────── -->
    <table>
        <!-- thead = bagian header tabel -->
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <!-- tbody = bagian isi tabel, diisi oleh looping.php -->
        <tbody>
            <?php
            // Include looping.php yang meng-generate semua baris <tr> data barang
            // looping.php membaca $_GET['keyword'] untuk filter pencarian
            include 'looping.php';
            ?>
        </tbody>
    </table>

</div><!-- akhir .container -->

</body>
</html>

<?php

// ============================================================
// FILE: edit.php
// FUNGSI: Menampilkan form edit data barang dan memproses update
//         GET  → tampilkan form berisi data lama
//         POST → proses update ke database
// ============================================================

include 'koneksi.php';

// ── BAGIAN 1: Ambil data lama berdasarkan id dari URL ─────

// Validasi: pastikan parameter 'id' ada di URL
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan!");
}

// Paksa id jadi integer agar aman (cegah SQL Injection)
$id = intval($_GET['id']);

// Query SELECT untuk mengambil data barang yang ingin diedit
$result = mysqli_query($conn, "SELECT * FROM barang WHERE idbarang = $id");

if (!$result) {
    die("Query error: " . mysqli_error($conn));
}

// Ambil satu baris data sebagai array asosiatif (key = nama kolom)
$data = mysqli_fetch_assoc($result);

// Jika id tidak ditemukan di database
if (!$data) {
    die("Data tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Barang</title>
    <!-- Pakai style.css yang sama dengan index.php -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>✏️ Edit Barang</h2>

    <!--
        Form action="" → submit ke file yang sama (edit.php)
        method="POST" → data dikirim lewat body
        class="form-edit" → styling dari style.css
    -->
    <form action="" method="POST" class="form-edit">

        <!-- Input hidden menyimpan id — tidak tampil tapi ikut terkirim saat submit -->
        <input type="hidden" name="id" value="<?= htmlspecialchars($data['idbarang']); ?>">

        <label>Nama Barang</label>
        <!-- value diisi data lama agar langsung bisa diedit -->
        <input type="text" name="nama" value="<?= htmlspecialchars($data['namabarang']); ?>" required>

        <label>Kategori</label>
        <!--
            Setiap option dicek: jika sama dengan data lama → tambah 'selected'
            Kolom 'Kategori' pakai K besar sesuai database
        -->
        <select name="kategori">
            <option value="Laptop"               <?= $data['Kategori'] == 'Laptop'               ? 'selected' : ''; ?>>Laptop</option>
            <option value="Aksesoris"            <?= $data['Kategori'] == 'Aksesoris'            ? 'selected' : ''; ?>>Aksesoris</option>
            <option value="Peripheral"           <?= $data['Kategori'] == 'Peripheral'           ? 'selected' : ''; ?>>Peripheral</option>
            <option value="Mouse"                <?= $data['Kategori'] == 'Mouse'                ? 'selected' : ''; ?>>Mouse</option>
            <option value="Barang rumah tangga"  <?= $data['Kategori'] == 'Barang rumah tangga'  ? 'selected' : ''; ?>>Barang rumah tangga</option>
        </select>

        <label>Stok</label>
        <!-- min="0" mencegah stok negatif -->
        <input type="number" name="stok" value="<?= htmlspecialchars($data['stokbarang']); ?>" required min="0">

        <label>Keterangan</label>
        <input type="text" name="keterangan" value="<?= htmlspecialchars($data['keterangan']); ?>" required>

        <br><br>

        <!-- Tombol update — name="update" dideteksi oleh isset($_POST['update']) di bawah -->
        <button type="submit" name="update">💾 Update</button>

        <!-- Tombol batal kembali ke halaman utama -->
        <a href="index.php"><button type="button">✖ Batal</button></a>

    </form>

</div>

</body>
</html>

<?php

// ── BAGIAN 2: Proses UPDATE ke database ───────────────────

// Cek apakah tombol update sudah ditekan
if (isset($_POST['update'])) {

    // Ambil dan bersihkan semua input dari form
    $id         = intval($_POST['id']);                                         // paksa integer
    $nama       = mysqli_real_escape_string($conn, trim($_POST['nama']));       // cegah SQL Injection
    $kategori   = mysqli_real_escape_string($conn, trim($_POST['kategori']));
    $stok       = (int) $_POST['stok'];                                        // cast ke integer
    $keterangan = mysqli_real_escape_string($conn, trim($_POST['keterangan']));

    // Susun query UPDATE
    // Kolom 'Kategori' pakai K besar sesuai database
    // Tidak ada koma sebelum WHERE (bug lama sudah diperbaiki)
    $query = "UPDATE barang SET 
                namabarang  = '$nama',
                Kategori    = '$kategori',
                stokbarang  = '$stok',
                keterangan  = '$keterangan'
              WHERE idbarang = $id";

    mysqli_query($conn, $query);

    // Cek jika ada error setelah query dijalankan
    if (mysqli_error($conn)) {
        die("Error update: " . mysqli_error($conn));
    }

    // Redirect ke halaman utama dengan pesan sukses
    // exit wajib setelah header() agar script berhenti
    header("Location: index.php?pesan=edit_berhasil");
    exit;
}
?>

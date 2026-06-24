<?php

// ============================================================
// FILE: looping.php
// FUNGSI: Menampilkan seluruh data barang dari database
//         dalam bentuk baris-baris tabel HTML (<tr>)
//         Di-include dari dalam <tbody> di index.php
// ============================================================

// Sertakan array.php yang berisi fungsi ambilArray()
include 'array.php';

// Ambil keyword dari URL jika ada (untuk fitur pencarian)
// Jika tidak ada parameter 'keyword' di URL, gunakan null (tampil semua)
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : null;

// Panggil fungsi ambilArray() — hasilnya array berisi data barang
$data = ambilArray($keyword);

// $no = nomor urut baris yang ditampilkan di kolom pertama tabel
$no = 1;

// Jika array $data kosong, tampilkan pesan "tidak ditemukan"
if (empty($data)) {
    // colspan="6" agar pesan span seluruh lebar tabel (6 kolom)
    echo "<tr><td colspan='6' style='text-align:center; padding:20px; color:#888;'>
            Data tidak ditemukan.
          </td></tr>";
} else {

    // Loop setiap elemen array $data
    // $row = satu baris data barang (array asosiatif)
    foreach ($data as $row) {

        // Cetak baris tabel untuk setiap barang
        // htmlspecialchars() mencegah XSS — mengubah karakter < > & menjadi aman
        // Kolom 'Kategori' pakai K besar sesuai nama kolom di database
        echo "<tr>
            <td>" . $no++ . "</td>
            <td>" . htmlspecialchars($row['namabarang'])  . "</td>
            <td>" . htmlspecialchars($row['Kategori'])    . "</td>
            <td>" . htmlspecialchars($row['stokbarang'])  . "</td>
            <td>" . htmlspecialchars($row['keterangan'])  . "</td>
            <td>
                <!-- class='btn-edit' → tombol biru dari style.css -->
                <a href='edit.php?id=" . $row['idbarang'] . "' class='btn-edit'>✏️ Edit</a>

                <!-- class='btn-hapus' → tombol merah dari style.css -->
                <!-- onclick confirm() → minta konfirmasi sebelum hapus -->
                <a href='hapus.php?id=" . $row['idbarang'] . "' class='btn-hapus'
                   onclick=\"return confirm('Yakin mau hapus data ini?')\">🗑️ Hapus</a>
            </td>
        </tr>";
    }
}
?>

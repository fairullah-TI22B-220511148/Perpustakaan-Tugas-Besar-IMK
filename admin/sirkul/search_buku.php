<?php
include "inc/koneksi.php"; // Sesuaikan dengan file koneksi Anda

$searchTerm = $_GET['']; // Ambil kata kunci pencarian

$query = "SELECT * FROM tb_buku WHERE judul_buku LIKE '%$searchTerm%' OR id_buku LIKE '%$searchTerm%'";
$hasil = mysqli_query($koneksi, $query);

$data = [];
while ($row = mysqli_fetch_assoc($hasil)) {
    $data[] = [
        'id' => $row['id_buku'],
        'text' => $row['id_buku'] . ' - ' . $row['judul_buku'] . ' - Rp. ' . $row['biaya_sewa'] . ' - Stok = ' . $row['stok'],
    ];
}

echo json_encode($data);
?>
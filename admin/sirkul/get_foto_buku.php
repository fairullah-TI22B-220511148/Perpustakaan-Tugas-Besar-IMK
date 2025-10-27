<?php
include "inc/koneksi.php"; // Sesuaikan dengan nama file koneksi Anda

if (isset($_GET['id_buku'])) {
    $id_buku = $_GET['id_buku'];
    $query = "SELECT foto_buku FROM tb_buku WHERE id_buku = '$id_buku'";
    $result = mysqli_query($koneksi, $query);
    $row = mysqli_fetch_assoc($result);
    echo $row['foto'];
}
?>
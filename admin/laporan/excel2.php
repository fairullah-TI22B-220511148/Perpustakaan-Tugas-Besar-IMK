<?php
require '../../vendor/autoload.php'; // Sesuaikan path autoload jika perlu
$mpdf = new \Mpdf\Mpdf();

// Load file koneksi.php
include "../../inc/koneksi.php";

$sql = mysqli_query($koneksi, "SELECT tb_sirkulasi.id_buku, 
    tb_buku.judul_buku,
    tb_buku.biaya_sewa, 
    tb_anggota.id_anggota,
    tb_anggota.nama,
    tb_sirkulasi.id_sk,
    tb_sirkulasi.tgl_pinjam,
    tb_sirkulasi.tgl_kembali,
    tb_sirkulasi.tgl_dikembalikan,
    if(datediff(now(), tb_sirkulasi.tgl_kembali)<=0,0,datediff(now(), tb_sirkulasi.tgl_kembali)) telat_pengembalian 
    FROM tb_sirkulasi 
    JOIN tb_anggota ON tb_anggota.id_anggota = tb_sirkulasi.id_anggota 
    JOIN tb_buku ON tb_buku.id_buku = tb_sirkulasi.id_buku 
    WHERE tb_sirkulasi.status = 'KEM'
    ORDER BY id_anggota");

$no = null;
$total_denda = null;
$tarif_denda = 7500;
$total_pendapatan = null;
$total_penghasilan = null;



$html = '<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8"/>
    <title>Laporan Perpustakaan - Laporan Sirkulasi</title>
    <style type="text/css">
                <img src="image.png" width=67 height=69>
        body, div, table, thead, tbody, tfoot, tr, th, td, p { font-family: "Calibri"; font-size: x-small; }
        a.comment-indicator:hover + comment { background: #ffd; position: absolute; display: block; border: 1px solid black; padding: 0.5em; } 
        a.comment-indicator { background: red; display: inline-block; border: 1px solid black; width: 0.5em; height: 0.5em; } 
        comment { display: none; } 
        
    </style>
    
</head>
<body>
<table align="left" cellspacing="0" border="0">
    <colgroup span="9" width="107"></colgroup>
    <tr>
        <td colspan="9" height="36" align="center" bgcolor="#333399"><b><font size="4" color="#FFFFFF">Laporan Perpustakaan</font></b></td>
    </tr>
    <tr>
        <td colspan="9" height="36" align="center" bgcolor="#333399"><b><font size="4" color="#FFFFFF">Laporan Sirkulasi</font></b></td>
    </tr>
    <tr>
        <th style="border: 1px solidrgb(255, 255, 255); text-align: center; background-color: #333399; color: #FFFFFF;">No</th>
        <th style="border: 1px solid #000000; text-align: center; background-color: #333399; color: #FFFFFF;">ID SKL</th>
        <th style="border: 1px solid #000000; text-align: center; background-color: #333399; color: #FFFFFF;">Buku</th>
        <th style="border: 1px solid #000000; text-align: center; background-color: #333399; color: #FFFFFF;">Peminjam</th>
        <th style="border: 1px solid #000000; text-align: center; background-color: #333399; color: #FFFFFF;">Tgl Pinjam</th>
        <th style="border: 1px solid #000000; text-align: center; background-color: #333399; color: #FFFFFF;">Jatuh Tempo</th>
        <th style="border: 1px solid #000000; text-align: center; background-color: #333399; color: #FFFFFF;">Tgl Dikembalikan</th>
        <th style="border: 1px solid #000000; text-align: center; background-color: #333399; color: #FFFFFF;">Biaya Sewa</th>
        <th style="border: 1px solid #000000; text-align: center; background-color: #333399; color: #FFFFFF;">Denda</th>
    </tr>';

if (mysqli_num_rows($sql) > 0) {
    while ($data = mysqli_fetch_array($sql, MYSQLI_ASSOC)) {
        $no++;
        $total_denda += ($data['telat_pengembalian'] * $tarif_denda);
        $total_pendapatan += $data['biaya_sewa'];
        $total_penghasilan = $total_pendapatan + $total_denda;

        $html .= '<tr>
            <td style="border: 1px solid #000000; text-align: center;">' . $no . '</td>
            <td style="border: 1px solid #000000; text-align: center;">' . $data['id_sk'] . '</td>
            <td style="border: 1px solid #000000; text-align: center;">' . $data['judul_buku'] . '</td>
            <td style="border: 1px solid #000000; text-align: center;">' . $data['nama'] . '</td>
            <td style="border: 1px solid #000000; text-align: center;">' . date_format(new DateTime($data['tgl_pinjam']), 'd/M/Y') . '</td>
            <td style="border: 1px solid #000000; text-align: center;">' . date_format(new DateTime($data['tgl_kembali']), 'd/M/Y') . '</td>
            <td style="border: 1px solid #000000; text-align: center;">' . date_format(new DateTime($data['tgl_dikembalikan']), 'd/M/Y') . '</td>
            <td style="border: 1px solid #000000; text-align: center;">' . $data['biaya_sewa'] . '</td>
            <td style="border: 1px solid #000000; text-align: center;">Rp. ' . number_format($data['telat_pengembalian'] * $tarif_denda, 0, ',', '.') . '</td>
        </tr>';
    }
} else {
    $html .= '<tr><td colspan="9" style="border: 1px solid #000000; text-align: center;">Data tidak ada</td></tr>';
}

$html .= '<tr>
    <td colspan="6" style="border: 1px solid #000000; text-align: right; padding-right: 0.90cm; background-color: #CCFFCC;">
        <b>Total Pendapatan</b>
    </td>
    <td colspan="3" style="border: 1px solid #000000; text-align: center; background-color: #CCFFCC;">
        <b>Rp. ' . number_format($total_pendapatan, 0, ',', '.') . '</b>
    </td>
</tr>
<tr>
    <td colspan="6" style="border: 1px solid #000000; text-align: right; padding-right: 0.90cm; background-color: #CCFFCC;">
        <b>Total Denda</b>
    </td>
    <td colspan="3" style="border: 1px solid #000000; text-align: center; background-color: #CCFFCC;">
        <b>Rp. ' . number_format($total_denda, 0, ',', '.') . '</b>
    </td>
</tr>
<tr>
    <td colspan="6" style="border: 1px solid #000000; text-align: right; padding-right: 0.90cm; background-color: #CCFFCC;">
        <b>Total Penghasilan</b>
    </td>
    <td colspan="3" style="border: 1px solid #000000; text-align: center; background-color: #CCFFCC;">
        <b>Rp. ' . number_format($total_penghasilan, 0, ',', '.') . '</b>
    </td>
</tr>
</table>

</body>
</html>';

$mpdf->WriteHTML($html);
$mpdf->Output('Laporan_Sirkulasi1.pdf', 'I');
?>
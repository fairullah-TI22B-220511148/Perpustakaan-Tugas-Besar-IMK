<!DOCTYPE html>
<html>

<head>
    <title>Laporan Perpustakaan - Laporan Sirkulasi</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f9;
            color: #333;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #2c3e50;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .header img {
            width: 100px;
            height: 100px;
            margin-right: 20px;
            border-radius: 50%;
            border: 3px solid #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .header h1, .header h2 {
            margin: 0;
            color: #fff;
        }

        .header h1 {
            font-size: 28px;
            font-weight: bold;
        }

        .header h2 {
            font-size: 20px;
            font-weight: normal;
            margin-top: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #2c3e50;
            color: #fff;
            font-weight: bold;
            text-transform: uppercase;
        }

        td {
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .total-row {
            background-color: #e8f5e9;
            font-weight: bold;
        }

        .total-row td {
            border-bottom: none;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>

<body onload="window.print()" style="font-family: Quicksand, sans-serif;">
    <!-- Header dengan Logo dan Judul -->
    <div class="header">
        <img src="admin/laporan/image.png" alt="Logo Perpustakaan">
        <div>
            <h1>Laporan Perpustakaan</h1>
            <h2>Laporan Sirkulasi</h2>
        </div>
    </div>

    <!-- Tabel Laporan -->
    <?php
    // Load file koneksi.php
    include "inc/koneksi.php";

    // Check if the connection was successful
    if ($koneksi->connect_error) {
        die("Connection failed: " . $koneksi->connect_error);
    }

    $sql = mysqli_query($koneksi, "SELECT tb_sirkulasi.id_buku, 
    tb_buku.judul_buku,
    tb_buku.biaya_sewa, 
    tb_anggota.id_anggota,
    tb_anggota.nama,
    tb_sirkulasi.id_sk,
    tb_sirkulasi.tgl_pinjam,
    tb_sirkulasi.tgl_kembali,
    tb_sirkulasi.tgl_dikembalikan,
    IF(DATEDIFF(NOW(), tb_sirkulasi.tgl_kembali) <= 0, 0, DATEDIFF(NOW(), tb_sirkulasi.tgl_kembali)) AS telat_pengembalian 
    FROM tb_sirkulasi 
    JOIN tb_anggota ON tb_anggota.id_anggota = tb_sirkulasi.id_anggota 
    JOIN tb_buku ON tb_buku.id_buku = tb_sirkulasi.id_buku 
    WHERE tb_sirkulasi.status = 'KEM'
    ORDER BY id_anggota");

    $no = 0;
    $total_denda = 0;
    $tarif_denda = 1000;
    $total_pendapatan = 0;
    $total_penghasilan = 0;
    ?>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID SKL</th>
                <th>Buku</th>
                <th>Peminjam</th>
                <th>Tgl Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Tgl Dikembalikan</th>
                <th>Biaya Sewa</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($sql) > 0) {
                while ($data = mysqli_fetch_assoc($sql)) {
                    $no++;
                    $total_denda += ($data['telat_pengembalian'] * $tarif_denda);
                    $total_pendapatan += $data['biaya_sewa'];
                    $total_penghasilan = $total_pendapatan + $total_denda;
                    echo '<tr>
                            <td>' . $no . '</td>
                            <td>' . $data['id_sk'] . '</td>
                            <td>' . $data['judul_buku'] . '</td>
                            <td>' . $data['nama'] . '</td>
                            <td>' . date_format(new DateTime($data['tgl_pinjam']), 'd/M/Y') . '</td>
                            <td>' . date_format(new DateTime($data['tgl_kembali']), 'd/M/Y') . '</td>
                            <td>' . date_format(new DateTime($data['tgl_dikembalikan']), 'd/M/Y') . '</td>
                            <td>Rp. ' . number_format($data['biaya_sewa'], 0, ',', '.') . '</td>
                            <td>Rp. ' . number_format($data['telat_pengembalian'] * $tarif_denda, 0, ',', '.') . '</td>
                          </tr>';
                }
            } else {
                echo "<tr><td colspan='9'>Data tidak ada</td></tr>";
            }
            ?>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="7" class="text-right">Total Pendapatan</td>
                <td colspan="2">Rp. <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></td>
            </tr>
            <tr class="total-row">
                <td colspan="7" class="text-right">Total Denda</td>
                <td colspan="2">Rp. <?php echo number_format($total_denda, 0, ',', '.'); ?></td>
            </tr>
            <tr class="total-row">
                <td colspan="7" class="text-right">Total Penghasilan</td>
                <td colspan="2">Rp. <?php echo number_format($total_penghasilan, 0, ',', '.'); ?></td>
            </tr>
        </tfoot>
    </table>
    <script>
        function printDiv(divName) {
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
        }
    </script>
    

    <!-- Footer -->
    <div class="footer">
        &copy; <?php echo date("Y"); ?> Perpustakaan. All rights reserved.
    </div>
</body>

</html>
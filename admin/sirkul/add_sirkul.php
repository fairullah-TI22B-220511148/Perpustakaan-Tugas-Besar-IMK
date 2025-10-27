<?php
// kode 9 digit
$jmlh = 1;
$carikode = mysqli_query($koneksi, "SELECT id_sk FROM tb_sirkulasi ORDER BY id_sk DESC");
$datakode = mysqli_fetch_array($carikode);
$kode = $datakode['id_sk'] ?? '';
$urut = substr($kode, 1, 3);
$tambah = (int)$urut + 1;

if (strlen($tambah) == 1) {
    $format = "S" . "00" . $tambah;
} elseif (strlen($tambah) == 2) {
    $format = "S" . "0" . $tambah;
} else {
    $format = "S" . $tambah;
}
?>

<section class="content-header">
	<h1>
		Sirkulasi
		<small>Buku</small>
	</h1>
	<ol class="breadcrumb">
		<li>
			<a href="index.php">
				<i class="fa fa-home"></i>
				<b>Dashboard</b>
			</a>
		</li>
	</ol>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<!-- general form elements -->
			<div class="box box-info">
				<div class="box-header with-border">
					<h3 class="box-title">Tambah Peminjaman</h3>
					<div class="box-tools pull-right">
						<button type="button" class="btn btn-box-tool" data-widget="collapse">
							<i class="fa fa-minus"></i>
						</button>
						<button type="button" class="btn btn-box-tool" data-widget="remove">
							<i class="fa fa-remove"></i>
						</button>
					</div>
				</div>
				<!-- /.box-header -->
				<!-- form start -->
				<form action="" method="post" enctype="multipart/form-data">
					<div class="box-body">
						<div class="form-group">
							<label>Id Sirkulasi</label>
							<input type="text" name="id_sk" id="id_sk" class="form-control"
								value="<?php echo $format; ?>" readonly />
						</div>

						<div class="form-group">
							<label>Nama Peminjam</label>
							<select name="id_anggota" id="id_anggota" class="form-control select2" style="width: 100%;">
								<option selected="selected">-- Pilih --</option>
								<?php
								// ambil data dari database
								$query = "select * from tb_anggota";
								$hasil = mysqli_query($koneksi, $query);
								while ($row = mysqli_fetch_array($hasil)) {
								?>
								<option value="<?php echo $row['id_anggota'] ?>">
									<?php echo $row['id_anggota'] ?>
									-
									<?php echo $row['nama'] ?>
								</option>
								<?php
								}
								?>
							</select>
						</div>

						<div class="form-group">
							<label>Buku</label>
							<select name="id_buku" id="id_buku" class="form-control select2" style="width: 100%;">
								<option selected="selected">-- Pilih --</option>
								<?php
								// ambil data dari database
								$query = "select * from tb_buku";
								$hasil = mysqli_query($koneksi, $query);
								while ($row = mysqli_fetch_array($hasil)) {
								?>
								<option value="<?php echo $row['id_buku'] ?>" data-foto="<?php echo $row['foto']; ?>">
									<?php echo $row['id_buku'] ?>
									- 
									<?php echo $row['judul_buku'] ?>
									-  Rp.
									<?php echo $row['biaya_sewa'] ?>
									- stok =
									<?php echo $row['stok'] ?>
								</option>
								<?php
								}
								?>
							</select>
						</div>

						<!-- Tempat untuk menampilkan gambar -->
						<div id="gambar-buku" style="margin-top: 20px;">
							<img src="" alt="Gambar Buku" id="foto-buku" style="border: 1px solid rgb(100, 100, 100); height: 4cm; overflow: auto; padding: 10px; text-align: center; width: 3cm;">
						</div>

						
						<div class="form-group">
							<label>jumlah</label>
							<input type="number" name="jumlah" id="id_sk" class="form-control" 
							value="<?php echo $jmlh; ?>" readonly/>
						</div>

						<div class="form-group">
							<label>Tgl Pinjam</label>
							<input type="date" name="tgl_pinjam" id="tgl_pinjam" class="form-control" />
						</div>

					</div>
					<!-- /.box-body -->

					<div class="box-footer">
						<input type="submit" name="Simpan" value="Simpan" class="btn btn-info">
						<a href="?page=data_sirkul" class="btn btn-warning">Batal</a>
					</div>
				</form>
			</div>
			<!-- /.box -->
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Ketika dropdown berubah
    $('#id_buku').change(function() {
        // Ambil nilai atribut data-foto dari option yang dipilih
        var foto = $(this).find(':selected').data('foto');

        // Jika ada gambar, tampilkan
        if (foto) {
            $('#foto-buku').attr('src', foto).show();
        } else {
            $('#foto-buku').hide(); // Sembunyikan jika tidak ada gambar
        }
    });
});
</script>

<?php

if (isset($_POST['Simpan'])) {
    // Ambil data stok buku
    $id_buku = $_POST['id_buku'];
    $jumlah_pinjam = $_POST['jumlah'];

    $query_stok = "SELECT stok FROM tb_buku WHERE id_buku = '$id_buku'";
    $result_stok = mysqli_query($koneksi, $query_stok);
    $row_stok = mysqli_fetch_assoc($result_stok);
    $stok_buku = $row_stok['stok'];

    if ($stok_buku >= $jumlah_pinjam) {
        //menangkap post tgl pinjam
        $tgl_p = $_POST['tgl_pinjam'];
        //membuat tgl kembali
        $tgl_k = date('Y-m-d', strtotime('+7 days', strtotime($tgl_p)));
        $tgl_hk = date('Y-m-d');

        $sql_simpan = "INSERT INTO tb_sirkulasi (id_sk,id_buku,id_anggota,tgl_pinjam,status,tgl_kembali,tgl_dikembalikan,jumlah) VALUES (
           '" . $_POST['id_sk'] . "',
          '" . $_POST['id_buku'] . "',
          '" . $_POST['id_anggota'] . "',
          '" . $_POST['tgl_pinjam'] . "',
		  'PIN',
		  '" . $tgl_k . "',
		  '" . $tgl_hk . "',
          '" . $_POST['jumlah'] . "');";
        $sql_simpan .= "INSERT INTO log_pinjam (id_buku,id_anggota,tgl_pinjam) VALUES (
			'" . $_POST['id_buku'] . "',
			'" . $_POST['id_anggota'] . "',
            '" . $_POST['tgl_pinjam'] . "')";
        $query_simpan = mysqli_multi_query($koneksi, $sql_simpan);
        mysqli_close($koneksi);

        if ($query_simpan) {
            echo "<script>
            Swal.fire({title: 'Tambah Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
            }).then((result) => {
                if (result.value) {
                    window.location = 'index.php?page=data_sirkul';
                }
            })</script>";
        } else {
            echo "<script>
            Swal.fire({title: 'Tambah Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
            }).then((result) => {
                if (result.value) {
                    window.location = 'index.php?page=add_sirkul';
                }
            })</script>";
        }
    } else {
        echo "<script>
        Swal.fire({title: 'Stok Buku Tidak Mencukupi',text: '',icon: 'error',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=add_sirkul';
            }
        })</script>";
    }
}
?>
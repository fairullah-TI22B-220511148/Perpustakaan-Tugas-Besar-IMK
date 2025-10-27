<?php

    if(isset($_GET['kode'])){
        $sql_cek = "SELECT * FROM tb_buku WHERE id_buku='".$_GET['kode']."'";
        $query_cek = mysqli_query($koneksi, $sql_cek);
        $data_cek = mysqli_fetch_array($query_cek,MYSQLI_BOTH);
    }
?>

<section class="content-header">
	<h1>
		Master Data
		<small>Data Buku</small>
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
			<div class="box box-success">
				<div class="box-header with-border">
					<h3 class="box-title">Ubah buku</h3>
				</div>
				<!-- /.box-header -->
				<!-- form start -->
				<form action="" method="post" enctype="multipart/form-data">
					<div class="box-body">

						<div class="form-group">
							<label>Id Buku</label>
							<input type='text' class="form-control" name="id_buku" value="<?php echo $data_cek['id_buku']; ?>"
							 readonly/>
						</div>

						<div class="form-group">
							<label>Judul Buku</label>
							<input type='text' class="form-control" name="judul_buku" value="<?php echo $data_cek['judul_buku']; ?>"
							/>
						</div>

						<div class="form-group">
							<label>Pengarang</label>
							<input type='text' class="form-control" name="pengarang" value="<?php echo $data_cek['pengarang']; ?>"
							/>
						</div>

						<div class="form-group">
							<label>Penerbit</label>
							<input class="form-control" name="penerbit" value="<?php echo $data_cek['penerbit']; ?>"
							/>
						</div>

						<div class="form-group">
							<label>Th Terbit</label>
							<input class="form-control" name="th_terbit" value="<?php echo $data_cek['th_terbit']; ?>">
						</div>

						<div class="form-group">
							<label>Jenis</label>
							<select name="jenis" id="jenis" class="form-control" required>
								<option value="">-- Pilih --</option>
								<?php
                                //cek data yg dipilih sebelumnya
                                if ($data_cek['jenis'] == "Buku Nonfiksi") echo "<option value='Buku Nonfiksi' selected>Buku Nonfiksi</option>";
                                else echo "<option value='Buku Nonfiksi'>Buku Nonfiksi</option>";
                                
                                if ($data_cek['jenis'] == "Komik") echo "<option value='Komik' selected>Komik</option>";
                                else echo "<option value='Komik'>Komik</option>";

								if ($data_cek['jenis'] == "Novel") echo "<option value='Novel' selected>Novel</option>";
                                else echo "<option value='Novel'>Novel</option>";

                                if ($data_cek['jenis'] == "Ensiklopedia") echo "<option value='Ensiklopedia' selected>Ensiklopedia</option>";
                                else echo "<option value='Ensiklopedia'>Ensiklopedia</option>";
                            ?>
							</select>
						</div>

						<div class="form-group">
							<label>Biaya Sewa PerMinggu</label>
							<select name="biaya_sewa" id="biaya_sewa" class="form-control" required>
								<option value="">-- Pilih --</option>
								<?php
                                //cek data yg dipilih sebelumnya
                                if ($data_cek['biaya_sewa'] == "2000") echo "<option value='2000' selected>2000 - Buku Nonfiksi</option>";
                                else echo "<option value='2000'>2000</option>";
                                
                                if ($data_cek['biaya_sewa'] == "3000") echo "<option value='3000' selected>3000 - Komik</option>";
                                else echo "<option value='3000'>3000</option>";

								if ($data_cek['biaya_sewa'] == "5000") echo "<option value='5000' selected>5000 - Novel</option>";
                                else echo "<option value='5000'>5000</option>";

                                if ($data_cek['biaya_sewa'] == "4000") echo "<option value='4000' selected>4000 - Ensiklopedia</option>";
                                else echo "<option value='4000'>4000</option>";
                            ?>
							</select>
						</div>

						<div class="form-group">
							<label>stok</label>
							<input class="form-control" name="stok" value="<?php echo $data_cek['stok']; ?>">
						</div>

					</div>
					<!-- /.box-body -->

					<div class="box-footer">
						<input type="submit" name="Ubah" value="Ubah" class="btn btn-success">
						<a href="?page=MyApp/data_buku" class="btn btn-warning">Batal</a>
					</div>
				</form>
			</div>
			<!-- /.box -->
</section>

<?php

if (isset ($_POST['Ubah'])){
    //mulai proses ubah
    $sql_ubah = "UPDATE tb_buku SET
        judul_buku='".$_POST['judul_buku']."',
        pengarang='".$_POST['pengarang']."',
        penerbit='".$_POST['penerbit']."',
        th_terbit='".$_POST['th_terbit']."',
		jenis='".$_POST['jenis']."',
		biaya_sewa='".$_POST['biaya_sewa']."',
		stok='".$_POST['stok']."'
        WHERE id_buku='".$_POST['id_buku']."'";
    $query_ubah = mysqli_query($koneksi, $sql_ubah);

    if ($query_ubah) {
        echo "<script>
        Swal.fire({title: 'Ubah Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/data_buku';
            }
        })</script>";
        }else{
        echo "<script>
        Swal.fire({title: 'Ubah Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/data_buku';
            }
        })</script>";
    }
}


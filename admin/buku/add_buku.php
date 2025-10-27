<?php
//kode 9 digit
  
$carikode = mysqli_query($koneksi,"SELECT id_buku FROM tb_buku ORDER BY id_buku DESC");
$datakode = mysqli_fetch_array($carikode);
$kode = $datakode['id_buku'];
$urut = substr($kode, 1, 3);
$tambah = (int) $urut + 1;

if (strlen($tambah) == 1) {
    $format = "B"."00".$tambah;
} else if (strlen($tambah) == 2) {
    $format = "B"."0".$tambah;
} else {
    $format = "B".$tambah;
}
?>

<section class="content-header">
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
					<h3 class="box-title">Tambah Buku</h3>
				</div>
				<!-- /.box-header -->
				<!-- form start -->
				<form action="" method="post" enctype="multipart/form-data">
					<div class="box-body">
						<div class="form-group">
							<label>ID Buku</label>
							<input type="text" name="id_buku" id="id_buku" class="form-control" value="<?php echo $format; ?>" readonly/>
						</div>

						<div class="form-group">
							<label>Judul Buku</label>
							<input type="text" name="judul_buku" id="judul_buku" class="form-control" placeholder="Judul Buku">
						</div>

						<div class="form-group">
							<label>Pengarang</label>
							<input type="text" name="pengarang" id="pengarang" class="form-control" placeholder="Nama Pengarang">
						</div>

						<div class="form-group">
							<label>Penerbit</label>
							<input type="text" name="penerbit" id="penerbit" class="form-control" placeholder="Penerbit">
						</div>

						<div class="form-group">
							<label>Tahun Terbit</label>
							<input type="number" name="th_terbit" id="th_terbit" class="form-control" placeholder="Tahun Terbit">
						</div>
						<div class="form-group">
							<label>Jenis</label>
							<select name="jenis" id="jenis" class="form-control" required>
								<option>-- Pilih --</option>
								<option>Buku Nonfiksi</option>
								<option>Komik</option>
								<option>Novel</option>
								<option>Ensiklopedia</option>
							</select>
						</div>
						<div class="form-group">
							<label>Biaya Sewa</label>
							<select name="biaya_sewa" id="biaya_sewa" class="form-control" required>
								<option>-- Pilih --</option>
								<option>2000</option>
								<option>3000</option>
								<option>4000</option>
								<option>5000</option>
							</select>
						</div>

						<div class="form-group">
							<label>Stok</label>
							<input type="number" name="stok" id="stok" class="form-control" placeholder="Stok">
						</div>

						<div class="form-group">
							<label>Foto Buku</label>
							<input type="file" name="foto" id="foto" class="form-control" required>
						</div>

					</div>
					<!-- /.box-body -->

					<div class="box-footer">
						<input type="submit" name="Simpan" value="Simpan" class="btn btn-info">
						<a href="?page=MyApp/data_buku" class="btn btn-warning">Batal</a>
					</div>
				</form>
			</div>
			<!-- /.box -->
</section>

<?php

if (isset($_POST['Simpan'])) {
    // Handle file upload
    $target_dir = "uploads/"; // Direktori tempat menyimpan file
    $target_file = $target_dir . basename($_FILES["foto"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["foto"]["tmp_name"]);
    if ($check !== false) {
        $uploadOk = 1;
    } else {
        echo "<script>alert('File bukan gambar.');</script>";
        $uploadOk = 0;
    }

    // Check if file already exists
    if (file_exists($target_file)) {
        echo "<script>alert('File sudah ada.');</script>";
        $uploadOk = 0;
    }

    // Check file size (max 5MB)
    if ($_FILES["foto"]["size"] > 5000000) {
        echo "<script>alert('Ukuran file terlalu besar.');</script>";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        echo "<script>alert('Hanya file JPG, JPEG, PNG & GIF yang diizinkan.');</script>";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "<script>alert('File tidak terupload.');</script>";
    // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            // File uploaded successfully, now insert data into database
            $sql_simpan = "INSERT INTO tb_buku (id_buku, judul_buku, pengarang, penerbit, th_terbit, jenis, biaya_sewa, stok, foto) VALUES (
                '".$_POST['id_buku']."',
                '".$_POST['judul_buku']."',
                '".$_POST['pengarang']."',
                '".$_POST['penerbit']."',
                '".$_POST['th_terbit']."',
                '".$_POST['jenis']."',
                '".$_POST['biaya_sewa']."',
                '".$_POST['stok']."',
                '".mysqli_real_escape_string($koneksi, $target_file)."')";
            $query_simpan = mysqli_query($koneksi, $sql_simpan);
            mysqli_close($koneksi);

            if ($query_simpan) {
                echo "<script>
                Swal.fire({title: 'Tambah Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.value) {
                        window.location = 'index.php?page=MyApp/data_buku';
                    }
                })</script>";
            } else {
                echo "<script>
                Swal.fire({title: 'Tambah Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.value) {
                        window.location = 'index.php?page=MyApp/add_buku';
                    }
                })</script>";
            }
        } else {
            echo "<script>alert('Terjadi kesalahan saat mengupload file.');</script>";
        }
    }
}
?>
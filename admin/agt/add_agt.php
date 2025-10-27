<?php
// kode 9 digit
$carikode = mysqli_query($koneksi, "SELECT id_anggota FROM tb_anggota ORDER BY id_anggota DESC");
$datakode = mysqli_fetch_array($carikode);
$kode = $datakode['id_anggota'] ?? '';
$urut = substr($kode, 1, 3);
$tambah = (int)$urut + 1;

if (strlen($tambah) == 1) {
    $format = "A" . "00" . $tambah;
} elseif (strlen($tambah) == 2) {
    $format = "A" . "0" . $tambah;
} else {
    $format = "A" . $tambah;
}
?>

<section class="content-header">
	<h1>
		Master Data
		<small>Data anggota</small>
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
					<h3 class="box-title">Tambah anggota</h3>
				</div>
				<!-- /.box-header -->
				<!-- form start -->
				<form action="" method="post" enctype="multipart/form-data">
					<div class="box-body">
						<div class="form-group">
							<label>ID anggota</label>
							<input type="text" name="id_anggota" id="id_anggota" class="form-control" value="<?php echo $format; ?>" readonly/>
						</div>

						<div class="form-group">
							<label>Nama Anggota</label>
							<input type="text" name="nama" id="nama" class="form-control" placeholder="Nama Anggota">
						</div>

						<div class="form-group">
							<label>Jenis Kelamin</label>
							<select name="jekel" id="jekel" class="form-control" required>
								<option>-- Pilih --</option>
								<option>Laki-laki</option>
								<option>Perempuan</option>
							</select>
						</div>

						<div class="form-group">
							<label>Alamat</label>
							<input type="text" name="alamat" id="alamat" class="form-control" placeholder="Alamat">
						</div>

						<div class="form-group">
							<label>No HP</label>
							<input type="number" name="no_hp" id="no_hp" class="form-control" placeholder="No HP">
						</div>

						<div class="form-group">
							<label>Foto</label>
							<input type="file" name="foto" id="foto" class="form-control">
						</div>

					</div>
					<!-- /.box-body -->

					<div class="box-footer">
						<input type="submit" name="Simpan" value="Simpan" class="btn btn-info">
						<a href="?page=MyApp/data_agt" class="btn btn-warning">Batal</a>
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
        echo "<script>
        Swal.fire({title: 'File bukan gambar',text: '',icon: 'error',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/add_agt';
            }
        })</script>";
        $uploadOk = 0;
    }

    // Check if file already exists
    if (file_exists($target_file)) {
        echo "<script>
        Swal.fire({title: 'File sudah ada',text: '',icon: 'error',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/add_agt';
            }
        })</script>";
        $uploadOk = 0;
    }

    // Check file size (max 5MB)
    if ($_FILES["foto"]["size"] > 5000000) {
        echo "<script>
        Swal.fire({title: 'Ukuran file terlalu besar',text: '',icon: 'error',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/add_agt';
            }
        })</script>";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        echo "<script>
        Swal.fire({title: 'Hanya file JPG, JPEG, PNG & GIF yang diperbolehkan',text: '',icon: 'error',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/add_agt';
            }
        })</script>";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "<script>
        Swal.fire({title: 'File tidak terupload',text: '',icon: 'error',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/add_agt';
            }
        })</script>";
    // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            // File uploaded successfully, now insert data into database
            $sql_simpan = "INSERT INTO tb_anggota (id_anggota, nama, jekel, alamat, no_hp, foto) VALUES (
                '".mysqli_real_escape_string($koneksi, $_POST['id_anggota'])."',
                '".mysqli_real_escape_string($koneksi, $_POST['nama'])."',
                '".mysqli_real_escape_string($koneksi, $_POST['jekel'])."',
                '".mysqli_real_escape_string($koneksi, $_POST['alamat'])."',
                '".mysqli_real_escape_string($koneksi, $_POST['no_hp'])."',
                '".mysqli_real_escape_string($koneksi, $target_file)."')";
            $query_simpan = mysqli_query($koneksi, $sql_simpan);
            mysqli_close($koneksi);

            if ($query_simpan) {
                echo "<script>
                Swal.fire({title: 'Tambah Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.value) {
                        window.location = 'index.php?page=MyApp/data_agt';
                    }
                })</script>";
            } else {
                echo "<script>
                Swal.fire({title: 'Tambah Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.value) {
                        window.location = 'index.php?page=MyApp/add_agt';
                    }
                })</script>";
            }
        } else {
            echo "<script>
            Swal.fire({title: 'Terjadi kesalahan saat upload file',text: '',icon: 'error',confirmButtonText: 'OK'
            }).then((result) => {
                if (result.value) {
                    window.location = 'index.php?page=MyApp/add_agt';
                }
            })</script>";
        }
    }
}
?>
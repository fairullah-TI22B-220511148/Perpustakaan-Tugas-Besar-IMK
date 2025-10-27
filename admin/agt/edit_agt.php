<?php
if(isset($_GET['kode'])){
    $sql_cek = "SELECT * FROM tb_anggota WHERE id_anggota='".$_GET['kode']."'";
    $query_cek = mysqli_query($koneksi, $sql_cek);
    $data_cek = mysqli_fetch_array($query_cek, MYSQLI_BOTH);
}
?>

<section class="content-header">
    <h1>
        Master Data
        <small>Data Anggota</small>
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
                    <h3 class="box-title">Ubah Anggota</h3>
                </div>
                <!-- /.box-header -->
                <!-- form start -->
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="box-body">

                        <div class="form-group">
                            <label>Id anggota</label>
                            <input type='text' class="form-control" name="id_anggota" value="<?php echo $data_cek['id_anggota']; ?>" readonly/>
                        </div>

                        <div class="form-group">
                            <label>Nama</label>
                            <input type='text' class="form-control" name="nama" value="<?php echo $data_cek['nama']; ?>"/>
                        </div>

                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jekel" id="jekel" class="form-control" required>
                                <option value="">-- Pilih --</option>
                                <?php
                                //cek data yg dipilih sebelumnya
                                if ($data_cek['jekel'] == "Laki-laki") echo "<option value='Laki-laki' selected>Laki-laki</option>";
                                else echo "<option value='Laki-laki'>Laki-laki</option>";
                                
                                if ($data_cek['jekel'] == "Perempuan") echo "<option value='Perempuan' selected>Perempuan</option>";
                                else echo "<option value='Perempuan'>Perempuan</option>";
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Alamat</label>
                            <input type='text' class="form-control" name="alamat" value="<?php echo $data_cek['alamat']; ?>"/>
                        </div>

                        <div class="form-group">
                            <label>No HP</label>
                            <input type='number' class="form-control" name="no_hp" value="<?php echo $data_cek['no_hp']; ?>"/>
                        </div>

                        <div class="form-group">
                            <label>Foto</label>
                            <input type="file" class="form-control" name="foto"/>
                            <input type="hidden" name="foto_lama" value="<?php echo $data_cek['foto']; ?>"/>
                            <p class="help-block">Upload foto baru jika ingin mengubah foto.</p>
                            <?php if(!empty($data_cek['foto'])): ?>
                                <img src="<?php echo $data_cek['foto']; ?>" alt="Foto Anggota" style="width: 100px; height: auto;"/>
                                <br><br>
                                <label>
                                    <input type="checkbox" name="hapus_foto" value="1"> Hapus foto saat ini
                                </label>
                            <?php else: ?>
                                <p>Tidak ada foto</p>
                            <?php endif; ?>
                        </div>

                    </div>
                    <!-- /.box-body -->

                    <div class="box-footer">
                        <input type="submit" name="Ubah" value="Ubah" class="btn btn-success">
                        <a href="?page=MyApp/data_agt" class="btn btn-warning">Batal</a>
                    </div>
                </form>
            </div>
            <!-- /.box -->
</section>

<?php
if (isset($_POST['Ubah'])){
    // Handle upload foto
    $foto = $_FILES['foto']['name'];
    $foto_lama = $_POST['foto_lama'];
    $id_anggota = $_POST['id_anggota'];
    $hapus_foto = isset($_POST['hapus_foto']) ? $_POST['hapus_foto'] : 0;

    if($hapus_foto == 1) {
        // Hapus foto lama jika ada
        if($foto_lama != "" && file_exists($foto_lama)){
            unlink($foto_lama);
        }
        $foto = ""; // Kosongkan nilai foto
    } elseif($foto != "") {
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
                    window.location = 'index.php?page=MyApp/edit_agt&kode=".$id_anggota."';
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
                    window.location = 'index.php?page=MyApp/edit_agt&kode=".$id_anggota."';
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
                    window.location = 'index.php?page=MyApp/edit_agt&kode=".$id_anggota."';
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
                    window.location = 'index.php?page=MyApp/edit_agt&kode=".$id_anggota."';
                }
            })</script>";
        } else {
            if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                // Hapus foto lama jika ada
                if($foto_lama != "" && file_exists($foto_lama)){
                    unlink($foto_lama);
                }

                $foto = $target_file;
            } else {
                echo "<script>
                Swal.fire({title: 'Terjadi kesalahan saat upload file',text: '',icon: 'error',confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.value) {
                        window.location = 'index.php?page=MyApp/edit_agt&kode=".$id_anggota."';
                    }
                })</script>";
            }
        }
    } else {
        $foto = $foto_lama;
    }

    //mulai proses ubah
    $sql_ubah = "UPDATE tb_anggota SET
        nama='".$_POST['nama']."',
        jekel='".$_POST['jekel']."',
        alamat='".$_POST['alamat']."',
        no_hp='".$_POST['no_hp']."',
        foto='".$foto."'
        WHERE id_anggota='".$id_anggota."'";
    $query_ubah = mysqli_query($koneksi, $sql_ubah);

    if ($query_ubah) {
        echo "<script>
        Swal.fire({title: 'Ubah Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/data_agt';
            }
        })</script>";
    } else {
        echo "<script>
        Swal.fire({title: 'Ubah Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/edit_agt&kode=".$id_anggota."';
            }
        })</script>";
    }
}
?>
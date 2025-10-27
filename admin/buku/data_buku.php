<section class="content-header">
    <h1 style="text-align:center;">
        Data Buku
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
<!-- Main content -->
<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            <a href="?page=MyApp/add_buku" title="Tambah Data" class="btn btn-primary">
                <i class="glyphicon glyphicon-plus"></i> Tambah Data</a>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Id Buku</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Jenis</th>
                            <th>Biaya Sewa</th>
                            <th>Stok</th>
                            <th>Foto</th>
                            <th>Kelola</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $no = 1;
                        $sql = $koneksi->query("SELECT * from tb_buku");
                        while ($data = $sql->fetch_assoc()) {
                        ?>

                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $data['id_buku']; ?></td>
                                <td><?php echo $data['judul_buku']; ?></td>
                                <td><?php echo $data['pengarang']; ?></td>
                                <td><?php echo $data['penerbit']; ?></td>
                                <td><?php echo $data['th_terbit']; ?></td>
                                <td><?php echo $data['jenis']; ?></td>
                                <td><?php echo $data['biaya_sewa']; ?></td>
                                <td><?php echo $data['stok']; ?></td>
                                <td>
                                    <?php if (!empty($data['foto'])) : ?>
                                        <img src="<?php echo $data['foto']; ?>" alt="Foto Buku" style="border: 1px solid rgb(100, 100, 100); height: 4cm; overflow: auto; padding: 10px; text-align: center; width: 3cm;">
                                    <?php else : ?>
                                        <span>Tidak ada foto</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="?page=MyApp/edit_buku&kode=<?php echo $data['id_buku']; ?>" title="Ubah" class="btn btn-success">
                                        <i class="glyphicon glyphicon-edit"></i>
                                    </a>
                                    <a href="?page=MyApp/del_buku&kode=<?php echo $data['id_buku']; ?>" onclick="return confirm('Yakin Hapus Data Ini ?')" title="Hapus" class="btn btn-danger">
                                        <i class="glyphicon glyphicon-trash"></i>
									</a>
									<a href="?page=MyApp/gambar_buku&kode=<?php echo $data['id_buku']; ?>" title="Ubah" class="btn btn-warning">
										<i class="glyphicon glyphicon-camera"></i>    
									</a>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
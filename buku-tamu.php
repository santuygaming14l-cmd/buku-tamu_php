<?php
require_once('function.php');
include_once('templates/header.php');

// pengecekan role user
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'operator'], true)) {
    echo "<script>alert('Anda tidak memiliki akses!'); window.location.href='index.php';</script>";
    exit;
}
?>
<!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800">Buku Tamu</h1>

                    <?php
                    // jika ada tombol simpan
                    if (isset($_POST['simpan'])) {
                        if (tambah_tamu($_POST) > 0) {
                    ?>
                            <div class="alert alert-success" role="alert">
                                Data berhasil disimpan!
                            </div>
                        <?php
                        } else {
                        ?>
                            <div class="alert alert-danger" role="alert">
                                Data gagal disimpan!
                            </div>
                    <?php
                        }
                    }
                    ?>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <button type="button" class="btn btn-primary btn-icon-split" data-toggle="modal" data-target="#tambahModal">
                                <span class="icon text-white-50">
                                    <i class="fas fa-plus"></i>
                                </span>
                                <span class="text">Data Tamu</span>
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Nama Tamu</th>
                                            <th>Alamat</th>
                                            <th>No.Hp</th>
                                            <th>Bertemu dengan</th>
                                            <th>Kepentingan</th>
                                            <th>Gambar</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                
                                            <tbody>
                                                <?php
                                                // penomoran auto-increment
                                                $no = 1;
                                                // Query untuk memanggil semua data dari tabel buku_tamu
                                                $buku_tamu = query("SELECT * FROM buku_tamu");
                                                    foreach ($buku_tamu as $tamu) : 
                                                    ?>
                                                    <tr>
                                                        <td><?= $no++; ?></td>
                                                        <td><?= htmlspecialchars($tamu['tanggal']); ?></td>
                                                        <td><?= htmlspecialchars($tamu['nama_tamu']); ?></td>
                                                        <td><?= htmlspecialchars($tamu['alamat']); ?></td>
                                                        <td><?= htmlspecialchars($tamu['no_hp']); ?></td>
                                                        <td><?= htmlspecialchars($tamu['bertemu']); ?></td>
                                                        <td><?= htmlspecialchars($tamu['kepentingan']); ?></td>
                                                        <td>
                                                            <?php if (!empty($tamu['gambar'])) : ?>
                                                                <img src="assets/upload_gambar/<?= htmlspecialchars($tamu['gambar']); ?>" alt="Foto Tamu" width="60">
                                                            <?php else : ?>
                                                                -
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <a class="btn btn-success" href="edit-tamu.php?id=<?= urlencode($tamu['id_tamu']); ?>">Ubah</a>
                                                            <a onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')" class="btn btn-danger" href="hapus-tamu.php?id=<?= urlencode($tamu['id_tamu']); ?>">Hapus</a>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

                <?php
                // mengambil data tamu dengan kode paling besar
                $query = mysqli_query($koneksi, "SELECT max(id_tamu) as kodeTerbesar FROM buku_tamu");
                $data = mysqli_fetch_array($query);
                $kodeTamu = $data['kodeTerbesar'];

                // mengambil angka dari kode tamu terbesar, menggunakan fungsi substr dan diubah ke integer dengan (int)
                $urutan = $kodeTamu ? (int) substr($kodeTamu, 2, 3) : 0;

                // bilangan yang diambil ini ditambah 1 untuk menentukan nomor urut berikutnya
                $urutan++;

                // membentuk kode tamu baru
                $huruf = "zt";
                $kodeTamu = $huruf . sprintf("%03s", $urutan);
                ?>

                <!-- Modal Tambah -->
                <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="tambahModalLabel">Tambah Data Tamu</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form method="post" action="" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <input type="hidden" name="id_tamu" id="id_tamu" value="<?= htmlspecialchars($kodeTamu); ?>">
                                    <div class="form-group row">
                                        <label for="nama_tamu" class="col-sm-3 col-form-label">Nama Tamu</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" id="nama_tamu" name="nama_tamu" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="alamat" class="col-sm-3 col-form-label">Alamat</label>
                                        <div class="col-sm-8">
                                            <textarea class="form-control" id="alamat" name="alamat" required></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="no_hp" class="col-sm-3 col-form-label">No. Telepon</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" id="no_hp" name="no_hp" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="bertemu" class="col-sm-3 col-form-label">Bertemu dg.</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" id="bertemu" name="bertemu" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="kepentingan" class="col-sm-3 col-form-label">Kepentingan</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" id="kepentingan" name="kepentingan" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="gambar" class="col-sm-3 col-form-label">Unggah Foto</label>
                                        <div class="col-sm-8">
                                            <div class="custom-file">
                                                <input type="file" class="form-control-file" id="gambar" name="gambar">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
                                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
<?php include_once('templates/footer.php'); ?>
<?php
require_once('function.php');
include_once('templates/header.php');

if (isset($_POST['tampilkan'])) {
    $p_awal = mysqli_real_escape_string($koneksi, $_POST['p_awal']);
    $p_akhir = mysqli_real_escape_string($koneksi, $_POST['p_akhir']);
    $link = "export-laporan.php?cari=true&p_awal=" . urlencode($p_awal) . "&p_akhir=" . urlencode($p_akhir);
    $buku_tamu = query("SELECT * FROM buku_tamu WHERE tanggal BETWEEN '$p_awal' AND '$p_akhir'");
} else {
    $link = "export-laporan.php";
    $buku_tamu = query("SELECT * FROM buku_tamu ORDER BY tanggal DESC");
}
?>
<!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800">Laporan Tamu</h1>

                    <div class="row mx-auto d-flex justify-content-center">
                        <!-- Periode Awal -->
                        <div class="col-xl-6 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <form method="post" action="">
                                                    <div class="form-row align-items-center">
                                                        <div class="col-auto">
                                                            <div class="font-weight-bold text-primary text-uppercase mb-1">
                                                                Periode
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <input type="date" class="form-control mb-2" id="p_awal" name="p_awal" value="<?= htmlspecialchars($_POST['p_awal'] ?? ''); ?>" required>
                                                        </div>
                                                        <div class="col-auto">
                                                            <div class="font-weight-bold text-primary mb-1">
                                                                s.d
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <input type="date" class="form-control mb-2" id="p_akhir" name="p_akhir" value="<?= htmlspecialchars($_POST['p_akhir'] ?? ''); ?>" required>
                                                        </div>
                                                        <div class="col-auto">
                                                            <button type="submit" name="tampilkan" class="btn btn-primary mb-2">Tampilkan</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <a href="<?= htmlspecialchars($link); ?>" target="_blank" class="btn btn-success btn-icon-split">
                                <span class="icon text-white-50">
                                    <i class="fas fa-file-excel"></i>
                                </span>
                                <span class="text">Export Laporan</span>
                            </a>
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
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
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
                                                    <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'operator'], true)) : ?>
                                                        <a class="btn btn-success" href="edit-tamu.php?id=<?= urlencode($tamu['id_tamu']); ?>">Ubah</a>
                                                        <a onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')" class="btn btn-danger" href="hapus-tamu.php?id=<?= urlencode($tamu['id_tamu']); ?>">Hapus</a>
                                                    <?php else : ?>
                                                        -
                                                    <?php endif; ?>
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
<?php include_once('templates/footer.php'); ?>

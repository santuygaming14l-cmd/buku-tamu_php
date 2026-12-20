<?php
require_once('function.php');
include_once('templates/header.php');

// pengecekan role user
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Anda tidak memiliki akses!'); window.location.href='index.php';</script>";
    exit;
}

$data = null;
if (isset($_GET['id'])) {
    $id_user = mysqli_real_escape_string($koneksi, $_GET['id']);
    $result = query("SELECT * FROM users WHERE id_user = '$id_user'");
    if (!empty($result)) {
        $data = $result[0];
    }
}
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Ubah Data User</h1>

    <?php
    if (isset($_POST['simpan'])) {
        if (ubah_user($_POST) > 0) {
            $id_user = mysqli_real_escape_string($koneksi, $_POST['id_user']);
            $updated = query("SELECT * FROM users WHERE id_user = '$id_user'");
            if (!empty($updated)) {
                $data = $updated[0];
            }
    ?>
            <div class="alert alert-success" role="alert">
                Data berhasil diubah!
            </div>
        <?php
        } else {
        ?>
            <div class="alert alert-danger" role="alert">
                Data gagal diubah!
            </div>
    <?php
        }
    }
    ?>

    <!-- Konten Edit Data User -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Ubah Data User</h6>
        </div>
        <div class="card-body">
            <?php if ($data === null) : ?>
                <div class="alert alert-warning" role="alert">
                    Data user tidak ditemukan.
                </div>
                <a class="btn btn-danger" href="users.php">Kembali</a>
            <?php else : ?>
                <form method="post" action="">
                    <input type="hidden" name="id_user" id="id_user" value="<?= htmlspecialchars($data['id_user']); ?>">
                    <div class="form-group row">
                        <label for="username" class="col-sm-3 col-form-label">Username</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($data['username']); ?>" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="user_role" class="col-sm-3 col-form-label">User Role</label>
                        <div class="col-sm-8">
                            <select class="form-control" id="user_role" name="user_role" required>
                                <option value="admin" <?= $data['user_role'] === 'admin' ? 'selected' : ''; ?>>Administrator</option>
                                <option value="operator" <?= $data['user_role'] === 'operator' ? 'selected' : ''; ?>>Operator</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"></label>
                        <div class="col-sm-8 d-flex justify-content-end">
                            <a class="btn btn-danger btn-icon-split mr-2" href="users.php">
                                <span class="icon text-white-50">
                                    <i class="fas fa-chevron-left"></i>
                                </span>
                                <span class="text">Kembali</span>
                            </a>
                            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<?php include_once('templates/footer.php'); ?>

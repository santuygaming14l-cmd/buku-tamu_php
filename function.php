<?php
// panggil file koneksi.php
require_once('koneksi.php');

// membuat query ke / dari database
function query($query) {
    global $koneksi;
    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        die("Query gagal: " . mysqli_error($koneksi));
    }
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// function upload gambar
function uploadGambar() {
    if (!isset($_FILES['gambar'])) {
        return '';
    }

    $namaFile   = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error      = $_FILES['gambar']['error'];
    $tmpName    = $_FILES['gambar']['tmp_name'];

    // jika tidak ada file yang diupload
    if ($error === 4) {
        return '';
    }

    // cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>alert('Yang anda upload bukan gambar (hanya jpg/jpeg/png)!');</script>";
        return false;
    }

    // cek jika ukurannya terlalu besar (maks 2MB)
    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar terlalu besar (maksimal 2MB)!');</script>";
        return false;
    }

    // lolos pengecekan, gambar siap diupload
    $uploadDir = 'assets/upload_gambar/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;
    if (!move_uploaded_file($tmpName, $uploadDir . $namaFileBaru)) {
        echo "<script>alert('Gagal mengupload gambar!');</script>";
        return false;
    }

    return $namaFileBaru;
}

// pastikan kolom gambar tersedia di tabel buku_tamu
function ensureGambarColumn() {
    global $koneksi;
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;
    $check = mysqli_query($koneksi, "SHOW COLUMNS FROM buku_tamu LIKE 'gambar'");
    if ($check && mysqli_num_rows($check) === 0) {
        mysqli_query($koneksi, "ALTER TABLE buku_tamu ADD COLUMN gambar VARCHAR(255) NOT NULL DEFAULT '' AFTER kepentingan");
    }
}

// function tambah data tamu
function tambah_tamu($data) {
    global $koneksi;
    ensureGambarColumn();

    $kode        = mysqli_real_escape_string($koneksi, $data['id_tamu']);
    $tanggal     = date('Y-m-d');
    $nama_tamu   = mysqli_real_escape_string($koneksi, $data['nama_tamu']);
    $alamat      = mysqli_real_escape_string($koneksi, $data['alamat']);
    $no_hp       = mysqli_real_escape_string($koneksi, $data['no_hp']);
    $bertemu     = mysqli_real_escape_string($koneksi, $data['bertemu']);
    $kepentingan = mysqli_real_escape_string($koneksi, $data['kepentingan']);

    // upload gambar
    $gambar = uploadGambar();
    if ($gambar === false) {
        return false;
    }
    $gambar = mysqli_real_escape_string($koneksi, $gambar);

    $query = "INSERT INTO buku_tamu (id_tamu, tanggal, nama_tamu, alamat, no_hp, bertemu, kepentingan, gambar)
              VALUES ('$kode', '$tanggal', '$nama_tamu', '$alamat', '$no_hp', '$bertemu', '$kepentingan', '$gambar')";

    mysqli_query($koneksi, $query);

    return mysqli_affected_rows($koneksi);
}

// function ubah data tamu
function ubah_tamu($data) {
    global $koneksi;
    ensureGambarColumn();

    $id          = mysqli_real_escape_string($koneksi, $data['id_tamu']);
    $nama_tamu   = mysqli_real_escape_string($koneksi, $data['nama_tamu']);
    $alamat      = mysqli_real_escape_string($koneksi, $data['alamat']);
    $no_hp       = mysqli_real_escape_string($koneksi, $data['no_hp']);
    $bertemu     = mysqli_real_escape_string($koneksi, $data['bertemu']);
    $kepentingan = mysqli_real_escape_string($koneksi, $data['kepentingan']);
    $gambarLama  = isset($data['gambarLama']) ? $data['gambarLama'] : '';

    // cek apakah user pilih gambar baru atau tidak
    if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = uploadGambar();
        if ($gambar === false) {
            return false;
        }
    }
    $gambar = mysqli_real_escape_string($koneksi, $gambar);

    $query = "UPDATE buku_tamu SET
                nama_tamu   = '$nama_tamu',
                alamat      = '$alamat',
                no_hp       = '$no_hp',
                bertemu     = '$bertemu',
                kepentingan = '$kepentingan',
                gambar      = '$gambar'
              WHERE id_tamu = '$id'";

    mysqli_query($koneksi, $query);

    return mysqli_affected_rows($koneksi);
}

// function hapus data tamu
function hapus_tamu($id) {
    global $koneksi;
    ensureGambarColumn();

    $id = mysqli_real_escape_string($koneksi, $id);
    $rows = query("SELECT gambar FROM buku_tamu WHERE id_tamu = '$id'");
    if (!empty($rows) && !empty($rows[0]['gambar'])) {
        $filePath = 'assets/upload_gambar/' . $rows[0]['gambar'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    $query = "DELETE FROM buku_tamu WHERE id_tamu = '$id'";
    mysqli_query($koneksi, $query);

    return mysqli_affected_rows($koneksi);
}

// function tambah user
function tambah_user($data) {
    global $koneksi;

    $kode      = mysqli_real_escape_string($koneksi, $data['id_user']);
    $username  = mysqli_real_escape_string($koneksi, $data['username']);
    $password  = $data['password'];
    $user_role = mysqli_real_escape_string($koneksi, $data['user_role']);

    // enkripsi password dengan password_hash
    $password_hash = mysqli_real_escape_string($koneksi, password_hash($password, PASSWORD_DEFAULT));

    $query = "INSERT INTO users (id_user, username, password, user_role)
              VALUES ('$kode', '$username', '$password_hash', '$user_role')";

    mysqli_query($koneksi, $query);

    return mysqli_affected_rows($koneksi);
}

// function ubah data user
function ubah_user($data) {
    global $koneksi;

    $kode      = mysqli_real_escape_string($koneksi, $data['id_user']);
    $username  = mysqli_real_escape_string($koneksi, $data['username']);
    $user_role = mysqli_real_escape_string($koneksi, $data['user_role']);

    $query = "UPDATE users SET
                username  = '$username',
                user_role = '$user_role'
              WHERE id_user = '$kode'";

    mysqli_query($koneksi, $query);

    return mysqli_affected_rows($koneksi);
}

// function hapus data user
function hapus_user($id) {
    global $koneksi;

    $id = mysqli_real_escape_string($koneksi, $id);
    $query = "DELETE FROM users WHERE id_user = '$id'";

    mysqli_query($koneksi, $query);

    return mysqli_affected_rows($koneksi);
}

// function ganti password user
function ganti_password($data) {
    global $koneksi;

    $kode     = mysqli_real_escape_string($koneksi, $data['id_user']);
    $password = $data['password'];
    $password_hash = mysqli_real_escape_string($koneksi, password_hash($password, PASSWORD_DEFAULT));

    $query = "UPDATE users SET
                password = '$password_hash'
              WHERE id_user = '$kode'";

    mysqli_query($koneksi, $query);

    return mysqli_affected_rows($koneksi);
}

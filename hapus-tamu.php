<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'operator'], true)) {
    echo "<script>alert('Anda tidak memiliki akses!'); window.location.href='index.php';</script>";
    exit;
}

// panggil file function.php
require_once('function.php');

// jika ada id
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    if (hapus_tamu($id) > 0) {
        // jika data berhasil di hapus maka akan muncul alert
        echo "<script>alert('Data berhasil di hapus!');</script>";
        // redirect ke halaman buku-tamu.php
        echo "<script>window.location.href='buku-tamu.php';</script>";
    } else {
        // jika gagal di hapus
        echo "<script>alert('Data gagal di hapus!');</script>";
        echo "<script>window.location.href='buku-tamu.php';</script>";
    }
} else {
    echo "<script>window.location.href='buku-tamu.php';</script>";
}

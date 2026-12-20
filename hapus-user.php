<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Anda tidak memiliki akses!'); window.location.href='index.php';</script>";
    exit;
}

// panggil file function.php
require_once('function.php');

// jika ada id
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    if (hapus_user($id) > 0) {
        echo "<script>alert('Data berhasil di hapus!');</script>";
        echo "<script>window.location.href='users.php';</script>";
    } else {
        echo "<script>alert('Data gagal di hapus!');</script>";
        echo "<script>window.location.href='users.php';</script>";
    }
} else {
    echo "<script>window.location.href='users.php';</script>";
}

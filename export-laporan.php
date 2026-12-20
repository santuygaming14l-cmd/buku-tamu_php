<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once('koneksi.php');
require_once('vendor/autoload.php');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'Tanggal');
$sheet->setCellValue('C1', 'Nama Tamu');
$sheet->setCellValue('D1', 'Alamat');
$sheet->setCellValue('E1', 'No. Telpon');
$sheet->setCellValue('F1', 'Bertemu Dengan');
$sheet->setCellValue('G1', 'Kepentingan');

if (isset($_GET['cari']) && !empty($_GET['p_awal']) && !empty($_GET['p_akhir'])) {
    $p_awal = mysqli_real_escape_string($koneksi, $_GET['p_awal']);
    $p_akhir = mysqli_real_escape_string($koneksi, $_GET['p_akhir']);
    $query = mysqli_query($koneksi, "SELECT * FROM buku_tamu WHERE tanggal BETWEEN '$p_awal' AND '$p_akhir'");
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM buku_tamu");
}

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}

$i = 2;
$no = 1;
while ($d = mysqli_fetch_array($query)) {
    $sheet->setCellValue('A' . $i, $no++);
    $sheet->setCellValue('B' . $i, $d['tanggal']);
    $sheet->setCellValue('C' . $i, $d['nama_tamu']);
    $sheet->setCellValue('D' . $i, $d['alamat']);
    $sheet->setCellValue('E' . $i, $d['no_hp']);
    $sheet->setCellValue('F' . $i, $d['bertemu']);
    $sheet->setCellValue('G' . $i, $d['kepentingan']);
    $i++;
}

$writer = new Xlsx($spreadsheet);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="Laporan Data Buku Tamu.xlsx"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;

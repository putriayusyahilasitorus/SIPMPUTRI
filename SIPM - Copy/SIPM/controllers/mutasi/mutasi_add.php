<?php
include "../../config/koneksi.php";

// Ambil data dari POST
$nik          = $_POST['nik'];
$jenis_mutasi = $_POST['jenis_mutasi'];
$tanggal      = $_POST['tanggal'];
$alamat_baru  = $_POST['alamat_baru'];

// Validasi sederhana
if (empty($nik) || empty($jenis_mutasi) || empty($tanggal) || empty($alamat_baru)) {
    header("Location: ../../views/mutasi_add.php?error=empty");
    exit;
}

// Insert ke database
$query = "INSERT INTO mutasi (nik, jenis_mutasi, tanggal, alamat_baru)
          VALUES ('$nik', '$jenis_mutasi', '$tanggal', '$alamat_baru')";

$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query error: " . mysqli_error($koneksi));
}

// Redirect ke daftar mutasi jika sukses
header("Location: ../../views/dashboard.php");
exit;

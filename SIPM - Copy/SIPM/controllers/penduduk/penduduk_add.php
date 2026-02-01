<?php
include "../../config/koneksi.php";

// Ambil data dari POST
$nik           = $_POST['nik'];
$nama          = $_POST['nama'];
$alamat        = $_POST['alamat'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$pekerjaan     = $_POST['pekerjaan'];

// Validasi sederhana
if (empty($nik) || empty($nama) || empty($alamat) || empty($tanggal_lahir) || empty($jenis_kelamin) || empty($pekerjaan)) {
    header("Location: ../../views/penduduk_add.php?error=empty");
    exit;
}

// Insert ke database
$query = "INSERT INTO penduduk (nik, nama, alamat, tanggal_lahir, jenis_kelamin, pekerjaan)
          VALUES ('$nik', '$nama', '$alamat', '$tanggal_lahir', '$jenis_kelamin', '$pekerjaan')";

$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query error: " . mysqli_error($koneksi));
}

// Redirect ke daftar penduduk jika sukses
header("Location: ../../views/dashboard.php");
exit;

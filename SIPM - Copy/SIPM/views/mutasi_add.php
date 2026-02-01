<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php");
    exit;
}
require "../config/koneksi.php";
include "layouts/header.php";
include "layouts/navbar.php";

// Ambil daftar penduduk untuk select option
$getPenduduk = mysqli_query($koneksi, "SELECT nik, nama FROM penduduk ORDER BY nama ASC");
$dataPenduduk = mysqli_fetch_all($getPenduduk, MYSQLI_ASSOC);
?>

<div class="container mt-5">
    <h3>Tambah Riwayat Mutasi</h3>
    <?php if (isset($_GET['error']) && $_GET['error'] == 'empty'): ?>
        <div class="alert alert-danger">Semua field harus diisi!</div>
    <?php endif; ?>

    <form action="../controllers/mutasi/mutasi_add.php" method="POST">
        <div class="mb-3">
            <label for="nik" class="form-label">Penduduk</label>
            <select name="nik" id="nik" class="form-select" required>
                <option value="">-- Pilih Penduduk --</option>
                <?php foreach ($dataPenduduk as $penduduk): ?>
                    <option value="<?= htmlspecialchars($penduduk['nik']) ?>"><?= htmlspecialchars($penduduk['nama']) ?> (<?= $penduduk['nik'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="jenis_mutasi" class="form-label">Jenis Mutasi</label>
            <select name="jenis_mutasi" id="jenis_mutasi" class="form-select" required>
                <option value="">-- Pilih --</option>
                <option value="Pindah">Pindah</option>
                <option value="Datang">Datang</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="alamat_baru" class="form-label">Alamat Baru</label>
            <textarea name="alamat_baru" id="alamat_baru" class="form-control" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="mutasi_list.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include "layouts/footer.php"; ?>
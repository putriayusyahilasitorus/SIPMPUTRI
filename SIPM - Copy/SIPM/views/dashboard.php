<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php");
    exit;
}
require "../config/koneksi.php";
$getDataPenduduk = mysqli_query($koneksi, "SELECT * FROM penduduk");
$dataPenduduk = mysqli_fetch_all($getDataPenduduk, MYSQLI_ASSOC);
$getDataMutasi = mysqli_query($koneksi, "SELECT * FROM mutasi");
$dataMutasi = mysqli_fetch_all($getDataMutasi, MYSQLI_ASSOC);
include "layouts/header.php";
include "layouts/navbar.php"; ?>

<style>
    .dataTables_wrapper .dataTables_filter input {
        border-radius: 0.5rem;
        padding: 0.3rem 0.5rem;
        border: 1px solid #ced4da;
    }

    .dataTables_wrapper .dataTables_length select {
        border-radius: 0.5rem;
        padding: 0.25rem 0.5rem;
        border: 1px solid #ced4da;
    }
</style>

<div class="container" style="padding-top: 10px;">
    <div class="text-center py-4 px-3 rounded-3 shadow-sm" style="background: rgba(13, 110, 253, 0.85); backdrop-filter: blur(8px);">
        <h1 class="text-white fw-bold mb-2" style="font-size: 2rem;">Sistem Informasi Penduduk dan Mutasi Warga</h1>
        <p class="text-white-50 mb-0" style="font-size: 1.1rem;">Desa Pulau Rakyat Tua</p>
    </div>
</div>

<!-- Container -->
<div class="container" style="padding-top: 10px;">

    <!-- Tabs -->
    <ul class="nav nav-tabs" id="dashboardTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="penduduk-tab" data-bs-toggle="tab" data-bs-target="#penduduk" type="button" role="tab">Daftar Penduduk</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="mutasi-tab" data-bs-toggle="tab" data-bs-target="#mutasi" type="button" role="tab">Riwayat Mutasi</button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="dashboardTabContent">

        <!-- Daftar Penduduk -->
        <div class="tab-pane fade show active" id="penduduk" role="tabpanel">
            <div class="table-responsive">
                <table id="tablePenduduk" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Tanggal Lahir</th>
                            <th>Jenis Kelamin</th>
                            <th>Pekerjaan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dataPenduduk as $penduduk): ?>
                            <tr>
                                <td><?= htmlspecialchars($penduduk['nik']) ?></td>
                                <td><?= htmlspecialchars($penduduk['nama']) ?></td>
                                <td><?= htmlspecialchars($penduduk['alamat']) ?></td>
                                <td><?= htmlspecialchars($penduduk['tanggal_lahir']) ?></td>
                                <td><?= htmlspecialchars($penduduk['jenis_kelamin']) ?></td>
                                <td><?= htmlspecialchars($penduduk['pekerjaan']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Riwayat Mutasi -->
        <div class="tab-pane fade" id="mutasi" role="tabpanel">
            <div class="table-responsive">
                <table id="tableMutasi" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>NIK</th>
                            <th>Jenis Mutasi</th>
                            <th>Tanggal</th>
                            <th>Alamat Baru</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dataMutasi as $mutasi): ?>
                            <tr>
                                <td><?= htmlspecialchars($mutasi['nik']) ?></td>
                                <td><?= htmlspecialchars($mutasi['jenis_mutasi']) ?></td>
                                <td><?= htmlspecialchars($mutasi['tanggal']) ?></td>
                                <td><?= htmlspecialchars($mutasi['alamat_baru']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>

<?php include "layouts/scripts.php"; ?>

<script>
    $(document).ready(function() {
        // Table Penduduk
        $('#tablePenduduk').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [
                [1, 'asc']
            ] // default sort by Nama
        });

        // Table Mutasi
        $('#tableMutasi').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [
                [2, 'desc']
            ] // default sort by Tanggal
        });
    });
</script>

<?php include "layouts/footer.php"; ?>
<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .navbar {
        background: rgba(13, 110, 253, 0.85);
        backdrop-filter: blur(10px);
    }

    .navbar-brand,

    .card {
        border-radius: 1rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .table thead {
        background-color: #0d6efd;
        color: #fff;
    }

    .table-hover tbody tr:hover {
        background-color: #e9f2ff;
    }

    .tab-content {
        margin-top: 20px;
    }

    .tab-pane {
        padding: 20px;
        background: #fff;
        border-radius: 1rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    .nav-tabs .nav-link {
        color: #0d6efd;
        /* teks biru */
        background-color: #ffffff;
        /* tab putih */
        border: 1px solid #dee2e6;
        border-bottom: none;
        /* hilangkan border bawah agar menempel ke konten */
        border-radius: .5rem .5rem 0 0;
        margin-right: 2px;
        transition: all 0.3s;
    }

    /* Hover effect */
    .nav-tabs .nav-link:hover {
        color: #0b5ed7;
        background-color: #e2e6ea;
    }

    /* Tab aktif */
    .nav-tabs .nav-link.active {
        color: #fff;
        /* teks putih */
        background-color: #0d6efd;
        /* biru */
        border-color: #0d6efd #0d6efd #fff;
    }
</style>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <!-- Brand -->
        <a class="navbar-brand text-white fw-bold" href="#">SIPM Warga</a>

        <!-- Toggler untuk mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarButtons" aria-controls="navbarButtons" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Buttons -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarButtons">
            <div class="d-flex gap-2">
                <a href="dashboard.php" class="btn btn-outline-light">Dashboard</a>
                <a href="penduduk_add.php" class="btn btn-outline-light">Pendataan Penduduk</a>
                <a href="mutasi_add.php" class="btn btn-outline-light">Mutasi Warga</a>
                <a href="logout.php" class="btn btn-danger text-white">Logout</a>
            </div>
        </div>
    </div>
</nav>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalani Cosmetic <?= isset($pageTitle) ? '— '.$pageTitle : '' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --pink:       #e91e8c;
            --pink-dark:  #c2185b;
            --pink-light: #fce4ec;
            --pink-mid:   #f48fb1;
        }
        * { box-sizing: border-box; }
        body { background: #fafafa; font-family: 'Segoe UI', sans-serif; }

        /* Navbar */
        .navbar { background: linear-gradient(135deg, var(--pink-dark), var(--pink)) !important; box-shadow: 0 2px 12px rgba(194,24,91,.3); }
        .navbar-brand { font-weight: 800; font-size: 1.25rem; color: #fff !important; letter-spacing: .5px; }
        .navbar-text  { color: rgba(255,255,255,.85) !important; font-size: .85rem; }

        /* Sidebar */
        .sidebar { min-height: calc(100vh - 60px); background: #fff; border-right: 1px solid #f3e5f5; padding: 1rem .75rem; }
        .sidebar-label { font-size: .7rem; font-weight: 700; color: #aaa; text-transform: uppercase; letter-spacing: 1px; padding: 0 .5rem; margin-bottom: .25rem; margin-top: 1rem; }
        .sidebar .nav-link { color: #555; border-radius: 10px; padding: 9px 14px; margin: 2px 0; font-size: .9rem; transition: all .18s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: var(--pink-light); color: var(--pink-dark); font-weight: 600; }
        .sidebar .nav-link i { width: 20px; margin-right: 6px; }

        /* Cards */
        .card { border: none; border-radius: 14px; box-shadow: 0 2px 14px rgba(0,0,0,.06); }
        .card-header { border-radius: 14px 14px 0 0 !important; background: #fff; border-bottom: 1px solid #f5f5f5; }

        /* Stat cards */
        .stat-card { border-radius: 14px; padding: 1.25rem 1.5rem; color: white; }
        .stat-card .stat-icon { font-size: 2.2rem; opacity: .85; }
        .stat-card .stat-num  { font-size: 1.9rem; font-weight: 800; line-height: 1; }
        .stat-card .stat-lbl  { font-size: .82rem; opacity: .9; margin-top: .2rem; }

        /* Buttons */
        .btn-pink         { background: var(--pink); color: #fff; border: none; }
        .btn-pink:hover   { background: var(--pink-dark); color: #fff; }
        .btn-outline-pink { border: 1.5px solid var(--pink); color: var(--pink); }
        .btn-outline-pink:hover { background: var(--pink-light); }

        /* Table */
        .table thead th { background: var(--pink-light); color: var(--pink-dark); font-weight: 700; border: none; font-size: .85rem; }
        .table tbody tr:hover { background: #fff5fb; }

        /* Section title */
        .section-title { color: var(--pink-dark); font-weight: 800; border-left: 4px solid var(--pink); padding-left: 12px; }

        /* Badges */
        .badge-tersedia { background:#e8f5e9; color:#2e7d32; }
        .badge-menipis  { background:#fff3e0; color:#e65100; }
        .badge-habis    { background:#ffebee; color:#c62828; }

        /* Forms */
        .form-control:focus, .form-select:focus { border-color: var(--pink); box-shadow: 0 0 0 .2rem rgba(233,30,140,.15); }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg px-4">
    <a class="navbar-brand" href="index.php">
        <i class="bi bi-stars me-2"></i>Kalani Cosmetic
    </a>
    <span class="ms-auto navbar-text me-3">
        <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?>
    </span>
    <a href="index.php?page=logout" class="btn btn-sm btn-outline-light">
        <i class="bi bi-box-arrow-right me-1"></i>Logout
    </a>
</nav>

<div class="container-fluid">
<div class="row g-0">

    <!-- Sidebar -->
    <div class="col-md-2 sidebar">
        <p class="sidebar-label">Menu Utama</p>
        <ul class="nav flex-column">
            <li><a href="index.php" class="nav-link <?= ($page??'dashboard')==='dashboard'?'active':'' ?>">
                <i class="bi bi-speedometer2"></i>Dashboard</a></li>
            <li><a href="index.php?page=produk" class="nav-link <?= ($page??'')==='produk'?'active':'' ?>">
                <i class="bi bi-box-seam"></i>Produk</a></li>
            <li><a href="index.php?page=kategori" class="nav-link <?= ($page??'')==='kategori'?'active':'' ?>">
                <i class="bi bi-tags"></i>Kategori</a></li>
            <li><a href="index.php?page=stok" class="nav-link <?= ($page??'')==='stok'?'active':'' ?>">
                <i class="bi bi-archive"></i>Manajemen Stok</a></li>
        </ul>
        <p class="sidebar-label">Pengaturan</p>
        <ul class="nav flex-column">
            <li><a href="index.php?page=register" class="nav-link <?= ($page??'')==='register'?'active':'' ?>">
                <i class="bi bi-people"></i>Kelola Admin</a></li>
            <li><a href="index.php?page=logout" class="nav-link text-danger">
                <i class="bi bi-box-arrow-right"></i>Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="col-md-10 py-4 px-4">

        <!-- Flash messages -->
        <?php if (!empty($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
            <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($_GET['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        <?php if (!empty($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($_GET['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

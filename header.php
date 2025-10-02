<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Krimpy - Toko Snack Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary-color: #A2D2FF; /* Biru muda yang lembut */
            --secondary-color: #2c3e50; /* Biru tua untuk teks */
            --background-color: #FFFFFF; /* Latar belakang putih */
        }
        body {
            background-color: var(--background-color);
            color: var(--secondary-color);
        }
        .navbar {
            background-color: #FFFFFF !important;
            box-shadow: 0 2px 4px rgba(0,0,0,.05);
        }
        .navbar-brand img {
            max-height: 40px;
            margin-right: 10px;
        }
        .navbar-brand span {
            font-weight: bold;
            color: var(--secondary-color);
            font-size: 1.5rem;
        }
        .nav-link {
            color: var(--secondary-color) !important;
            font-weight: 500;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary-color) !important;
        }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: var(--secondary-color);
            font-weight: bold;
        }
        .btn-primary:hover {
            background-color: #89CFF0;
            border-color: #89CFF0;
            color: var(--secondary-color);
        }
        .card {
            border: 1px solid #eee;
            box-shadow: 0 4px 8px rgba(0,0,0,.05);
            transition: transform .2s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,.1);
        }
        .footer {
            background-color: #FFFDD0; /* Warna Krem */
            color: var(--secondary-color);
            padding: 40px 0;
            margin-top: 40px;
            border-top: 1px solid #e9ecef;
        }
        .footer a {
            color: #0056b3; /* Biru gelap agar kontras dengan krem */
            text-decoration: none;
        }
        .footer a:hover {
            color: var(--secondary-color); /* Warna teks utama saat hover */
        }
        .hero-banner {
            position: relative;
            overflow: hidden; /* Menyembunyikan bagian lingkaran yang keluar dari banner */
        }
        .hero-banner::before, .hero-banner::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.2);
            z-index: 0;
        }
        .hero-banner::before {
            width: 200px;
            height: 200px;
            top: -50px;
            left: -50px;
        }
        .hero-banner::after {
            width: 300px;
            height: 300px;
            bottom: -100px;
            right: -100px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="asset/img/logo.jpg" alt="Krimpy Logo">
            <span>Krimpy</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="profil.php">Profil Toko</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#produk">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="keranjang.php">
                        <i class="bi bi-cart"></i> Keranjang
                        <?php
                        if (!empty($_SESSION['keranjang'])) {
                            // Menjumlahkan semua value (kuantitas) dari array keranjang
                            $jumlah_item = array_sum($_SESSION['keranjang']);
                            if ($jumlah_item > 0) {
                                echo '<span class="badge bg-danger ms-1">' . $jumlah_item . '</span>';
                            }
                        }
                        ?>
                    </a>
                </li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['user_nama']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link" href="register.php">Register</a>
                    </li>
                <?php endif; ?>
                 <li class="nav-item">
                    <a class="nav-link" href="admin/index.php">Admin</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">

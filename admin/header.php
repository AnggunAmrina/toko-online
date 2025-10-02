<?php
session_start();
require_once '../config.php';

// Cek jika admin tidak login, arahkan ke halaman login
$current_page = basename($_SERVER['PHP_SELF']);
if (!isset($_SESSION['admin_logged_in']) && $current_page != 'index.php') {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { 
            display: flex; 
            min-height: 100vh; 
            flex-direction: column; 
        }
        .main-container { 
            display: flex; 
            flex: 1; 
        }
        .sidebar {
            width: 280px;
            background-color: #343a40;
        }
        .content {
            flex: 1;
            padding: 20px;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
<?php if (isset($_SESSION['admin_logged_in'])): ?>
<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark sidebar">
    <a href="index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <i class="bi bi-shield-lock-fill me-2"></i>
        <span class="fs-4">Admin Panel</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="index.php" class="nav-link text-white <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="kelola_produk.php" class="nav-link text-white <?php echo ($current_page == 'kelola_produk.php') ? 'active' : ''; ?>">
                <i class="bi bi-box-seam me-2"></i> Kelola Produk
            </a>
        </li>
        <li>
            <a href="pesanan.php" class="nav-link text-white <?php echo ($current_page == 'pesanan.php') ? 'active' : ''; ?>">
                <i class="bi bi-receipt me-2"></i> Pesanan
            </a>
        </li>
    </ul>
    <hr>
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle me-2"></i>
            <strong>Admin</strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
        </ul>
    </div>
</div>
<main class="content">
<?php endif; ?>

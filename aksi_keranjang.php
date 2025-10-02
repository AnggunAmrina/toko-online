<?php
session_start();
require_once 'config.php';
require_once 'produk_data.php';

if (!isset($_GET['act'])) {
    header('location: index.php');
    exit();
}

$act = $_GET['act'];

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

switch ($act) {
    case 'add':
        $id = isset($_POST['id']) ? intval($_POST['id']) : (isset($_GET['id']) ? intval($_GET['id']) : 0);
        $ref = isset($_POST['ref']) ? $_POST['ref'] : (isset($_GET['ref']) ? $_GET['ref'] : 'index.php');

        if ($id > 0) {
            $product_exists = false;
            foreach ($products as $p) { if ($p['id'] == $id) { $product_exists = true; break; } }

            if ($product_exists) {
                $variant = isset($_POST['variant']) ? trim($_POST['variant']) : null;
                // Kunci keranjang adalah ID produk, atau ID-Varian jika ada varian
                $cart_key = !empty($variant) ? $id . '-' . preg_replace('/[^a-zA-Z0-9_-]/', '', str_replace(' ', '-', $variant)) : (string)$id;

                if (isset($_SESSION['keranjang'][$cart_key])) {
                    $_SESSION['keranjang'][$cart_key]++;
                } else {
                    $_SESSION['keranjang'][$cart_key] = 1;
                }
            }
        }
        header('location: ' . $ref);
        break;

    case 'ajax_update':
        header('Content-Type: application/json');
        $response = ['success' => false];

        if (isset($_POST['cart_key']) && isset($_POST['jumlah'])) {
            $cart_key = $_POST['cart_key'];
            $jumlah = intval($_POST['jumlah']);

            if (isset($_SESSION['keranjang'][$cart_key])) {
                if ($jumlah > 0) {
                    $_SESSION['keranjang'][$cart_key] = $jumlah;
                } else {
                    unset($_SESSION['keranjang'][$cart_key]);
                }
                $response = ['success' => true, 'removed' => ($jumlah <= 0), 'cart_key' => $cart_key];
            }
        }
        echo json_encode($response);
        exit();
        break;

    case 'update': // Disimpan untuk fallback jika JS tidak aktif
        if (isset($_POST['jumlah'])) {
            foreach ($_POST['jumlah'] as $cart_key => $jumlah) {
                $jumlah = intval($jumlah);
                if (isset($_SESSION['keranjang'][$cart_key])) {
                    if ($jumlah > 0) {
                        $_SESSION['keranjang'][$cart_key] = $jumlah;
                    } else {
                        unset($_SESSION['keranjang'][$cart_key]);
                    }
                }
            }
        }
        header('location: keranjang.php');
        break;

    case 'delete':
        $cart_key = isset($_GET['key']) ? $_GET['key'] : null;
        if ($cart_key && isset($_SESSION['keranjang'][$cart_key])) {
            unset($_SESSION['keranjang'][$cart_key]);
        }
        header('location: keranjang.php');
        break;

    case 'clear':
        $_SESSION['keranjang'] = [];
        header('location: keranjang.php');
        break;

    default:
        header('location: index.php');
        break;
}
exit();
?>

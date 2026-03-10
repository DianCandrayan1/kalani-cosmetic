<?php
/**
 * @package    KalaniCosmetic
 * @file       index.php
 * @description Entry point + router utama Kalani Cosmetic
 */

// PSR-4 Autoload manual
spl_autoload_register(function (string $class): void {
    $prefix = 'KalaniCosmetic\\';
    $base   = __DIR__ . '/';
    $len    = strlen($prefix);

    if (strncmp($prefix, $class, $len) !== 0) return;

    $file = $base . str_replace('\\', '/', substr($class, $len)) . '.php';
    if (file_exists($file)) require_once $file;
});

session_start();

use KalaniCosmetic\Controllers\AuthController;
use KalaniCosmetic\Controllers\KategoriController;
use KalaniCosmetic\Controllers\ProdukController;
use KalaniCosmetic\Controllers\StokController;
use KalaniCosmetic\Models\Admin;

$page   = $_GET['page']   ?? 'dashboard';
$action = $_GET['action'] ?? 'index';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Router utama — switch/case
switch ($page) {
    case 'login':
        (new AuthController())->login();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

    case 'register':
        $ctrl = new AuthController();
        if ($action === 'delete') $ctrl->deleteAdmin($id);
        else $ctrl->register();
        break;

    case 'kategori':
        $ctrl = new KategoriController();
        switch ($action) {
            case 'create': $ctrl->create();    break;
            case 'edit':   $ctrl->edit($id);   break;
            case 'delete': $ctrl->delete($id); break;
            default:       $ctrl->index();     break;
        }
        break;

    case 'produk':
        $ctrl = new ProdukController();
        switch ($action) {
            case 'create': $ctrl->create();     break;
            case 'edit':   $ctrl->edit($id);    break;
            case 'detail': $ctrl->detail($id);  break;
            case 'delete': $ctrl->delete($id);  break;
            default:       $ctrl->index();      break;
        }
        break;

    case 'stok':
        $ctrl = new StokController();
        switch ($action) {
            case 'create': $ctrl->create();     break;
            case 'delete': $ctrl->delete($id);  break;
            default:       $ctrl->index();      break;
        }
        break;

    default:
        // Dashboard — harus login
        Admin::requireLogin();
        require_once __DIR__ . '/views/dashboard/index.php';
        break;
}

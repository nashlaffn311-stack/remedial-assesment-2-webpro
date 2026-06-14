<?php
session_start();

define('BASE_PATH', __DIR__);
define('BASE_URL',  'http://localhost/smartflood_sensor');

require_once BASE_PATH . '/config/database.php';

// ---- Simple Router ----
$page       = $_GET['page']   ?? 'login';
$action     = $_GET['action'] ?? 'index';
// Halaman yang boleh diakses tanpa login
$publicPages = ['login', 'register'];
// Guard: redirect ke login jika belum login
if (!in_array($page, $publicPages) && empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/?page=login');
    exit;
}
// Guard: redirect ke dashboard jika sudah login tapi buka halaman auth
if (in_array($page, $publicPages) && !empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/?page=dashboard');
    exit;
}
// ---- Dispatch ----
switch ($page) {
    case 'login':
        require_once BASE_PATH . '/Controllers/AuthController.php';
        $ctrl = new AuthController();
        $ctrl->login();
        break;

    case 'register':
        require_once BASE_PATH . '/Controllers/AuthController.php';
        $ctrl = new AuthController();
        $ctrl->register();
        break;

    case 'logout':
        require_once BASE_PATH . '/Controllers/AuthController.php';
        $ctrl = new AuthController();
        $ctrl->logout();
        break;

    case 'dashboard':
        require_once BASE_PATH . '/Controllers/DashboardController.php';
        $ctrl = new DashboardController();
        $ctrl->index();
        break;

    case 'monitoring':
        require_once BASE_PATH . '/Controllers/MonitoringController.php';
        $ctrl = new MonitoringController();
        switch ($action) {
            case 'create': $ctrl->create(); break;
            case 'store':  $ctrl->store();  break;
            case 'edit':   $ctrl->edit();   break;
            case 'update': $ctrl->update(); break;
            case 'delete': $ctrl->delete(); break;
            default:       $ctrl->index();
        }
        break;

    default:
        http_response_code(404);
        echo '<h1>404 – Halaman tidak ditemukan</h1>';
}

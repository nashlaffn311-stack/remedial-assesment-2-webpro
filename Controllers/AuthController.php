<?php
require_once BASE_PATH . '/Models/UserModel.php';

class AuthController{
    private UserModel $model;
    public function __construct() {
        $this->model = new UserModel();
    }
    // ---- LOGIN ----
    public function login(): void {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email']    ?? '');
            $password = trim($_POST['password'] ?? '');
            // Validasi
            if (empty($email) || empty($password)) {
                $error = 'Email dan password wajib diisi.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Format email tidak valid.';
            } else {
                $user = $this->model->findByEmail($email);
                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user_id']   = $user['id'];
                    $_SESSION['user_nama'] = $user['nama'];
                    $_SESSION['user_email']= $user['email'];
                    header('Location: ' . BASE_URL . '/?page=dashboard');
                    exit;
                } else {
                    $error = 'Email atau password salah.';
                }
            }
        }
        require_once BASE_PATH . '/Views/auth/login.php';
    }
    // ---- REGISTER ----
    public function register(): void {
        $error   = '';
        $success = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama     = trim($_POST['nama']     ?? '');
            $email    = trim($_POST['email']    ?? '');
            $password = trim($_POST['password'] ?? '');
            // Validasi
            if (empty($nama) || empty($email) || empty($password)) {
                $error = 'Semua field wajib diisi.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Format email tidak valid.';
            } elseif (strlen($password) < 6) {
                $error = 'Password minimal 6 karakter.';
            } elseif ($this->model->emailExists($email)) {
                $error = 'Email sudah terdaftar.';
            } else {
                if ($this->model->create($nama, $email, $password)) {
                    $success = 'Registrasi berhasil! Silakan login.';
                } else {
                    $error = 'Gagal mendaftarkan akun. Coba lagi.';
                }
            }
        }
        require_once BASE_PATH . '/Views/auth/register.php';
    }
    // ---- LOGOUT ----
    public function logout(): void {
        $_SESSION = [];
        session_destroy();
        header('Location: ' . BASE_URL . '/?page=login');
        exit;
    }
}

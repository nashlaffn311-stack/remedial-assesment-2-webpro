<?php
require_once BASE_PATH . '/Models/MonitoringModel.php';

class MonitoringController {
    private MonitoringModel $model;
    private string $uploadDir;
    private array  $allowedExt = ['jpg', 'jpeg', 'png'];
    public function __construct() {
        $this->model     = new MonitoringModel();
        $this->uploadDir = BASE_PATH . '/Uploads/';
    }
    // ---- LIST ----
    public function index(): void {
        $userId = (int)$_SESSION['user_id'];
        $data   = $this->model->getAllByUser($userId);
        require_once BASE_PATH . '/Views/monitoring/index.php';
    }
    // ---- FORM TAMBAH ----
    public function create(): void {
        $error = '';
        require_once BASE_PATH . '/Views/monitoring/create.php';
    }
    // ---- PROSES SIMPAN ----
    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?page=monitoring');
            exit;
        }
        $userId           = (int)$_SESSION['user_id'];
        $lokasi_sungai    = trim($_POST['lokasi_sungai']    ?? '');
        $waktu_pengukuran = trim($_POST['waktu_pengukuran'] ?? '');
        $tinggi_air       = (float)($_POST['tinggi_air']    ?? 0);
        $deskripsi        = trim($_POST['deskripsi']        ?? '');

        $error = $this->validateInput($lokasi_sungai, $waktu_pengukuran, $tinggi_air, $deskripsi);
        // Upload
        $foto_bukti = '';
        if (empty($error)) {
            $upload = $this->handleUpload('foto_bukti');
            if ($upload['error']) {
                $error = $upload['error'];
            } else {
                $foto_bukti = $upload['filename'];
            }
        }
        if (empty($error)) {
            $this->model->create([
                'user_id'           => $userId,
                'lokasi_sungai'     => $lokasi_sungai,
                'waktu_pengukuran'  => $waktu_pengukuran,
                'tinggi_air'        => $tinggi_air,
                'deskripsi'         => $deskripsi,
                'foto_bukti'        => $foto_bukti,
            ]);
            header('Location: ' . BASE_URL . '/?page=monitoring&saved=1');
            exit;
        }
        require_once BASE_PATH . '/Views/monitoring/create.php';
    }
    // ---- FORM EDIT ----
    public function edit(): void {
        $id     = (int)($_GET['id'] ?? 0);
        $userId = (int)$_SESSION['user_id'];
        $row    = $this->model->findByIdAndUser($id, $userId);

        if (!$row) {
            header('Location: ' . BASE_URL . '/?page=monitoring');
            exit;
        }
        $error = '';
        require_once BASE_PATH . '/Views/monitoring/edit.php';
    }
    // ---- PROSES UPDATE ----
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?page=monitoring');
            exit;
        }
        $id               = (int)($_POST['id']               ?? 0);
        $userId           = (int)$_SESSION['user_id'];
        $lokasi_sungai    = trim($_POST['lokasi_sungai']    ?? '');
        $waktu_pengukuran = trim($_POST['waktu_pengukuran'] ?? '');
        $tinggi_air       = (float)($_POST['tinggi_air']    ?? 0);
        $deskripsi        = trim($_POST['deskripsi']        ?? '');
        $foto_lama        = trim($_POST['foto_lama']        ?? '');

        $row   = $this->model->findByIdAndUser($id, $userId);
        $error = '';
        if (!$row) {
            header('Location: ' . BASE_URL . '/?page=monitoring');
            exit;
        }
        $error = $this->validateInput($lokasi_sungai, $waktu_pengukuran, $tinggi_air, $deskripsi);

        $foto_bukti = $foto_lama; // default pakai foto lama
        if (empty($error) && !empty($_FILES['foto_bukti']['name'])) {
            $upload = $this->handleUpload('foto_bukti');
            if ($upload['error']) {
                $error = $upload['error'];
            } else {
                // Hapus foto lama
                $this->deleteFile($foto_lama);
                $foto_bukti = $upload['filename'];
            }
        }
        if (empty($error)) {
            $this->model->update($id, [
                'user_id'           => $userId,
                'lokasi_sungai'     => $lokasi_sungai,
                'waktu_pengukuran'  => $waktu_pengukuran,
                'tinggi_air'        => $tinggi_air,
                'deskripsi'         => $deskripsi,
                'foto_bukti'        => $foto_bukti,
            ]);
            header('Location: ' . BASE_URL . '/?page=monitoring&updated=1');
            exit;
        }
        require_once BASE_PATH . '/Views/monitoring/edit.php';
    }
    // ---- HAPUS ----
    public function delete(): void
    {
        $id     = (int)($_GET['id'] ?? 0);
        $userId = (int)$_SESSION['user_id'];
        $row    = $this->model->findByIdAndUser($id, $userId);
        if ($row) {
            $this->deleteFile($row['foto_bukti']);
            $this->model->delete($id, $userId);
        }
        header('Location: ' . BASE_URL . '/?page=monitoring&deleted=1');
        exit;
    }
    // ---- Helpers ----
    private function validateInput(
        string $lokasi, string $waktu, float $tinggi, string $deskripsi
    ): string {
        if (empty($lokasi))   return 'Lokasi sungai wajib diisi.';
        if (empty($waktu))    return 'Waktu pengukuran wajib diisi.';
        if ($tinggi <= 0)     return 'Tinggi air harus lebih dari 0 cm.';
        if (empty($deskripsi)) return 'Deskripsi wajib diisi.';
        return '';
    }
    private function handleUpload(string $field): array {
        if (empty($_FILES[$field]['name'])) {
            return ['error' => 'File foto wajib diunggah.', 'filename' => ''];
        }
        $file    = $_FILES[$field];
        $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $maxSize = 5 * 1024 * 1024; // 5 MB

        if (!in_array($ext, $this->allowedExt)) {
            return ['error' => 'Format file harus JPG, JPEG, atau PNG.', 'filename' => ''];
        }
        if ($file['size'] > $maxSize) {
            return ['error' => 'Ukuran file maksimal 5 MB.', 'filename' => ''];
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['error' => 'Gagal mengunggah file.', 'filename' => ''];
        }
        $newName = uniqid('flood_', true) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $this->uploadDir . $newName)) {
            return ['error' => 'Gagal menyimpan file ke server.', 'filename' => ''];
        }
        return ['error' => '', 'filename' => $newName];
    }
    private function deleteFile(string $filename): void {
        if ($filename && file_exists($this->uploadDir . $filename)) {
            unlink($this->uploadDir . $filename);
        }
    }
}
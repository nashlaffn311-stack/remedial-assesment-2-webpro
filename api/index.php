<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/Models/MonitoringModel.php';
// ---- Parse request URI ----
$requestUri  = $_SERVER['REQUEST_URI'];
// Strip query string
$path        = strtok($requestUri, '?');
// Remove script prefix: /smartflood_sensor/api
$path        = preg_replace('#^.*/smartflood_sensor/api#', '', $path);
$path        = trim($path, '/');
$segments    = explode('/', $path);
$resource    = $segments[0] ?? '';   // e.g. "monitoring"
$id          = isset($segments[1]) && is_numeric($segments[1]) ? (int)$segments[1] : null;
$method = $_SERVER['REQUEST_METHOD'];
// ---- Route: /api/monitoring ----
if ($resource !== 'monitoring') {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Endpoint tidak ditemukan.']);
    exit;
}
$model = new MonitoringModel();
// Read raw body for PUT / PATCH
$bodyRaw  = file_get_contents('php://input');
$bodyData = json_decode($bodyRaw, true) ?? [];
switch ($method) {
    // ---- GET /api/monitoring ----
    case 'GET':
        if ($id === null) {
            $rows = $model->getAll();
            echo json_encode([
                'success' => true,
                'count'   => count($rows),
                'data'    => $rows,
            ]);
        } else {
            $row = $model->findById($id);
            if ($row) {
                echo json_encode(['success' => true, 'data' => $row]);
            } else {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan.']);
            }
        }
        break;
    // ---- POST /api/monitoring ----
    case 'POST':
        // Expect JSON body or form-data (without file via API)
        $input = empty($bodyData) ? $_POST : $bodyData;

        $required = ['user_id', 'lokasi_sungai', 'waktu_pengukuran', 'tinggi_air', 'deskripsi'];
        foreach ($required as $field) {
            if (empty($input[$field])) {
                http_response_code(422);
                echo json_encode(['success' => false, 'message' => "Field '{$field}' wajib diisi."]);
                exit;
            }
        }
        $data = [
            'user_id'           => (int)$input['user_id'],
            'lokasi_sungai'     => trim($input['lokasi_sungai']),
            'waktu_pengukuran'  => trim($input['waktu_pengukuran']),
            'tinggi_air'        => (float)$input['tinggi_air'],
            'deskripsi'         => trim($input['deskripsi']),
            'foto_bukti'        => trim($input['foto_bukti'] ?? 'api_upload.jpg'),
        ];
        if ($model->create($data)) {
            http_response_code(201);
            echo json_encode(['success' => true, 'message' => 'Data monitoring berhasil ditambahkan.']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data.']);
        }
        break;
    // ---- PUT / PATCH /api/monitoring/{id} ----
    case 'PUT':
    case 'PATCH':
        if ($id === null) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID wajib disertakan.']);
            exit;
        }
        $row = $model->findById($id);
        if (!$row) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan.']);
            exit;
        }
        $data = [
            'user_id'           => (int)($bodyData['user_id']           ?? $row['user_id']),
            'lokasi_sungai'     => trim($bodyData['lokasi_sungai']      ?? $row['lokasi_sungai']),
            'waktu_pengukuran'  => trim($bodyData['waktu_pengukuran']   ?? $row['waktu_pengukuran']),
            'tinggi_air'        => (float)($bodyData['tinggi_air']      ?? $row['tinggi_air']),
            'deskripsi'         => trim($bodyData['deskripsi']          ?? $row['deskripsi']),
            'foto_bukti'        => trim($bodyData['foto_bukti']         ?? $row['foto_bukti']),
        ];
        if ($model->update($id, $data)) {
            echo json_encode(['success' => true, 'message' => 'Data monitoring berhasil diperbarui.']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data.']);
        }
        break;
    // ---- DELETE /api/monitoring/{id} ----
    case 'DELETE':
        if ($id === null) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID wajib disertakan.']);
            exit;
        }
        $row = $model->findById($id);
        if (!$row) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan.']);
            exit;
        }
        // Hapus file jika ada
        $filePath = BASE_PATH . '/Uploads/' . $row['foto_bukti'];
        if ($row['foto_bukti'] && file_exists($filePath)) {
            unlink($filePath);
        }
        // Note: delete by ID only (API admin), pass user_id 0 to skip user check
        $db = getDB();
        $stmt = $db->prepare('DELETE FROM monitoring WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        echo json_encode(['success' => true, 'message' => 'Data monitoring berhasil dihapus.']);
        break;
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan.']);
}
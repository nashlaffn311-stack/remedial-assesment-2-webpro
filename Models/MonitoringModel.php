<?php
require_once BASE_PATH . '/config/database.php';
class MonitoringModel{
    private mysqli $db;
    public function __construct() {
        $this->db = getDB();
    }
    // ---- Helper untuk menentukan status banjir otomatis dari tinggi air ----
    public static function hitungStatus(float $tinggi): string {
        if ($tinggi <= 50)  return 'Aman';
        if ($tinggi <= 100) return 'Waspada';
        return 'Bahaya';
    }
    // ---- SELECT ----
    public function getAllByUser(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM monitoring WHERE user_id = ? ORDER BY waktu_pengukuran DESC'
        );
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function getAll(): array {
        $result = $this->db->query(
            'SELECT m.*, u.nama AS nama_user FROM monitoring m
             JOIN users u ON u.id = m.user_id
             ORDER BY m.waktu_pengukuran DESC'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            'SELECT m.*, u.nama AS nama_user FROM monitoring m
             JOIN users u ON u.id = m.user_id
             WHERE m.id = ? LIMIT 1'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }
    public function findByIdAndUser(int $id, int $userId): ?array {
        $stmt = $this->db->prepare(
            'SELECT * FROM monitoring WHERE id = ? AND user_id = ? LIMIT 1'
        );
        $stmt->bind_param('ii', $id, $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }
    // ---- Stats ----
    public function countByUser(int $userId): int {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM monitoring WHERE user_id = ?');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        return (int)$count;
    }
    public function countByUserAndStatus(int $userId, string $status): int {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM monitoring WHERE user_id = ? AND status_banjir = ?'
        );
        $stmt->bind_param('is', $userId, $status);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        return (int)$count;
    }
    public function getLatestByUser(int $userId, int $limit = 5): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM monitoring WHERE user_id = ?
             ORDER BY waktu_pengukuran DESC LIMIT ?'
        );
        $stmt->bind_param('ii', $userId, $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    // ---- INSERT ----
    public function create(array $data): bool {
        $data['status_banjir'] = self::hitungStatus((float)$data['tinggi_air']);
        $stmt = $this->db->prepare(
            'INSERT INTO monitoring
             (user_id, lokasi_sungai, waktu_pengukuran, tinggi_air, status_banjir, deskripsi, foto_bukti)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param(
            'issdsss',
            $data['user_id'],
            $data['lokasi_sungai'],
            $data['waktu_pengukuran'],
            $data['tinggi_air'],
            $data['status_banjir'],
            $data['deskripsi'],
            $data['foto_bukti']
        );
        return $stmt->execute();
    }
    // ---- UPDATE ----
    public function update(int $id, array $data): bool {
        $data['status_banjir'] = self::hitungStatus((float)$data['tinggi_air']);
        $stmt = $this->db->prepare(
            'UPDATE monitoring
             SET lokasi_sungai=?, waktu_pengukuran=?, tinggi_air=?,
                 status_banjir=?, deskripsi=?, foto_bukti=?
             WHERE id=? AND user_id=?'
        );
        $stmt->bind_param(
            'ssdsssii',
            $data['lokasi_sungai'],
            $data['waktu_pengukuran'],
            $data['tinggi_air'],
            $data['status_banjir'],
            $data['deskripsi'],
            $data['foto_bukti'],
            $id,
            $data['user_id']
        );
        return $stmt->execute();
    }
    // ---- DELETE ----
    public function delete(int $id, int $userId): bool {
        $stmt = $this->db->prepare('DELETE FROM monitoring WHERE id = ? AND user_id = ?');
        $stmt->bind_param('ii', $id, $userId);
        return $stmt->execute();
    }
}

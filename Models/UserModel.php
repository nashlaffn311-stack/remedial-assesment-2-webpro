<?php
require_once BASE_PATH . '/config/database.php';
class UserModel {
    private mysqli $db;
    public function __construct() {
        $this->db = getDB();
    }
    /** Mencari user berdasarkan email */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    /** Mencari user berdasarkan id */
    public function findById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }
    /** Buat user baru */
    public function create(string $nama, string $email, string $password): bool {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare(
            'INSERT INTO users (nama, email, password) VALUES (?, ?, ?)'
        );
        $stmt->bind_param('sss', $nama, $email, $hash);
        return $stmt->execute();
    }
    /** Cek apakah email sudah terdaftar */
    public function emailExists(string $email): bool {
        $stmt = $this->db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }
}

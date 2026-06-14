<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       
define('DB_PASS', '');    
define('DB_NAME', 'smartflood_sensor');
define('DB_CHARSET', 'utf8mb4');
/**
 * Mengembalikan koneksi MySQLi (singleton sederhana).
 */
function getDB(): mysqli {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            http_response_code(500);
            die(json_encode([
                'success' => false,
                'message' => 'Koneksi database gagal: ' . $conn->connect_error,
            ]));
        }
        $conn->set_charset(DB_CHARSET);
    }
    return $conn;
}

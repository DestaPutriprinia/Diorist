<?php
// config/Database.php

class Database {
    private static $instance = null;
    private $conn;
    
    private $host = "localhost";
    private $db_name = "db_diorist"; // <-- PASTIKAN NAMA INI SAMA DENGAN DATABASE ANDA
    private $username = "root";
    private $password = "";

    private function __construct() {
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exception) {
            // FIX: sebelumnya di sini hanya "echo" lalu kode tetap lanjut jalan dengan
            // $this->conn = null, sehingga error sesungguhnya baru muncul jauh di bawah
            // sebagai "Call to a member function prepare() on null" yang membingungkan.
            // Sekarang exception dilempar ulang supaya pesan errornya jelas dari sumbernya.
            die("Koneksi database gagal: " . $exception->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>
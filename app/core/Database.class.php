<?php
class Database {
    protected $pdo;
    public function __construct($config = []) {
        $host = $config['host'] ?? '127.0.0.1';
        $db   = $config['database'] ?? 'cafe_resto';
        $user = $config['username'] ?? 'root';
        $pass = $config['password'] ?? '';
        $dsn = "mysql:host={$host};dbname={$db};charset=utf8mb4";
        try {
            $this->pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        } catch (PDOException $e) {
            die('Database connection failed: ' . $e->getMessage());
        }
    }
    public function pdo() { return $this->pdo; }
}

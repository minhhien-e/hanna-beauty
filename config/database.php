<?php
class Database
{
    private string $host;
    private string $username;
    private string $password;
    private string $database;
    private int $port;
    public function __construct()
    {
        $this->host = $_ENV['HOST'] ?? 'localhost';
        $this->username = $_ENV['USERNAME'] ?? '';
        $this->password = $_ENV['PASSWORD'] ?? '';
        $this->database = $_ENV['DATABASE'] ?? '';
        $this->port = $_ENV['PORT'] ?? 3306;
    }
    public function connect(): PDO
    {
        try {
            $conn = new PDO(
                "mysql:host={$this->host};port={$this->port};dbname={$this->database};charset=utf8mb4",
                $this->username,
                $this->password
            );

            $conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $conn;

        } catch (PDOException $e) {
            die('Database connection failed: ' . $e->getMessage());
        }
    }
}
<?php
class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    private string $dbType   = 'mysql';
    private string $dbName   = 'iti_46';
    private string $host     = 'localhost';
    private string $userName = 'root';
    private string $password = '01154';

    private function __construct()
    {
        try {
            $this->pdo = new PDO(
                "{$this->dbType}:host={$this->host};dbname={$this->dbName};charset=utf8",
                $this->userName,
                $this->password
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    private function __clone() {}

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }
}
?>
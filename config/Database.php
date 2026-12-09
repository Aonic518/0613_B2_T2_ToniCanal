<?php
/** Connexió única a MySQL mitjançant PDO (patró Singleton). */
class Database
{
    private static ?Database $instance = null;
    private PDO $connection;

    private string $host = 'localhost';
    private string $dbname = 'mini_mvc';
    private string $username = 'tasca_user';
    private string $password = 'Tasca2026!';

    /** Evita crear connexions des de fora de la classe. */
    private function __construct()
    {
        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
        $this->connection = new PDO($dsn, $this->username, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    /** Retorna sempre la mateixa instància de Database. */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /** Retorna la connexió PDO. */
    public function getConnection(): PDO
    {
        return $this->connection;
    }

    private function __clone() {}
}

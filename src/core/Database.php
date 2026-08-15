<?php

class Database
{
    private static ?Database $instance = null;
    private PDO $connexion;

    private function __construct()
    {
        try {
            $host     = 'localhost';
            $dbname   = 'stroremanager';
            $user     = 'postgres';
            $password = 'postgres';

            $dsnPostgres = "pgsql:host=$host;dbname=$dbname;";

            $this->connexion = new PDO($dsnPostgres, $user, $password, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT            => 10,
            ]);
        } catch (PDOException $e) {

            $dbPath = dirname(dirname(__DIR__)) . '/erp.db';
            $dsnSQLite = "sqlite:" . $dbPath;

            $this->connexion = new PDO($dsnSQLite, null, null, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);

            $this->connexion->exec('PRAGMA foreign_keys = ON');
        }
    }

    private function __clone() {}

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->connexion;
    }

    public static function select(string $sql, array $datas = [], bool $single = true): array
    {
        $pdo = self::getInstance()->getConnection();
        $statement = $pdo->prepare($sql);
        $statement->execute($datas);
        return $single ? $statement->fetch() : $statement->fetchAll();
    }

    public static function modify(string $sql, array $datas = []): int
    {
        $pdo = self::getInstance()->getConnection();
        $statement = $pdo->prepare($sql);
        $statement->execute($datas);

        if (str_starts_with(strtoupper(trim($sql)), 'INSERT')) {
            return (int) $pdo->lastInsertId();
        }
        return $statement->rowCount();
    }
}

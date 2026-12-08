<?php

class Database {
  private ?PDO $connection = null;

  public function __construct(string $host, string $name, string $user, string $pass) {
    $this->connect($host, $name, $user, $pass);
  }

  private function connect(string $host, string $name, string $user, string $pass): void {
    try {
      $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";
      $this->connection = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        PDO::ATTR_EMULATE_PREPARES   => false,
      ]);
    } catch (PDOException $e) {
      error_log('Database connection error: ' . $e->getMessage());
      $this->connection = null;
    }
  }

  public function getConnection(): ?PDO {
    return $this->connection;
  }
}

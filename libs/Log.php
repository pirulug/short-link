<?php

class Log {
  private ?PDO $pdo;
  private string $logFilePath;

  public function __construct(?PDO $connect, string $logFilePath = 'log/actions.log') {
    $this->pdo         = $connect;
    $this->logFilePath = $logFilePath;
  }

  /**
   * Registra una acción en la base de datos y en el archivo de log.
   */
  public function logAction($userId, string $action, string $description = ''): bool {
    $timestamp       = date('Y-m-d H:i:s');
    $safeUserId      = (string) ($userId ?? 0);
    $safeAction      = mb_substr($action, 0, 100);
    $safeDescription = mb_substr($description, 0, 100);

    if ($this->pdo instanceof PDO) {
      try {
        $sql  = 'INSERT INTO user_logs (user_id, action, description, timestamp) VALUES (:user_id, :action, :description, :timestamp)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':user_id', $safeUserId, PDO::PARAM_STR);
        $stmt->bindValue(':action', $safeAction, PDO::PARAM_STR);
        $stmt->bindValue(':description', $safeDescription, PDO::PARAM_STR);
        $stmt->bindValue(':timestamp', $timestamp, PDO::PARAM_STR);
        $stmt->execute();
      } catch (PDOException $e) {
        error_log('Error en logAction (DB): ' . $e->getMessage());
      }
    }

    $logMessage = "[{$timestamp}] [User ID: {$safeUserId}] [Action: {$action}] {$description}" . PHP_EOL;
    $this->writeToFile($logMessage);

    return true;
  }

  /**
   * Obtiene logs de un usuario específico.
   */
  public function getLogsByUser($userId): array {
    if (!$this->pdo instanceof PDO) {
      return [];
    }

    try {
      $sql  = 'SELECT user_logs.*, users.user_name, users.user_email
               FROM user_logs
               INNER JOIN users ON user_logs.user_id = users.user_id
               WHERE user_logs.user_id = :user_id
               ORDER BY user_logs.timestamp DESC';
      $stmt = $this->pdo->prepare($sql);
      $stmt->bindValue(':user_id', (int) $userId, PDO::PARAM_INT);
      $stmt->execute();

      return $stmt->fetchAll(PDO::FETCH_OBJ);
    } catch (PDOException $e) {
      error_log('Error en getLogsByUser: ' . $e->getMessage());
      return [];
    }
  }

  private function writeToFile(string $message): void {
    $directory = dirname($this->logFilePath);
    if (!is_dir($directory)) {
      @mkdir($directory, 0755, true);
    }

    @file_put_contents($this->logFilePath, $message, FILE_APPEND | LOCK_EX);
  }
}

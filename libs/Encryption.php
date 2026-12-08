<?php

class Encryption {
  private string $method;
  private string $secretKey;
  private string $secretIv;

  public function __construct(
    string $method = 'AES-256-CBC',
    string $secretKey = '$SHORTLINK@2026PIRU',
    string $secretIv = '456232132132432234132'
  ) {
    $this->method    = $method;
    $this->secretKey = hash('sha256', $secretKey);
    $this->secretIv  = substr(hash('sha256', $secretIv), 0, 16);
  }

  /**
   * Encripta una cadena usando el método configurado.
   *
   * @throws Exception
   */
  public function encrypt(string $string): string {
    $encrypted = openssl_encrypt($string, $this->method, $this->secretKey, 0, $this->secretIv);

    if ($encrypted === false) {
      throw new Exception('Encryption failed.');
    }

    return base64_encode($encrypted);
  }

  /**
   * Desencripta una cadena encriptada previamente.
   *
   * @throws Exception
   */
  public function decrypt(string $string): string {
    $decoded = base64_decode($string, true);
    if ($decoded === false) {
      throw new Exception('Decryption failed.');
    }

    $decrypted = openssl_decrypt($decoded, $this->method, $this->secretKey, 0, $this->secretIv);

    if ($decrypted === false) {
      throw new Exception('Decryption failed.');
    }

    return $decrypted;
  }

  /**
   * Desencripta devolviendo null en caso de cadena inválida o manipulada.
   */
  public function safeDecrypt(?string $string): ?string {
    if ($string === null || $string === '') {
      return null;
    }

    try {
      return $this->decrypt($string);
    } catch (Throwable $e) {
      return null;
    }
  }

  /**
   * Genera un hash seguro de contraseña usando password_hash.
   */
  public function hashPassword(string $plainPassword): string {
    return password_hash($plainPassword, PASSWORD_DEFAULT);
  }

  /**
   * Verifica una contraseña soportando tanto password_hash() como el esquema heredado AES.
   */
  public function verifyPassword(string $plainPassword, string $storedHash): bool {
    if ($storedHash === '') {
      return false;
    }

    $info = password_get_info($storedHash);
    if (!empty($info['algo'])) {
      return password_verify($plainPassword, $storedHash);
    }

    // Compatibilidad con contraseñas almacenadas con el cifrado heredado
    try {
      return hash_equals($storedHash, $this->encrypt($plainPassword));
    } catch (Throwable $e) {
      return false;
    }
  }

  /**
   * Indica si una contraseña almacenada debe actualizarse a password_hash().
   */
  public function needsPasswordRehash(string $storedHash): bool {
    $info = password_get_info($storedHash);
    if (empty($info['algo'])) {
      return true;
    }
    return password_needs_rehash($storedHash, PASSWORD_DEFAULT);
  }
}

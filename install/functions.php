<?php

function e($value): string {
  return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function generarCadenaAleatoria(string $tipo = 'mixto', bool $mayusculas = false, int $longitud = 24, bool $incluirEspeciales = false): string {
  $numeros          = '0123456789';
  $letrasMinusculas = 'abcdefghijklmnopqrstuvwxyz';
  $letrasMayusculas = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
  $especiales       = '!@#%^&*()-_=+[]{}|;:,.?';

  if ($tipo === 'numeros') {
    $caracteres = $numeros;
  } elseif ($tipo === 'letras') {
    $caracteres = $mayusculas ? $letrasMinusculas . $letrasMayusculas : $letrasMinusculas;
  } else {
    $caracteres = $numeros . $letrasMinusculas . ($mayusculas ? $letrasMayusculas : '');
  }

  if ($incluirEspeciales) {
    $caracteres .= $especiales;
  }

  $maxIndex = strlen($caracteres) - 1;
  $cadena   = '';
  for ($i = 0; $i < $longitud; $i++) {
    $cadena .= $caracteres[random_int(0, $maxIndex)];
  }

  return $cadena;
}

function detectBaseUrl(): string {
  $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);
  $scheme  = $isHttps ? 'https' : 'http';
  $host    = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost');

  // Quitar /install del path actual
  $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/install/index.php'));
  $basePath  = preg_replace('#/install/?$#', '', $scriptDir);
  $basePath  = rtrim((string) $basePath, '/');

  return $scheme . '://' . $host . $basePath;
}

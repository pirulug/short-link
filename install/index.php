<?php

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$currentStep = isset($_GET['step']) ? (int) $_GET['step'] : 1;
if ($currentStep < 1 || $currentStep > 5) {
  $currentStep = 1;
}

if (file_exists(__DIR__ . '/../config.php') && $currentStep !== 5) {
  header('Location: ../');
  exit;
}

require_once __DIR__ . '/functions.php';

$stepFiles = [
  1 => __DIR__ . '/steps/step1_welcome.php',
  2 => __DIR__ . '/steps/step2_requirements.php',
  3 => __DIR__ . '/steps/step3_database.php',
  4 => __DIR__ . '/steps/step4_siteconfig.php',
  5 => __DIR__ . '/steps/step5_finish.php',
];

include $stepFiles[$currentStep];

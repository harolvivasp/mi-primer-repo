<?php
declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

$host = '127.0.0.1';
$db   = 'conservas_murcia';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";

$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

try {
  $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
  // En clase es útil ver el error; en producción, log y mensaje genérico
  exit('Error de conexión BD: ' . $e->getMessage());
}

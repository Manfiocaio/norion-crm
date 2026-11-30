<?php
// ============================================================
// ARQUIVO: config/db.php
// O QUE FAZ: Conecta o PHP ao banco de dados MySQL
// ============================================================

$mysqlHost = getenv('MYSQLHOST') ?: 'localhost';
$mysqlPort = getenv('MYSQLPORT') ?: '3306';
$mysqlUser = getenv('MYSQLUSER') ?: 'root';
$mysqlPass = getenv('MYSQLPASSWORD') ?: '';
$mysqlDb   = getenv('MYSQLDATABASE') ?: 'norion_crm';

$conexao = mysqli_connect(
    $mysqlHost,
    $mysqlUser,
    $mysqlPass,
    $mysqlDb,
    (int)$mysqlPort
);

if (!$conexao) {
    die("Erro de conexão: " . mysqli_connect_error());
}

mysqli_set_charset($conexao, "utf8mb4");

// ── Chave da Google Places API ──
// Usada pelo módulo de Prospecção
// NUNCA exponha esta chave em código público ou frontend JS
define('GOOGLE_PLACES_KEY', getenv('GOOGLE_PLACES_KEY') ?: '');
?>
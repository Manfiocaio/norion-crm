<?php
require_once 'config/db.php';

$token = getenv('IMPORT_DB_TOKEN') ?: '';
if (!$token || ($_GET['token'] ?? '') !== $token) {
    http_response_code(404);
    exit;
}

$payload = getenv('IMPORT_DB_B64') ?: '';
if ($payload === '') {
    $payload = (getenv('IMPORT_DB_B64_A') ?: '')
             . (getenv('IMPORT_DB_B64_B') ?: '')
             . (getenv('IMPORT_DB_B64_C') ?: '')
             . (getenv('IMPORT_DB_B64_D') ?: '');
}
if ($payload === '') {
    http_response_code(400);
    echo 'IMPORT_DB_B64 ausente';
    exit;
}

$sql = gzdecode(base64_decode($payload, true));
if ($sql === false) {
    http_response_code(400);
    echo 'Payload inválido';
    exit;
}

mysqli_set_charset($conexao, 'utf8mb4');
if (!mysqli_multi_query($conexao, $sql)) {
    http_response_code(500);
    echo 'Erro: ' . mysqli_error($conexao);
    exit;
}
do {
    if ($result = mysqli_store_result($conexao)) {
        mysqli_free_result($result);
    }
} while (mysqli_more_results($conexao) && mysqli_next_result($conexao));

if (mysqli_errno($conexao)) {
    http_response_code(500);
    echo 'Erro: ' . mysqli_error($conexao);
    exit;
}

echo 'Banco importado com sucesso';

<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método inválido');
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    http_response_code(400);
    exit('ID inválido');
}

$stmt = $pdo->prepare("
    UPDATE projetos
    SET 
        status = 'recusado',
        data_fechamento = NOW()
    WHERE id = ?
");

$stmt->execute([$id]);

echo 'OK';

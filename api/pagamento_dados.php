<?php
require __DIR__ . '/config.php';


$id = (int)$_GET['id'];

// USUÁRIO
$u = $pdo->prepare("SELECT nome, pix, banco FROM usuarios WHERE id=?");
$u->execute([$id]);
$usuario = $u->fetch(PDO::FETCH_ASSOC);

// PROJETOS NÃO PAGOS
$p = $pdo->prepare("
SELECT 
    p.id,
    p.nome,
    (p.valor * s.porcentagem / 100) AS comissao
FROM projetos p
JOIN servicos s ON s.id = p.servico_id
WHERE p.indicador_id = ? AND p.pago = 0 AND p.status = 'fechado'
");
$p->execute([$id]);

echo json_encode([
    'usuario' => $usuario,
    'projetos' => $p->fetchAll(PDO::FETCH_ASSOC)
]);

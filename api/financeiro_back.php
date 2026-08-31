<?php
require __DIR__ . '/config.php';

if (isset($_GET['excluir'])) {
    $id = (int) $_GET['excluir'];

    $stmt = $pdo->prepare("DELETE FROM projetos WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: financeiro.php");
    exit;
}

$sql = "
SELECT
    p.id,
    p.nome,
    p.status,
    p.valor,
    p.pago,
    s.nome AS servico,
    s.porcentagem,
    (p.valor * s.porcentagem / 100) AS comissao,
    (p.valor - (p.valor * s.porcentagem / 100)) AS lucro,
    u.nome AS indicador
FROM projetos p
JOIN servicos s ON s.id = p.servico_id
LEFT JOIN usuarios u ON u.id = p.indicador_id
";

$stmt = $pdo->query($sql);
$projetos = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* ================= TOTAIS ================= */
$resumo = $pdo->query("
SELECT
    COUNT(*) AS quantidade_projetos,
    SUM(CASE WHEN p.pago = 1 THEN 1 ELSE 0 END) AS projetos_fechados,
    AVG(valor) AS ticket_medio,
    SUM(valor) AS total_projetos,
    SUM(valor * s.porcentagem / 100) AS total_comissoes,
    SUM(valor - (valor * s.porcentagem / 100)) AS lucro_total,
    AVG(100 - s.porcentagem) AS margem_media
FROM projetos p
JOIN servicos s ON s.id = p.servico_id
WHERE p.pago = 1
")->fetch(PDO::FETCH_ASSOC);

// Se quiser calcular a margem média de forma mais precisa:
// $resumo['margem_media'] = ($resumo['lucro_total'] / $resumo['total_projetos']) * 100;
?>
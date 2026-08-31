<?php
require __DIR__ . '/config.php';

// ================== SESSÃO ==================
if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}

// Verifica se é admin
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id   = $_SESSION['id'];
$tipo = $_SESSION['tipo'];

// ================== USUÁRIO ==================
$u = $pdo->prepare("SELECT nome, email, telefone, pix, banco, agencia, conta, foto FROM usuarios WHERE id=?");
$u->execute([$id]);
$user = $u->fetch(PDO::FETCH_ASSOC);

// 👉 protege sessão quebrada
if (!$user) {
    session_destroy();
    header("Location: ../login.php");
    exit;
}

// ================== EXCLUIR ==================
if (isset($_GET['excluir'])) {
    $idExcluir = (int) $_GET['excluir'];

    $stmt = $pdo->prepare("DELETE FROM projetos WHERE id = ?");
    $stmt->execute([$idExcluir]);

    header("Location: financeiro.php");
    exit;
}

// ================== PROJETOS ==================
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
$projetos = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

// ================== RESUMO ==================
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

// 👉 garante valores
$resumo = $resumo ?: [
    'quantidade_projetos' => 0,
    'projetos_fechados'   => 0,
    'ticket_medio'       => 0,
    'total_projetos'     => 0,
    'total_comissoes'    => 0,
    'lucro_total'        => 0,
    'margem_media'       => 0,
];

// 👉 evita divisão por zero
if ($resumo['total_projetos'] > 0) {
    $resumo['margem_media'] = ($resumo['lucro_total'] / $resumo['total_projetos']) * 100;
} else {
    $resumo['margem_media'] = 0;
}

// ================== ÚLTIMOS ==================
$sql_ultimos = "
SELECT
    p.id,
    p.nome,
    p.status,
    p.valor,
    p.pago,
    s.nome AS servico,
    u.nome AS indicador
FROM projetos p
JOIN servicos s ON s.id = p.servico_id
LEFT JOIN usuarios u ON u.id = p.indicador_id
ORDER BY p.id DESC
LIMIT 5
";

$ultimos_projetos = $pdo->query($sql_ultimos)->fetchAll(PDO::FETCH_ASSOC) ?: [];
?>

<?php
require __DIR__ . '/config.php';

/**
 * ==========================
 * RESOLVER INDICADOR
 * ==========================
 */

$codigo = $_GET['codigo'] ?? null;
$indicador = 1; // fallback padrão

if ($codigo) {
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE codigo_indicacao = ?");
    $stmt->execute([$codigo]);
    $idIndicador = $stmt->fetchColumn();

    if ($idIndicador) {
        $indicador = (int)$idIndicador;
    }
}

// (opcional) salvar na sessão
$_SESSION['indicador'] = $indicador;


/**
 * ==========================
 * BUSCA SERVIÇOS
 * ==========================
 */
$servicos = $pdo->query("
    SELECT id, nome 
    FROM servicos 
    ORDER BY nome
")->fetchAll(PDO::FETCH_ASSOC);


/**
 * ==========================
 * SALVAR INDICADO
 * ==========================
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$stmt = $pdo->prepare("
    INSERT INTO projetos (
        indicador_id,
        nome,
        email,
        telefone,
        servico_id,
        servicos_name
    ) VALUES (
        ?, ?, ?, ?, ?, ?
    )
");

$stmt->execute([
    $indicador,
    trim($_POST['nome']),
    trim($_POST['email']),
    trim($_POST['telefone']),
    (int)$_POST['servico'],
    trim($_POST['servicos_name'])
]);


    // Email simples (funciona em VPS configurada)
    mail(
        $_POST['email'],
        'Recebemos seu contato',
        'Nossa equipe entrará em contato em breve.'
    );

    echo "Contato enviado com sucesso!";
}
?>
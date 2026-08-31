<?php
require __DIR__ . '/config.php';

/**
 * ==========================
 * RESOLVER INDICADOR
 * ==========================
 */

$codigo = $_GET['codigo'] ?? null;
$indicador = 1; // fallback padr�o

if ($codigo) {
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE codigo_indicacao = ?");
    $stmt->execute([$codigo]);
    $idIndicador = $stmt->fetchColumn();

    if ($idIndicador) {
        $indicador = (int)$idIndicador;
    }
}

// (opcional) salvar na sess�o
$_SESSION['indicador'] = $indicador;


/**
 * ==========================
 * BUSCA SERVI�OS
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

    if ($stmt->execute([
        $indicador,
        trim($_POST['nome']),
        trim($_POST['email']),
        trim($_POST['telefone']),
        (int)$_POST['servico'],
        trim($_POST['servicos_name'])
    ])) {

        // 👉 Buscar dados do indicador
        $busca = $pdo->prepare("SELECT nome, email FROM usuarios WHERE id = ?");
        $busca->execute([$indicador]);
        $dadosIndicador = $busca->fetch(PDO::FETCH_ASSOC);

require __DIR__ . '/../email/MailService.php';

        $indicadorArr = [
            'nome'  => $dadosIndicador['nome'],
            'email' => $dadosIndicador['email']
        ];

        $indicadoArr = [
            'nome'  => trim($_POST['nome']),
            'email' => trim($_POST['email'])
        ];

        try {
            MailService::novoIndicado($indicadorArr, $indicadoArr);
        } catch (Exception $e) {
            error_log("Erro email indicado: " . $e->getMessage());
        }

        echo "Contato enviado com sucesso!";
    }
}
?>

<?php
require __DIR__ . '/config.php';


$indicador = $_GET['ref'] ?? 0;

// BUSCA SERVIÇOS CADASTRADOS
$servicos = $pdo->query("SELECT id, nome FROM servicos ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);

if ($_POST) {
    $stmt = $pdo->prepare("
        INSERT INTO projetos (indicador_id, nome, email, telefone, servico_id)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $indicador,
        $_POST['nome'],
        $_POST['email'],
        $_POST['telefone'],
        $_POST['servico']
    ]);

    mail($_POST['email'], 'Recebemos seu contato', 'Nossa equipe entrará em contato.');
    echo "Contato enviado com sucesso!";
}
?>

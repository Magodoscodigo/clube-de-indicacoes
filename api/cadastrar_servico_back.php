<?php
require __DIR__ . '/config.php';


$msg = '';

if (isset($_POST['cadastrar'])) {
    $nome = trim($_POST['nome']);
    $porcentagem = str_replace(',', '.', $_POST['porcentagem']);

    if (!empty($nome) && is_numeric($porcentagem)) {

        $stmt = $pdo->prepare("INSERT INTO servicos (nome, porcentagem) VALUES (:nome, :porcentagem)");
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':porcentagem', $porcentagem);
        $stmt->execute();

        $msg = "Serviço cadastrado com sucesso!";
    } else {
        $msg = "Preencha todos os campos corretamente.";
    }
}
?>
<?php

require __DIR__ . '/config.php';

$projeto_id = intval($_GET['id']);

// Buscar informações do projeto
$query = "SELECT p.*, s.porcentagem, s.nome as servico_nome 
          FROM projetos p 
          LEFT JOIN servicos s ON p.servico_id = s.id 
          WHERE p.id = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$projeto_id]);
$projeto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$projeto) {
    die('Projeto não encontrado.');
}

if ($projeto['status'] == 'fechado') {
    die('Este projeto já está fechado.');
}

// Processar o fechamento - Agora aceita qualquer POST com 'valor'
// Processar o fechamento - Agora aceita qualquer POST com 'valor'
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['valor'])) {

        $valor = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);

        if (!$valor || $valor <= 0) {
            $erro = 'Por favor, insira um valor válido maior que zero.';
        } else {
            try {

                // Iniciar transação
                $pdo->beginTransaction();

                // Atualizar projeto com valor e status
                $query = "UPDATE projetos SET 
                          valor = ?, 
                          status = 'fechado', 
                          data_fechamento = NOW() 
                          WHERE id = ?";
                $stmt = $pdo->prepare($query);
                $stmt->execute([$valor, $projeto_id]);

                // Calcular comissão
                $comissao = 0;

                if ($projeto['servico_id'] && $projeto['porcentagem'] > 0) {

                    $comissao = ($valor * $projeto['porcentagem']) / 100;

                    // Atualizar comissão no projeto
                    $query = "UPDATE projetos SET comissao = ? WHERE id = ?";
                    $stmt = $pdo->prepare($query);
                    $stmt->execute([$comissao, $projeto_id]);

                    // Registrar comissão
                    if ($projeto['indicador_id']) {
                        try {
                            $query = "INSERT INTO comissoes (projeto_id, indicador_id, valor, status) 
                                      VALUES (?, ?, ?, 'pendente')";
                            $stmt = $pdo->prepare($query);
                            $stmt->execute([$projeto_id, $projeto['indicador_id'], $comissao]);
                        } catch (Exception $e) {
                            error_log("Erro ao inserir comissão: " . $e->getMessage());
                        }
                    }
                }

                // Commit da transação
                $pdo->commit();

                // ✅ EMAIL - PROJETO ACEITO
                if (!empty($projeto['indicador_id'])) {

                    $busca = $pdo->prepare("
                        SELECT 
                            p.nome,
                            p.servicos_name,
                            u.nome AS indicador_nome,
                            u.email AS indicador_email
                        FROM projetos p
                        JOIN usuarios u ON u.id = p.indicador_id
                        WHERE p.id = ?
                    ");

                    $busca->execute([$projeto_id]);
                    $dadosEmail = $busca->fetch(PDO::FETCH_ASSOC);

                    if ($dadosEmail) {
                        require __DIR__ . '/../email/MailService.php';

                        try {
                            MailService::projetoAceito(
                                [
                                    'nome'  => $dadosEmail['indicador_nome'],
                                    'email' => $dadosEmail['indicador_email']
                                ],
                                [
                                    'nome'    => $dadosEmail['nome'],
                                    'servico' => $dadosEmail['servicos_name']
                                ]
                            );
                        } catch (Exception $e) {
                            error_log("Erro email aceite: " . $e->getMessage());
                        }
                    }
                }

                // Mensagem
                $_SESSION['mensagem'] = 'Projeto fechado com sucesso! Comissão: R$ ' . number_format($comissao, 2, ',', '.');

                // Redirecionar
                if (!headers_sent()) {
                    header('Location: projetos.php');
                    exit;
                } else {
                    echo '<script>alert("Projeto fechado com sucesso!"); window.location.href = "../painel.php";</script>';
                    exit;
                }

            } catch (Exception $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $erro = 'Erro ao fechar projeto: ' . $e->getMessage();
            }
        }
    } else {
        $erro = 'Valor não informado.';
    }
}

?>
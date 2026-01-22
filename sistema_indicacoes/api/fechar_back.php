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
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verificar se valor foi enviado (não precisa mais do botão 'fechar')
    if (isset($_POST['valor'])) {
        $valor = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
        
        if (!$valor || $valor <= 0) {
            $erro = 'Por favor, insira um valor válido maior que zero.';
        } else {
            try {
                // Iniciar transação
                $pdo->beginTransaction();
                
                // DEBUG: Mostrar dados
                echo "<pre>DEBUG: Fechando projeto $projeto_id com valor $valor</pre>";
                
                // Atualizar projeto com valor e status
                $query = "UPDATE projetos SET 
                          valor = ?, 
                          status = 'fechado', 
                          data_fechamento = NOW() 
                          WHERE id = ?";
                $stmt = $pdo->prepare($query);
                $stmt->execute([$valor, $projeto_id]);
                
                $rows = $stmt->rowCount();
                echo "<pre>DEBUG: Projeto atualizado. Linhas afetadas: $rows</pre>";
                
                // Calcular comissão
                $comissao = 0;
                if ($projeto['servico_id'] && $projeto['porcentagem'] > 0) {
                    $comissao = ($valor * $projeto['porcentagem']) / 100;
                    
                    // Atualizar comissão no projeto
                    $query = "UPDATE projetos SET comissao = ? WHERE id = ?";
                    $stmt = $pdo->prepare($query);
                    $stmt->execute([$comissao, $projeto_id]);
                    
                    echo "<pre>DEBUG: Comissão calculada: R$ $comissao</pre>";
                    
                    // Se houver indicador
                    if ($projeto['indicador_id']) {
                        // Primeiro verifique se a tabela comissoes existe
                        try {
                            $query = "INSERT INTO comissoes (projeto_id, indicador_id, valor, status) 
                                      VALUES (?, ?, ?, 'pendente')";
                            $stmt = $pdo->prepare($query);
                            $stmt->execute([$projeto_id, $projeto['indicador_id'], $comissao]);
                            echo "<pre>DEBUG: Comissão registrada na tabela comissoes</pre>";
                        } catch (Exception $e) {
                            echo "<pre>DEBUG: Não foi possível inserir na tabela comissoes: " . $e->getMessage() . "</pre>";
                            // Continue mesmo se falhar
                        }
                    }
                }
                
                // Commit da transação
                $pdo->commit();
                echo '<pre>DEBUG: Transação completada com sucesso</pre>';
                
                // Redirecionar
                $_SESSION['mensagem'] = 'Projeto fechado com sucesso! Comissão: R$ ' . number_format($comissao, 2, ',', '.');
                
                // Verificar se é redirecionamento ou AJAX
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
                echo "<pre>DEBUG: Erro: " . $e->getMessage() . "</pre>";
            }
        }
    } else {
        $erro = 'Valor não informado.';
    }
}
?>
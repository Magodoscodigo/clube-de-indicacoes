<?php

require __DIR__ . '/config.php';

// Configurar cabeçalho JSON
header('Content-Type: application/json');

// Verificar se é admin


// Verificar se o ID foi passado
if (!isset($_GET['indicador_id']) || !is_numeric($_GET['indicador_id'])) {
    echo json_encode(['success' => false, 'message' => 'ID do indicador inválido']);
    exit;
}

$indicador_id = intval($_GET['indicador_id']);

try {
    // Verificar se a tabela tem coluna pago
    $stmt = $pdo->query("SHOW COLUMNS FROM projetos LIKE 'pago'");
    $tem_coluna_pago = $stmt->rowCount() > 0;
    
    if ($tem_coluna_pago) {
        // Atualizar projetos como pagos
        $query = "UPDATE projetos 
                  SET pago = 1, 
                      data_pagamento = NOW() 
                  WHERE indicador_id = ? 
                    AND status = 'fechado' 
                    AND (pago = 0 OR pago IS NULL)";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute([$indicador_id]);
        
        $projetos_atualizados = $stmt->rowCount();
        
        echo json_encode([
            'success' => true, 
            'message' => "Pagamento processado para $projetos_atualizados projeto(s)",
            'projetos_atualizados' => $projetos_atualizados
        ]);
    } else {
        // Se não tiver coluna pago, criar uma tabela de pagamentos
        try {
            // Verificar se a tabela pagamentos_indicator existe
            $stmt = $pdo->query("SHOW TABLES LIKE 'pagamentos_indicator'");
            if ($stmt->rowCount() == 0) {
                // Criar tabela de pagamentos
                $pdo->exec("CREATE TABLE IF NOT EXISTS pagamentos_indicator (
                    id INT PRIMARY KEY AUTO_INCREMENT,
                    indicador_id INT NOT NULL,
                    data_pagamento TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    projetos_ids TEXT,
                    valor_total DECIMAL(10,2),
                    FOREIGN KEY (indicador_id) REFERENCES usuarios(id)
                )");
            }
            
            // Buscar IDs dos projetos
            $query = "SELECT GROUP_CONCAT(id) as ids, SUM(comissao) as total 
                      FROM projetos 
                      WHERE indicador_id = ? AND status = 'fechado'";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$indicador_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Registrar pagamento
            $query = "INSERT INTO pagamentos_indicator (indicador_id, projetos_ids, valor_total) 
                      VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$indicador_id, $result['ids'], $result['total']]);
            
            echo json_encode([
                'success' => true, 
                'message' => 'Pagamento registrado com sucesso'
            ]);
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false, 
                'message' => 'Erro ao processar pagamento: ' . $e->getMessage()
            ]);
        }
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Erro: ' . $e->getMessage()
    ]);
}

exit;
?>
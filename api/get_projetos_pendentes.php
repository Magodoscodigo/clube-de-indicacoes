<?php

require __DIR__ . '/config.php';

// Verificar se é admin
?>
<?php
// get_projetos_pendentes.php - VERSÃO CORRIGIDA
error_reporting(E_ALL);
ini_set('display_errors', 0); // Desligar erros na produção

// Garantir que só JSON será enviado
header('Content-Type: application/json; charset=utf-8');

// Evitar cache
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Iniciar sessão

// Verificar se é admin


// Verificar se o ID foi passado
if (!isset($_GET['indicador_id']) || !is_numeric($_GET['indicador_id'])) {
    echo json_encode([
        'success' => false, 
        'message' => 'ID do indicador inválido ou não fornecido.',
        'error_code' => 'INVALID_ID'
    ]);
    exit;
}

// Carregar configuração do banco
$config_path = __DIR__ . '/config.php';
if (!file_exists($config_path)) {
    echo json_encode([
        'success' => false, 
        'message' => 'Arquivo de configuração do banco não encontrado.',
        'error_code' => 'CONFIG_NOT_FOUND'
    ]);
    exit;
}

require_once $config_path;

// Verificar se $pdo foi criado
if (!isset($pdo) || !($pdo instanceof PDO)) {
    echo json_encode([
        'success' => false, 
        'message' => 'Erro na conexão com o banco de dados.',
        'error_code' => 'DB_CONNECTION_ERROR'
    ]);
    exit;
}

$indicador_id = intval($_GET['indicador_id']);

try {
    // Primeiro, verificar se o indicador existe
    $query_check = "SELECT id, nome FROM usuarios WHERE id = ? AND tipo = 'indicador'";
    $stmt_check = $pdo->prepare($query_check);
    $stmt_check->execute([$indicador_id]);
    
    if ($stmt_check->rowCount() === 0) {
        echo json_encode([
            'success' => false, 
            'message' => 'Indicador não encontrado.',
            'error_code' => 'INDICATOR_NOT_FOUND'
        ]);
        exit;
    }
    
    $indicador = $stmt_check->fetch(PDO::FETCH_ASSOC);
    
    // Buscar projetos pendentes
    // Verificar se a coluna 'pago' existe na tabela projetos
    $stmt_columns = $pdo->query("SHOW COLUMNS FROM projetos LIKE 'pago'");
    $tem_coluna_pago = $stmt_columns->rowCount() > 0;
    
    if ($tem_coluna_pago) {
        $query = "SELECT 
                    p.id,
                    p.nome,
                    p.valor,
                    p.comissao,
                    s.porcentagem,
                    p.data_fechamento,
                    p.status,
                    s.porcentagem as servico_porcentagem,
                    s.nome as servico_nome
                  FROM projetos p
                  LEFT JOIN servicos s ON p.servico_id = s.id
                  WHERE p.indicador_id = ? 
                    AND p.status = 'fechado' 
                    AND (p.pago = 0 OR p.pago IS NULL)
                  ORDER BY p.data_fechamento DESC";
    } else {
        // Se não tiver coluna pago, buscar apenas projetos fechados
        $query = "SELECT 
                    p.id,
                    p.nome,
                    p.valor,
                    p.comissao,
                    p.porcentagem,
                    p.data_fechamento,
                    p.status,
                    s.porcentagem as servico_porcentagem,
                    s.nome as servico_nome
                  FROM projetos p
                  LEFT JOIN servicos s ON p.servico_id = s.id
                  WHERE p.indicador_id = ? 
                    AND p.status = 'fechado'
                  ORDER BY p.data_fechamento DESC";
    }
    
    $stmt = $pdo->prepare($query);
    $stmt->execute([$indicador_id]);
    $projetos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Processar resultados
    $projetos_processados = [];
    $total_comissao = 0;
    
    foreach ($projetos as $projeto) {
        $valor = floatval($projeto['valor'] ?? 0);
        $porcentagem = floatval($projeto['porcentagem'] ?? $projeto['servico_porcentagem'] ?? 0);
        $comissao = floatval($projeto['comissao'] ?? 0);
        
        // Calcular comissão se não existir
        if ($comissao === 0 && $valor > 0 && $porcentagem > 0) {
            $comissao = ($valor * $porcentagem) / 100;
        }
        
        $total_comissao += $comissao;
        
        $projetos_processados[] = [
            'id' => intval($projeto['id']),
            'nome' => $projeto['nome'] ?? 'Projeto sem nome',
            'valor' => $valor,
            'porcentagem' => $porcentagem,
            'comissao' => $comissao,
            'servico_nome' => $projeto['servico_nome'] ?? '',
            'data_fechamento' => $projeto['data_fechamento'] ?? null,
            'status' => $projeto['status'] ?? 'fechado'
        ];
    }
    
    echo json_encode([
        'success' => true,
        'indicador' => [
            'id' => $indicador['id'],
            'nome' => $indicador['nome']
        ],
        'projetos' => $projetos_processados,
        'total' => count($projetos_processados),
        'total_comissao' => $total_comissao,
        'message' => count($projetos_processados) . ' projeto(s) pendente(s) encontrado(s)'
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro no banco de dados: ' . $e->getMessage(),
        'error_code' => 'DB_ERROR',
        'error_details' => [
            'code' => $e->getCode(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro: ' . $e->getMessage(),
        'error_code' => 'GENERAL_ERROR'
    ]);
}

// Garantir que nada mais seja enviado
exit;
?>
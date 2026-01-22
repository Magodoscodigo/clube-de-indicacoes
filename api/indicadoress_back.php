<?php

require __DIR__ . '/config.php';

// Verificar se é admin


// Primeiro, vamos descobrir quais colunas existem na tabela projetos
$colunas_projetos = [];
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM projetos");
    $colunas_projetos = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (Exception $e) {
    die("Erro ao acessar tabela projetos: " . $e->getMessage());
}

// Determinar qual coluna referencia o cliente
$coluna_cliente = null;
$possiveis_colunas = ['usuario_id', 'user_id', 'cliente_id', 'id_usuario', 'id_cliente'];

foreach ($possiveis_colunas as $coluna) {
    if (in_array($coluna, $colunas_projetos)) {
        $coluna_cliente = $coluna;
        break;
    }
}

// Construir a query baseada nas colunas disponíveis
if ($coluna_cliente) {
    // Temos uma coluna que referencia o cliente
    $query = "SELECT 
                p.*,
                u.nome as cliente_nome,
                u.email as cliente_email,
                u.telefone as cliente_telefone,
                u.foto as cliente_foto,
                i.nome as indicador_nome,
                i.email as indicador_email,
                i.telefone as indicador_telefone,
                i.foto as indicador_foto,
                i.id as indicador_id,
                s.nome as servico_nome,
                s.porcentagem
              FROM projetos p
              LEFT JOIN usuarios u ON p.$coluna_cliente = u.id
              LEFT JOIN usuarios i ON p.indicador_id = i.id
              LEFT JOIN servicos s ON p.servico_id = s.id
              ORDER BY p.created_at DESC";
} else {
    // Não temos coluna de cliente, buscar apenas projetos
    $query = "SELECT 
                p.*,
                i.nome as indicador_nome,
                i.email as indicador_email,
                i.telefone as indicador_telefone,
                i.foto as indicador_foto,
                i.id as indicador_id,
                s.nome as servico_nome,
                s.porcentagem,
                p.servicos_name
              FROM projetos p
              LEFT JOIN usuarios i ON p.indicador_id = i.id
              LEFT JOIN servicos s ON p.servico_id = s.id
              ORDER BY p.created_at DESC";
}

try {
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $projetos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Se falhar, tente uma query mais simples
    $query = "SELECT * FROM projetos ORDER BY created_at DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $projetos = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// DEBUG: Ver os projetos encontrados (remova em produção)
// echo '<pre>';
// echo "Projetos encontrados: " . count($projetos) . "\n";
// print_r($projetos);
// echo '</pre>';
// exit;

// Para compatibilidade com o código anterior, mapeamos para a variável $usuarios
$usuarios = [];

if (!empty($projetos)) {
    foreach ($projetos as $projeto) {
        // Determinar nome do cliente
        $cliente_nome = '';
        if (isset($projeto['cliente_nome']) && !empty($projeto['cliente_nome'])) {
            $cliente_nome = $projeto['cliente_nome'];
        } elseif (isset($projeto['nome_cliente']) && !empty($projeto['nome_cliente'])) {
            $cliente_nome = $projeto['nome_cliente'];
        } elseif (isset($projeto['nome']) && !empty($projeto['nome'])) {
            $cliente_nome = $projeto['nome'];
        } else {
            $cliente_nome = 'Cliente #' . ($projeto['id'] ?? '');
        }
        
        // Determinar email do cliente
        $cliente_email = $projeto['cliente_email'] ?? $projeto['email_cliente'] ?? $projeto['email'] ?? '';
        
        // Determinar telefone do cliente
        $cliente_telefone = $projeto['cliente_telefone'] ?? $projeto['telefone_cliente'] ?? $projeto['telefone'] ?? '';
        
        // Determinar foto do cliente
        $cliente_foto = $projeto['cliente_foto'] ?? $projeto['foto_cliente'] ?? $projeto['foto'] ?? 'default.png';
        
        $usuario = [
            'id' => $projeto['id'] ?? 0,
            'nome' => $cliente_nome,
            'email' => $cliente_email,
            'telefone' => $cliente_telefone,
            'foto' => $cliente_foto,
            'status' => $projeto['status'] ?? 'pendente',
            'valor' => $projeto['valor'] ?? 0,
            'created_at' => $projeto['created_at'] ?? date('Y-m-d H:i:s'),
            'pago' => $projeto['pago'] ?? 0,
            'nome_indicador' => $projeto['indicador_nome'] ?? '',
            'email_indicador' => $projeto['indicador_email'] ?? '',
            'telefone_indicador' => $projeto['indicador_telefone'] ?? '',
            'foto_indicador' => $projeto['indicador_foto'] ?? 'default.png',
            'indicador_id' => $projeto['indicador_id'] ?? 0,
            'servico' => $projeto['servicos_name'] ?? ""
        ];
        
        $usuarios[] = $usuario;
    }
}

// Se não encontrou projetos, criar array vazio
if (empty($usuarios)) {
    $usuarios = [];
}

// DEBUG: Ver resultado final (remova em produção)
// echo '<pre>';
// echo "Usuários processados: " . count($usuarios) . "\n";
// print_r($usuarios);
// echo '</pre>';
// exit;
?>

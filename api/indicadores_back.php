<?php

require __DIR__ . '/config.php';

// Verificar se é admin


// Buscar todos os indicadores (tipo = 'indicador')
$query = "SELECT * FROM usuarios WHERE tipo = 'indicador' ORDER BY created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute();
$indicadores = $stmt->fetchAll();

// Calcular estatísticas
$totalIndicadores = count($indicadores);
$aprovados = 0;
$pendentes = 0;

foreach ($indicadores as $indicador) {
    if ($indicador['aprovado'] == 1) {
        $aprovados++;
    } else {
        $pendentes++;
    }
}

// Calcular taxa de aprovação
$taxaAprovacao = $totalIndicadores > 0 ? ($aprovados / $totalIndicadores) * 100 : 0;

// Aprovar indicador
if (isset($_GET['aprovar'])) {
    $id = intval($_GET['aprovar']);
    
    // Buscar dados do usuário
    $query = "SELECT nome, email, tipo FROM usuarios WHERE id = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($usuario && $usuario['tipo'] == 'indicador') {
        $query = "UPDATE usuarios SET aprovado = 1 WHERE id = ?";
        $stmt = $pdo->prepare($query);
        
        if ($stmt->execute([$id])) {

            // 👉 Email de aprovação
            require __DIR__ . '/../email/MailService.php';

            try {
                MailService::usuarioAprovado([
                    'nome'  => $usuario['nome'],
                    'email' => $usuario['email']
                ]);
            } catch (Exception $e) {
                error_log("Erro email aprovação: " . $e->getMessage());
            }

            // Atualizar estatísticas localmente
            $aprovados++;
            $pendentes--;
            $taxaAprovacao = $totalIndicadores > 0 ? ($aprovados / $totalIndicadores) * 100 : 0;
        }
    }
    
    // Redirecionar para evitar reenvio
    header('Location: indicadores.php');
    exit;
}


// Reprovar indicador
if (isset($_GET['reprovar'])) {
    $id = intval($_GET['reprovar']);
    
    // Verificar se o usuário é realmente um indicador
    $query = "SELECT tipo FROM usuarios WHERE id = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$id]);
    $usuario = $stmt->fetch();
    
    if ($usuario && $usuario['tipo'] == 'indicador') {
        $query = "UPDATE usuarios SET aprovado = 0 WHERE id = ?";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$id]);
        
        // Atualizar estatísticas localmente
        $aprovados--;
        $pendentes++;
        $taxaAprovacao = $totalIndicadores > 0 ? ($aprovados / $totalIndicadores) * 100 : 0;
    }
    
    header('Location: indicadores.php');
    exit;
}

// Aprovar todos os pendentes
if (isset($_GET['aprovar_todos'])) {
    $ids_string = $_GET['aprovar_todos'];
    $ids_array = explode(',', $ids_string);
    
    if (!empty($ids_array)) {
        // Criar placeholders para a query
        $placeholders = str_repeat('?,', count($ids_array) - 1) . '?';
        
        // Primeiro verificar quais são realmente indicadores
        $query = "SELECT id FROM usuarios WHERE tipo = 'indicador' AND id IN ($placeholders)";
        $stmt = $pdo->prepare($query);
        $stmt->execute($ids_array);
        $ids_validos = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (!empty($ids_validos)) {
            $placeholders_validos = str_repeat('?,', count($ids_validos) - 1) . '?';
            $query = "UPDATE usuarios SET aprovado = 1 WHERE id IN ($placeholders_validos)";
            $stmt = $pdo->prepare($query);
            $stmt->execute($ids_validos);
        }
    }
    
    header('Location: indicadores.php');
    exit;
}

// Reprovar todos os aprovados
if (isset($_GET['reprovar_todos'])) {
    $ids_string = $_GET['reprovar_todos'];
    $ids_array = explode(',', $ids_string);
    
    if (!empty($ids_array)) {
        $placeholders = str_repeat('?,', count($ids_array) - 1) . '?';
        
        // Primeiro verificar quais são realmente indicadores
        $query = "SELECT id FROM usuarios WHERE tipo = 'indicador' AND id IN ($placeholders)";
        $stmt = $pdo->prepare($query);
        $stmt->execute($ids_array);
        $ids_validos = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (!empty($ids_validos)) {
            $placeholders_validos = str_repeat('?,', count($ids_validos) - 1) . '?';
            $query = "UPDATE usuarios SET aprovado = 0 WHERE id IN ($placeholders_validos)";
            $stmt = $pdo->prepare($query);
            $stmt->execute($ids_validos);
        }
    }
    
    header('Location: indicadores.php');
    exit;
}
?>
<?php
require __DIR__ . '/config.php';

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_SESSION['id'];

// ===== SALVAR PERFIL =====
if (isset($_POST['salvar'])) {
    $nome    = $_POST['nome'];
    $email   = $_POST['email'];
    $telefone = $_POST['telefone'];
    $pix     = $_POST['pix'];
    $banco   = $_POST['banco'];
    $agencia = $_POST['agencia'];
    $conta   = $_POST['conta'];

    // FOTO
    if (!empty($_FILES['foto']['name'])) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg','jpeg','png','webp'];

        if (in_array($ext, $permitidas)) {
            $nomeFoto = 'user_'.$id.'_'.time().'.'.$ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], '../uploads/'.$nomeFoto);

            $sql = "UPDATE usuarios 
                    SET nome=?, email=?, telefone=?, pix=?, banco=?, agencia=?, conta=?, foto=? 
                    WHERE id=?";
            $pdo->prepare($sql)->execute([
                $nome, $email, $telefone, $pix, $banco, $agencia, $conta, $nomeFoto, $id
            ]);
        }
    } else {
        $sql = "UPDATE usuarios 
                SET nome=?, email=?, telefone=?, pix=?, banco=?, agencia=?, conta=? 
                WHERE id=?";
        $pdo->prepare($sql)->execute([
            $nome, $email, $telefone, $pix, $banco, $agencia, $conta, $id
        ]);
    }

    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// ===== USUÁRIO =====
$u = $pdo->prepare("SELECT nome, email, telefone, pix, banco, agencia, conta, foto FROM usuarios WHERE id=?");
$u->execute([$id]);
$user = $u->fetch(PDO::FETCH_ASSOC);

// ===== PROJETOS =====
$stmt = $pdo->prepare("
SELECT 
    p.id, 
    p.nome, 
    p.status, 
    p.valor, 
    p.pago, 
    p.created_at,
    s.nome AS servico,
    (p.valor * s.porcentagem / 100) AS comissao
FROM projetos p
JOIN servicos s ON s.id = p.servico_id
WHERE p.indicador_id = ?
ORDER BY p.created_at DESC
");
$stmt->execute([$id]);
$projetos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ===== CALCULAR ESTATÍSTICAS =====
$totalProjetos = 0;
$emAndamento = 0;    // status = 'negociacao' (independente de pago)
$convertidas = 0;    // status = 'fechado' E pago = 1
$comissaoTotal = 0;  // soma de todas as comissões (pagas e não pagas)
$comissaoAPagar = 0; // comissões de projetos não pagos (pago = 0)
$comissaoRecebida = 0; // comissões de projetos pagos (pago = 1)

foreach ($projetos as $p) {
    $totalProjetos++;
    
    // Em Andamento: projetos em negociação
    if ($p['status'] == 'negociacao') {
        $emAndamento++;
    }
    
    // Convertidas: projetos fechados e pagos
    if ($p['status'] == 'fechado' && $p['pago'] == 1) {
        $convertidas++;
    }
    
    // Calcular comissões
    if (isset($p['comissao']) && is_numeric($p['comissao'])) {
        $comissaoTotal += $p['comissao'];
        
        if ($p['pago'] == 0) {
            $comissaoAPagar += $p['comissao'];
        } else if ($p['pago'] == 1) {
            $comissaoRecebida += $p['comissao'];
        }
    }
}

// ===== DASHBOARD RÁPIDO =====
// Últimos 5 projetos
$ultimosProjetos = array_slice($projetos, 0, 5);

// Projetos pendentes (não pagos)
$projetosPendentes = array_filter($projetos, function($p) {
    return $p['pago'] == 0;
});

// Projetos mais recentes
$projetosRecentes = array_slice($projetos, 0, 3);
?>
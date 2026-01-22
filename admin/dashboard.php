<?php
// dashboard_profissional.php
// Dashboard moderno e profissional

require '../api/dash_back.php'; 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Dashboard • Sistema</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Fonte -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root{
            --bg:#0f172a;            /* fundo */
            --panel:#111827;         /* cards */
            --panel-light:#1f2933;   /* hover */
            --primary:#3b82f6;       /* azul */
            --success:#22c55e;
            --warning:#facc15;
            --danger:#ef4444;
            --text:#e5e7eb;
            --muted:#9ca3af;
            --radius:14px;
        }

        *{ box-sizing:border-box; margin:0; padding:0; }

        body{
            font-family:'Inter',sans-serif;
            background:linear-gradient(180deg,#020617,#020617 40%,#020617);
            color:var(--text);
        }

        /* Layout */
        .layout{
            display:grid;
            grid-template-columns:260px 1fr;
            min-height:100vh;
        }

        /* Sidebar */
        aside{
            background:#020617;
            border-right:1px solid #1e293b;
            padding:24px;
        }

        .brand{
            font-size:20px;
            font-weight:700;
            letter-spacing:.5px;
            margin-bottom:32px;
        }

        .menu a{
            display:flex;
            align-items:center;
            gap:12px;
            padding:12px 14px;
            margin-bottom:6px;
            border-radius:10px;
            color:var(--muted);
            text-decoration:none;
            transition:.2s;
        }

        .menu a:hover,
        .menu a.active{
            background:rgba(59,130,246,.15);
            color:var(--text);
        }

        /* Conteúdo */
        main{
            padding:28px;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:28px;
        }

        .topbar h1{
            font-size:22px;
            font-weight:600;
        }

        .user{
            font-size:14px;
            color:var(--muted);
        }

        /* Cards */
        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            margin-bottom:28px;
        }

        .card{
            background:linear-gradient(180deg,var(--panel),#020617);
            border:1px solid #1e293b;
            border-radius:var(--radius);
            padding:20px;
            transition:.2s;
        }

        .card:hover{
            transform:translateY(-2px);
            border-color:#334155;
        }

        .card span{
            font-size:13px;
            color:var(--muted);
        }

        .card h2{
            margin-top:10px;
            font-size:28px;
            font-weight:700;
        }

        /* Grid inferior */
        .grid{
            display:grid;
            grid-template-columns:2fr 1fr;
            gap:20px;
        }

        .panel{
            background:var(--panel);
            border:1px solid #1e293b;
            border-radius:var(--radius);
            padding:20px;
        }

        .panel h3{
            font-size:16px;
            margin-bottom:16px;
            font-weight:600;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th, table td{
            text-align:left;
            padding:12px 8px;
            font-size:14px;
            border-bottom:1px solid #1e293b;
        }

        table th{
            color:var(--muted);
            font-weight:500;
        }

        .status{
            padding:4px 10px;
            border-radius:20px;
            font-size:12px;
            font-weight:500;
        }

        .ok{ background:rgba(34,197,94,.15); color:var(--success); }
        .negociacao{ background:rgba(250,204,21,.15); color:var(--warning); }
        .recusado{ background:rgba(239,68,68,.15); color:var(--danger); }

        @media(max-width:900px){
            .layout{ grid-template-columns:1fr; }
            aside{ display:none; }
            .grid{ grid-template-columns:1fr; }
        }
    </style>
</head>
<body>

<div class="layout">
    <!-- SIDEBAR -->
    <aside>
        <div class="brand">CLUBE INDICAÇOES</div>
        <nav class="menu">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="pages/projetos.php">indicaçoes</a>
            <a href="pages/financeiro.php">Financeiro</a>
            <a href="pages/indicadores.php">Indicadores</a>
            <a href="pages/cadastrar_servico.php">cadastrar Serviços</a>
        </nav>
    </aside>

    <!-- CONTEÚDO -->
    <main>
        <div class="topbar">
            <h1>Visão Geral</h1>
            <div class="user">Bem-vindo, <span class="user-name"><?= htmlspecialchars($user['nome'] ?? 'Usuário') ?></span></div>
        </div>

        <section class="cards">
            <div class="card">
                <span>Projetos em aberto</span>
                <h2><?= $resumo['quantidade_projetos'] ?? 0 ?></h2>
            </div>
            <div class="card">
                <span>Media de aprovação por indicação</span>
                <h2><?= isset($resumo['margem_media']) ? number_format($resumo['margem_media'], 1, ',', '.') : '0,0' ?>%</h2>
            </div>
            <div class="card">
                <span>LUCRO LIQUIDO.</span>
                <h2>R$ <?= number_format($resumo['lucro_total'] ?? 0, 2, ',', '.') ?></h2>
            </div>
            <div class="card">
                <span>Projetos Concluídos</span>
                <h2><?= $resumo['quantidade_projetos'] ?? 0 ?></h2>
            </div>
        </section>

        <section class="grid">
  <div class="panel">
            <h3>Últimos Projetos</h3>
            <table>
                <thead>
                    <tr>
                        <th>Projeto</th>
                        <th>Serviço</th>
                        <th>Indicador</th>
                        <th>Valor</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($ultimos_projetos)): ?>
                        <?php foreach($ultimos_projetos as $projeto): ?>
                            <tr>
                                <td><?= htmlspecialchars($projeto['nome']) ?></td>
                                <td><?= htmlspecialchars($projeto['servico']) ?></td>
                                <td><?= htmlspecialchars($projeto['indicador'] ?? 'Sem indicador') ?></td>
                                <td>R$ <?= number_format($projeto['valor'], 2, ',', '.') ?></td>
                                <td>
                                    <?php 
                                  //  $status = strtolower($projeto['status'] ?? 'pendente');
                                  //  $status_class = 'pendente'; // padrão
                                    
                                  //  if($projeto['pago'] == 1 || strpos($status, 'conclu') !== false) {
                                  //      $status_class = 'ok';
                                  //  } elseif(strpos($status, 'cancel') !== false) {
                                  //      $status_class = 'cancelado';
                                  //  } elseif(strpos($status, 'negoci') !== false) {
                                  //      $status_class = 'negociacao';
                                  //  } elseif(strpos($status, 'andamento') !== false) {
                                  //      $status_class = 'pendente';
                                  //  }
                                 if ($projeto['status'] === 'necociacao'){
                                                              
                                            $pp = 'negociação';
                                            $status_class = 'pendente';

                                       
                                  }elseif ($projeto['status'] === 'recusado') {
                                    $pp = 'recusado';
                                    $status_class = 'recusado';
                                  }elseif ($projeto['status'] === 'fechado') {
                                    if ($projeto['pago'] === 'pago' ) {
                                        # code...
                                        $pp = 'pago';
                                        $status_class = 'ok';
                                        
                                        }else{
                                            $pp = 'pagamento pendente';
                                            $status_class = 'ok';

                                        }

                                  }
                                    
                                    ?>
                                    <span class="status <?= $status_class ?>">
                                        <?= $pp ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: #666;">Nenhum projeto encontrado</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

            <div class="panel">
                <h3>Resumo Financeiro</h3>
                <p style="color:var(--muted); font-size:14px; line-height:1.6">
                    Receita do mês atual acima da média.<br><br>
                    <strong style="color:var(--text)">R$ <?= number_format($resumo['lucro_total'] ?? 0, 2, ',', '.') ?></strong> faturados até agora.
                   <br> pago em comissão <strong style="color:var(--text)">  R$ <?= number_format($resumo['total_comissoes'] ?? 0, 2, ',', '.') ?></strong>
                </p>
            </div>
        </section>
    </main>
</div>

</body>
</html>

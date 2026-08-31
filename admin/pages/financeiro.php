<?php 
// Adicionar no início para evitar erro de memória
ini_set('memory_limit', '512M');
require '../../api/financeiro_back.php'; 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financeiro - Sistema de Indicações</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    :root {
        --primary: #4f46e5;
        --primary-dark: #4338ca;
        --success: #10b981;
        --success-dark: #059669;
        --danger: #ef4444;
        --danger-dark: #dc2626;
        --warning: #f59e0b;
        --info: #3b82f6;
        --light: #f8fafc;
        --dark: #0f172a;
        --gray-50: #f8fafc;
        --gray-100: #f1f5f9;
        --gray-200: #e2e8f0;
        --gray-300: #cbd5e1;
        --gray-400: #94a3b8;
        --gray-500: #64748b;
        --gray-600: #475569;
        --gray-700: #334155;
        --gray-800: #1e293b;
        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 16px;
        --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --transition: all 0.2s ease-in-out;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    body {
        background-color: var(--light);
        color: var(--gray-700);
        min-height: 100vh;
        line-height: 1.6;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    .container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 22px 14px;
    }

    /* Header Principal */
    .main-header {
        background: var(--light);
        color: black;
        padding: 15px 30px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .header-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1400px;
        margin: 0 auto;
    }

    .logo-section {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .logo-icon {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .logo-text h1 {
        font-size: 24px;
        font-weight: 700;
        letter-spacing: 0.5px;
        margin-bottom: 2px;
    }

    .logo-text .subtitle {
        font-size: 14px;
        opacity: 0.9;
        font-weight: 400;
    }

    .user-controls {
              display: flex;
        align-items: center;
        gap: 20px;
    }

    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 25px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        font-size: 14px;
        text-decoration: none;
    }

    .btn-back {
        background-color: var(--gray-200);
        color: var(--gray-700);
    }

    .btn-back:hover {
        background-color: var(--gray-300);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .btn-export {
        background: linear-gradient(135deg, var(--info) 0%, #2563eb 100%);
        color: white;
    }

    .btn-export:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }

    /* Dashboard Header */
    .dashboard-header {
        margin-bottom: 48px;
        animation: fadeIn 0.5s ease-out;
    }

    .dashboard-header h1 {
        font-size: 36px;
        color: var(--dark);
        margin-bottom: 12px;
        font-weight: 800;
        background: linear-gradient(135deg, var(--dark) 0%, var(--gray-700) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .dashboard-header h1 i {
        color: var(--success);
        background: var(--gray-100);
        padding: 12px;
        border-radius: 12px;
    }

    .dashboard-header p {
        color: var(--gray-500);
        font-size: 17px;
        max-width: 600px;
    }

    hr.divider {
        border: none;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--gray-300), transparent);
        margin: 40px 0;
        opacity: 0.5;
    }

    /* Controle de Visibilidade */
    .visibility-control {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 32px;
        padding: 16px 24px;
        background: var(--gray-50);
        border-radius: var(--radius-md);
        border: 2px solid var(--gray-200);
        animation: fadeIn 0.4s ease-out 0.1s both;
    }

    .visibility-control h3 {
        font-size: 16px;
        color: var(--gray-600);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
    }

    .eye-btn {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 18px;
        transition: var(--transition);
        box-shadow: 0 2px 4px rgba(79, 70, 229, 0.2);
    }

    .eye-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    /* Resumo Financeiro */
    .summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        margin-bottom: 48px;
        animation: fadeIn 0.6s ease-out 0.2s both;
    }

    .summary .card {
        background: white;
        border-radius: var(--radius-md);
        padding: 32px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--gray-200);
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }

    .summary .card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }

    .summary .card:nth-child(1)::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--info) 0%, var(--primary) 100%);
    }

    .summary .card:nth-child(2)::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--danger) 0%, #dc2626 100%);
    }

    .summary .card:nth-child(3)::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--success) 0%, var(--success-dark) 100%);
    }

    .summary .card h4 {
        font-size: 14px;
        color: var(--gray-500);
        margin-bottom: 16px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .summary .card h4 i {
        font-size: 16px;
        opacity: 0.8;
    }

    .summary .card strong {
        font-size: 40px;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.5px;
        display: block;
        transition: var(--transition);
    }

    .summary .card strong.hidden {
        filter: blur(8px);
        user-select: none;
    }

    /* Estatísticas Adicionais */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        margin-bottom: 48px;
        animation: fadeIn 0.7s ease-out 0.3s both;
    }

    .stat-card {
        background: white;
        border-radius: var(--radius-md);
        padding: 28px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--gray-200);
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }

    .stat-card h3 {
        font-size: 13px;
        color: var(--gray-500);
        margin-bottom: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .stat-number {
        font-size: 36px;
        font-weight: 800;
        color: var(--dark);
        line-height: 1;
        letter-spacing: -0.5px;
        transition: var(--transition);
    }

    .stat-number.hidden {
        filter: blur(8px);
        user-select: none;
    }

    /* Tabela de Projetos */
    .projects-section {
        background: white;
        border-radius: var(--radius-lg);
        padding: 32px;
        margin-bottom: 48px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--gray-200);
        animation: fadeIn 0.8s ease-out 0.4s both;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 32px;
    }

    .section-header h2 {
        font-size: 26px;
        color: var(--dark);
        font-weight: 700;
        padding-bottom: 16px;
        border-bottom: 2px solid var(--gray-100);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-header h2 i {
        color: var(--primary);
        background: var(--gray-100);
        padding: 10px;
        border-radius: 10px;
    }

    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    thead {
        background: var(--gray-100);
        border-radius: var(--radius-sm) var(--radius-sm) 0 0;
    }

    th {
        text-align: left;
        padding: 20px 24px;
        font-weight: 700;
        color: var(--gray-600);
        border-bottom: 2px solid var(--gray-200);
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 1px;
        position: relative;
    }

    th:not(:last-child)::after {
        content: '';
        position: absolute;
        right: 0;
        top: 20px;
        bottom: 20px;
        width: 1px;
        background: var(--gray-300);
    }

    td {
        padding: 22px 24px;
        border-bottom: 1px solid var(--gray-100);
        color: var(--gray-700);
        font-size: 15px;
        font-weight: 500;
        transition: var(--transition);
    }

    tbody tr {
        transition: var(--transition);
    }

    tbody tr:hover {
        background: var(--gray-50);
        transform: scale(1.01);
    }

    tbody tr:last-child td {
        border-bottom: none;
    }

    /* Estilos específicos da tabela */
    .money {
        font-family: 'JetBrains Mono', 'Cascadia Code', 'Courier New', monospace;
        font-weight: 600;
        transition: var(--transition);
    }

    .money.hidden {
        filter: blur(8px);
        user-select: none;
    }

    .money.positive {
        color: var(--success);
    }

    .money.negative {
        color: var(--danger);
    }

    .status-badge {
        display: inline-block;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-badge.paid {
        background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
        color: white;
        box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
    }

    .status-badge.unpaid {
        background: linear-gradient(135deg, var(--danger) 0%, var(--danger-dark) 100%);
        color: white;
        box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2);
    }

    .delete-btn {
        color: var(--danger);
        text-decoration: none;
        font-size: 16px;
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: var(--transition);
    }

    .delete-btn:hover {
        background: rgba(239, 68, 68, 0.1);
        transform: scale(1.1);
    }

    .service-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .service-name {
        font-weight: 600;
        color: var(--dark);
    }

    .service-percentage {
        font-size: 13px;
        color: var(--gray-500);
    }

    /* Filtros */
    .filters {
        display: flex;
        gap: 16px;
        margin-bottom: 32px;
        flex-wrap: wrap;
        animation: fadeIn 0.5s ease-out 0.5s both;
    }

    .filter-group {
        flex: 1;
        min-width: 200px;
    }

    .filter-group label {
        display: block;
        font-size: 13px;
        color: var(--gray-600);
        margin-bottom: 8px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-group select {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid var(--gray-300);
        border-radius: var(--radius-sm);
        background: white;
        color: var(--gray-700);
        font-size: 14px;
        font-weight: 500;
        transition: var(--transition);
        cursor: pointer;
    }

    .filter-group select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    /* Animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .container {
            padding: 24px 20px;
        }
        
        .summary {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .container {
            padding: 20px 16px;
        }
        
        .dashboard-header h1 {
            font-size: 28px;
        }
        
        .summary {
            grid-template-columns: 1fr;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        table {
            display: block;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }
        
        .filters {
            flex-direction: column;
        }
        
        .filter-group {
            min-width: 100%;
        }
        
        .main-header {
            padding: 15px 20px;
        }
        
        .logo-text h1 {
            font-size: 20px;
        }
        
        .header-container {
            flex-direction: column;
            gap: 15px;
        }
        
        .user-controls {
            width: 100%;
            justify-content: space-between;
        }
    }

    @media (max-width: 480px) {
        .dashboard-header h1 {
            font-size: 24px;
        }
        
        .summary .card {
            padding: 24px 20px;
        }
        
        .summary .card strong {
            font-size: 32px;
        }
        
        .stat-number {
            font-size: 28px;
        }
        
        th, td {
            padding: 16px 12px;
            font-size: 14px;
        }
    }

    /* Scrollbar Styling */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    ::-webkit-scrollbar-track {
        background: var(--gray-100);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb {
        background: var(--gray-400);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--gray-500);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 80px 40px;
        color: var(--gray-500);
    }

    .empty-state i {
        font-size: 64px;
        margin-bottom: 24px;
        color: var(--gray-300);
        opacity: 0.7;
    }

    .empty-state p {
        font-size: 20px;
        margin-bottom: 12px;
        color: var(--gray-600);
        font-weight: 600;
    }

    .empty-state .subtext {
        font-size: 15px;
        color: var(--gray-500);
        margin-top: 8px;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.6;
    }
    </style>
</head>
<body>

<!-- Header Principal -->
<header class="main-header">
    <div class="header-container">
        <!-- Logo e Título -->
        <div class="logo-section">
            <div class="logo-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="logo-text">
                <h1>Club de Indicações</h1>
                <div class="subtitle>Controle Financeiro"></div>
            </div>
        </div>

        <!-- Controles -->
        
        <div class="user-controls">
        <a href="../dashboard.php" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> Voltar ao Painel
            </a>
            <button class="btn btn-export" onclick="exportToExcel()">
                <i class="fas fa-file-export"></i> Exportar Excel
            </button>
        </div>
    </div>
</header>

<div class="container">

    <!-- Cabeçalho da Dashboard -->
    <div class="dashboard-header">
        <h1><i class="fas fa-chart-pie"></i> Dashboard Financeiro</h1>
        <p>Visão completa do desempenho financeiro do sistema de indicações</p>
    </div>

    <hr class="divider">

    <!-- Controle de Visibilidade -->
    <div class="visibility-control">
        <h3><i class="fas fa-eye"></i> Controle de Visibilidade</h3>
        <button class="eye-btn" id="visibilityToggle" onclick="toggleValores()">
            👁️
        </button>
        <span style="font-size: 14px; color: var(--gray-500); margin-left: auto;">
            Clique para ocultar/mostrar valores monetários
        </span>
    </div>

    <!-- Resumo Financeiro -->
    <div class="summary">
        <div class="card">
            <h4><i class="fas fa-money-bill-wave"></i> Total Faturado</h4>
            <strong class="money" id="totalFaturado">
                R$ <?= number_format($resumo['total_projetos'] ?? 0, 2, ',', '.') ?>
            </strong>
        </div>

        <div class="card">
            <h4><i class="fas fa-hand-holding-usd"></i> Total em Comissões</h4>
            <strong class="money negative" id="totalComissoes">
                R$ <?= number_format($resumo['total_comissoes'] ?? 0, 2, ',', '.') ?>
            </strong>
        </div>

        <div class="card">
            <h4><i class="fas fa-piggy-bank"></i> Lucro Líquido</h4>
            <strong class="money positive" id="lucroLiquido">
                R$ <?= number_format($resumo['lucro_total'] ?? 0, 2, ',', '.') ?>
            </strong>
        </div>
    </div>

    <!-- Estatísticas Adicionais -->
    <div class="stats-grid">
    <div class="stat-card">
        <h3><i class="fas fa-calculator"></i> Ticket Médio</h3>
        <div class="stat-number" id="ticketMedio">
            R$ <?= isset($resumo['ticket_medio']) ? number_format($resumo['ticket_medio'], 2, ',', '.') : '0,00' ?>
        </div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-project-diagram"></i> Total Projetos</h3>
        <div class="stat-number" id="totalProjetos">
            <?= $resumo['quantidade_projetos'] ?? 0 ?>
        </div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-check-circle"></i> Projetos Fechados</h3>
        <div class="stat-number" id="projetosFechados">
            <?= $resumo['projetos_fechados'] ?? 0 ?>
        </div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-percentage"></i> Margem Média</h3>
        <div class="stat-number" id="margemMedia">
            <?= isset($resumo['margem_media']) ? number_format($resumo['margem_media'], 1, ',', '.') : '0,0' ?>%
        </div>
    </div>
</div>

    <!-- Filtros -->
    <div class="filters">
        <div class="filter-group">
            <label for="filterStatus"><i class="fas fa-filter"></i> Status</label>
            <select id="filterStatus" onchange="filterTable()">
                <option value="">Todos os Status</option>
                <option value="pago">Pago</option>
                <option value="nao_pago">Não Pago</option>
            </select>
        </div>
        <div class="filter-group">
            <label for="filterService"><i class="fas fa-briefcase"></i> Serviço</label>
            <select id="filterService" onchange="filterTable()">
                <option value="">Todos os Serviços</option>
                <!-- Opções serão preenchidas dinamicamente -->
            </select>
        </div>
        <div class="filter-group">
            <label for="sortBy"><i class="fas fa-sort"></i> Ordenar por</label>
            <select id="sortBy" onchange="sortTable()">
                <option value="valor_desc">Maior Valor</option>
                <option value="valor_asc">Menor Valor</option>
                <option value="data_desc">Mais Recente</option>
                <option value="data_asc">Mais Antigo</option>
                <option value="lucro_desc">Maior Lucro</option>
            </select>
        </div>
    </div>

    <!-- Tabela de Projetos -->
    <div class="projects-section">
        <div class="section-header">
            <h2><i class="fas fa-table"></i> Todos os Projetos</h2>
            <div style="font-size: 14px; color: var(--gray-500);">
                Total: <strong><?= count($projetos ?? []) ?></strong> projetos
            </div>
        </div>

        <table id="projectsTable">
            <thead>
                <tr>
                    <th>Projeto</th>
                    <th>Serviço</th>
                    <th>Indicador</th>
                    <th>Valor</th>
                    <th>Comissão</th>
                    <th>Lucro</th>
                    <th>Status</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($projetos)): ?>
                    <?php foreach ($projetos as $p): ?>
                    <tr data-status="<?= $p['pago'] ? 'pago' : 'nao_pago' ?>" 
                        data-service="<?= htmlspecialchars($p['servico'] ?? '') ?>"
                        data-valor="<?= $p['valor'] ?? 0 ?>"
                        data-lucro="<?= $p['lucro'] ?? 0 ?>"
                        data-data="<?= strtotime($p['created_at'] ?? 'now') ?>">
                        <td>
                            <strong><?= htmlspecialchars($p['nome'] ?? '') ?></strong>
                        </td>
                        <td>
                            <div class="service-info">
                                <span class="service-name"><?= htmlspecialchars($p['servico'] ?? '—') ?></span>
                                <span class="service-percentage"><?= $p['porcentagem'] ?? 0 ?>%</span>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($p['indicador'] ?? '—') ?></td>
                        <td>
                            <div class="money">R$ <?= number_format($p['valor'] ?? 0, 2, ',', '.') ?></div>
                        </td>
                        <td>
                            <div class="service-info">
                                <span class="service-percentage"><?= $p['porcentagem'] ?? 0 ?>%</span>
                                <small class="money negative">R$ <?= number_format($p['comissao'] ?? 0, 2, ',', '.') ?></small>
                            </div>
                        </td>
                        <td>
                            <strong class="money positive">R$ <?= number_format($p['lucro'] ?? 0, 2, ',', '.') ?></strong>
                        </td>
                        <td>
                            <?php if ($p['pago'] ?? false): ?>
                                <span class="status-badge paid">Pago</span>
                            <?php else: ?>
                                <span class="status-badge unpaid">Não pago</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="?excluir=<?= $p['id'] ?? '' ?>" 
                               class="delete-btn"
                               onclick="return confirm('Tem certeza que deseja excluir este projeto? Esta ação não pode ser desfeita.')"
                               title="Excluir projeto">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">
                            <div class="empty-state">
                                <i class="fas fa-chart-bar"></i>
                                <p>Nenhum projeto encontrado</p>
                                <p class="subtext">Quando projetos forem cadastrados, eles aparecerão aqui.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<script>
let oculto = false;

function toggleValores() {
    oculto = !oculto;
    
    // Alterna todos os elementos com classe 'money' e 'stat-number'
    document.querySelectorAll('.money, .stat-number').forEach(el => {
        el.classList.toggle('hidden', oculto);
    });
    
    // Atualiza o ícone do botão
    const eyeBtn = document.getElementById('visibilityToggle');
    eyeBtn.innerHTML = oculto ? '🙈' : '👁️';
    
    // Salva preferência no localStorage
    localStorage.setItem('financeHideValues', oculto);
}

// Filtragem da tabela
function filterTable() {
    const statusFilter = document.getElementById('filterStatus').value;
    const serviceFilter = document.getElementById('filterService').value.toLowerCase();
    const rows = document.querySelectorAll('#projectsTable tbody tr');
    
    rows.forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        const rowService = row.getAttribute('data-service').toLowerCase();
        let show = true;
        
        if (statusFilter && rowStatus !== statusFilter) {
            show = false;
        }
        
        if (serviceFilter && !rowService.includes(serviceFilter)) {
            show = false;
        }
        
        row.style.display = show ? '' : 'none';
    });
}

// Ordenação da tabela
function sortTable() {
    const sortBy = document.getElementById('sortBy').value;
    const tbody = document.querySelector('#projectsTable tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    rows.sort((a, b) => {
        switch(sortBy) {
            case 'valor_desc':
                return parseFloat(b.getAttribute('data-valor')) - parseFloat(a.getAttribute('data-valor'));
            case 'valor_asc':
                return parseFloat(a.getAttribute('data-valor')) - parseFloat(b.getAttribute('data-valor'));
            case 'lucro_desc':
                return parseFloat(b.getAttribute('data-lucro')) - parseFloat(a.getAttribute('data-lucro'));
            case 'data_desc':
                return parseInt(b.getAttribute('data-data')) - parseInt(a.getAttribute('data-data'));
            case 'data_asc':
                return parseInt(a.getAttribute('data-data')) - parseInt(b.getAttribute('data-data'));
            default:
                return 0;
        }
    });
    
    // Remove todas as linhas
    while (tbody.firstChild) {
        tbody.removeChild(tbody.firstChild);
    }
    
    // Adiciona as linhas ordenadas
    rows.forEach(row => tbody.appendChild(row));
}

// Exportar para Excel
function exportToExcel() {
    // Implementação básica - pode ser aprimorada com bibliotecas como SheetJS
    let csv = [];
    
    // Cabeçalhos
    const headers = ['Projeto', 'Serviço', 'Indicador', 'Valor', 'Comissão', 'Lucro', 'Status'];
    csv.push(headers.join(';'));
    
    // Dados
    document.querySelectorAll('#projectsTable tbody tr').forEach(row => {
        if (row.style.display !== 'none') {
            const cells = row.querySelectorAll('td');
            const rowData = [];
            
            // Coleta dados das células (ignora a última coluna de ações)
            for (let i = 0; i < cells.length - 1; i++) {
                let text = cells[i].textContent.trim();
                // Remove espaços extras e quebras de linha
                text = text.replace(/\s+/g, ' ').replace(/\n/g, ' ');
                rowData.push(`"${text}"`);
            }
            
            csv.push(rowData.join(';'));
        }
    });
    
    // Cria o arquivo
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', `financeiro_${new Date().toISOString().split('T')[0]}.csv`);
    link.style.visibility = 'hidden';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    // Feedback ao usuário
    const btn = document.querySelector('.btn-export');
    const originalHTML = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-check"></i> Exportado!';
    btn.style.background = 'linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%)';
    
    setTimeout(() => {
        btn.innerHTML = originalHTML;
        btn.style.background = '';
    }, 2000);
}

// Preenche opções de serviços únicos
function populateServiceFilter() {
    const services = new Set();
    const rows = document.querySelectorAll('#projectsTable tbody tr');
    
    rows.forEach(row => {
        const service = row.getAttribute('data-service');
        if (service) {
            services.add(service);
        }
    });
    
    const select = document.getElementById('filterService');
    // Mantém a opção "Todos os Serviços"
    while (select.options.length > 1) {
        select.remove(1);
    }
    
    // Adiciona serviços únicos
    Array.from(services).sort().forEach(service => {
        if (service) {
            const option = document.createElement('option');
            option.value = service;
            option.textContent = service;
            select.appendChild(option);
        }
    });
}

// Confirmação de exclusão aprimorada
document.addEventListener('click', function(e) {
    if (e.target.closest('.delete-btn')) {
        const projectName = e.target.closest('tr').querySelector('td strong').textContent;
        const result = confirm(`ATENÇÃO: Você está prestes a excluir o projeto "${projectName}".\n\nEsta ação é PERMANENTE e não pode ser desfeita.\n\nTem certeza que deseja continuar?`);
        
        if (!result) {
            e.preventDefault();
            // Feedback visual
            const btn = e.target.closest('.delete-btn');
            btn.style.color = 'var(--gray-400)';
            setTimeout(() => {
                btn.style.color = '';
            }, 300);
        }
    }
});

// Inicialização
document.addEventListener('DOMContentLoaded', function() {
    // Restaura preferência de visibilidade
    const savedPreference = localStorage.getItem('financeHideValues');
    if (savedPreference === 'true') {
        toggleValores();
    }
    
    // Preenche filtro de serviços
    populateServiceFilter();
    
    // Adiciona tooltips
    const moneyElements = document.querySelectorAll('.money');
    moneyElements.forEach(el => {
        el.title = 'Clique no botão 👁️ para ocultar/mostrar valores';
    });
    
    // Animações de entrada
    const cards = document.querySelectorAll('.summary .card, .stat-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${0.1 * (index + 1)}s`;
    });
});
</script>

</body>
</html>
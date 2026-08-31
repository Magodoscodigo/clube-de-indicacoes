<?php 
// Adicionar no início para evitar erro de memória
ini_set('memory_limit', '512M');
require '../../api/indicadores_back.php'; 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Indicadores - Sistema de Indicações</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
    :root {
        --primary: #4f46e5;
        --primary-dark: #4338ca;
        --success: #10b981;
        --success-dark: #059669;
        --danger: #ef4444;
        --danger-dark: #dc2626;
        --warning: #f59e0b;
        --warning-dark: #d97706;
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
        max-width: 1200px;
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
        background: linear-gradient(135deg, var(--info) 0%, #2563eb 100%);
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
        color: var(--info);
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

    /* Cards de Resumo */
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        margin-bottom: 48px;
        animation: fadeIn 0.6s ease-out 0.1s both;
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
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), transparent);
        opacity: 0;
        transition: var(--transition);
    }

    .stat-card:hover::before {
        opacity: 1;
    }

    .stat-card:nth-child(1)::before { background: linear-gradient(90deg, var(--info), transparent); }
    .stat-card:nth-child(2)::before { background: linear-gradient(90deg, var(--success), transparent); }
    .stat-card:nth-child(3)::before { background: linear-gradient(90deg, var(--warning), transparent); }
    .stat-card:nth-child(4)::before { background: linear-gradient(90deg, var(--primary), transparent); }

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
        font-size: 40px;
        font-weight: 800;
        color: var(--dark);
        line-height: 1;
        letter-spacing: -0.5px;
    }

    /* Container Principal de Indicadores */
    .indicators-container {
        background: white;
        border-radius: var(--radius-lg);
        padding: 32px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--gray-200);
        animation: fadeIn 0.7s ease-out 0.2s both;
    }

    .indicators-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 32px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--gray-100);
    }

    .indicators-header h2 {
        font-size: 26px;
        color: var(--dark);
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .indicators-header h2 i {
        color: var(--primary);
        background: var(--gray-100);
        padding: 10px;
        border-radius: 10px;
    }

    .indicators-count {
        font-size: 14px;
        color: var(--gray-500);
        background: var(--gray-100);
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
    }

    /* Lista de Indicadores */
    .indicators-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .indicador {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 24px;
        background: var(--gray-50);
        border-radius: var(--radius-md);
        border: 2px solid var(--gray-200);
        transition: var(--transition);
        animation: fadeIn 0.4s ease-out;
        animation-fill-mode: both;
    }

    .indicador:hover {
        background: white;
        border-color: var(--gray-300);
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }

    .indicador-info {
        display: flex;
        align-items: center;
        gap: 16px;
        flex: 1;
    }

    .avatar-container {
        position: relative;
    }

    .avatar-lg {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--gray-300);
        transition: var(--transition);
    }

    .indicador:hover .avatar-lg {
        border-color: var(--primary);
        transform: scale(1.05);
    }

    .avatar-status {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 2px solid white;
    }

    .avatar-status.aprovado {
        background: var(--success);
    }

    .avatar-status.pendente {
        background: var(--warning);
    }

    .user-details {
        flex: 1;
    }

    .user-details strong {
        display: block;
        font-size: 18px;
        color: var(--dark);
        margin-bottom: 6px;
        font-weight: 700;
    }

    .user-details small {
        display: block;
        color: var(--gray-500);
        font-size: 14px;
        margin-bottom: 8px;
    }

    .user-meta {
        display: flex;
        gap: 20px;
        margin-top: 8px;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: var(--gray-600);
    }

    .meta-item i {
        color: var(--gray-500);
        font-size: 12px;
    }

    .indicador-actions {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .status-badge {
        padding: 8px 20px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: var(--transition);
    }

    .status-badge.aprovado {
        background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
        color: white;
        box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
    }

    .status-badge.pendente {
        background: linear-gradient(135deg, var(--warning) 0%, var(--warning-dark) 100%);
        color: white;
        box-shadow: 0 2px 4px rgba(245, 158, 11, 0.2);
    }

    .action-btn {
        padding: 10px 24px;
        border: none;
        border-radius: var(--radius-sm);
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
        font-size: 14px;
        text-decoration: none;
        white-space: nowrap;
    }

    .action-btn.btn-aprovar {
        background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
        color: white;
        box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
    }

    .action-btn.btn-aprovar:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .action-btn.btn-reprovar {
        background: linear-gradient(135deg, var(--danger) 0%, var(--danger-dark) 100%);
        color: white;
        box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2);
    }

    .action-btn.btn-reprovar:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    /* Botão de Toggle All */
    .batch-actions {
        display: flex;
        gap: 12px;
        margin-bottom: 24px;
        animation: fadeIn 0.5s ease-out 0.3s both;
    }

    .batch-btn {
        padding: 12px 24px;
        border: 2px solid var(--gray-300);
        background: white;
        color: var(--gray-700);
        border-radius: var(--radius-md);
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
        font-size: 14px;
    }

    .batch-btn:hover {
        background: var(--gray-100);
        border-color: var(--gray-400);
    }

    .batch-btn.aprovar-all:hover {
        background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
        color: white;
        border-color: transparent;
    }

    .batch-btn.reprovar-all:hover {
        background: linear-gradient(135deg, var(--danger) 0%, var(--danger-dark) 100%);
        color: white;
        border-color: transparent;
    }

    /* Filtros */
    .filters {
        display: flex;
        gap: 16px;
        margin-bottom: 32px;
        flex-wrap: wrap;
        animation: fadeIn 0.5s ease-out 0.4s both;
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

    .filter-group select, .filter-group input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid var(--gray-300);
        border-radius: var(--radius-sm);
        background: white;
        color: var(--gray-700);
        font-size: 14px;
        font-weight: 500;
        transition: var(--transition);
    }

    .filter-group select:focus, .filter-group input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    /* Modal de Confirmação */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 2000;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.3s ease-out;
    }

    .modal-content {
        background: white;
        border-radius: var(--radius-lg);
        padding: 40px;
        max-width: 480px;
        width: 90%;
        box-shadow: var(--shadow-lg);
        animation: slideUp 0.3s ease-out;
    }

    .modal-header {
        margin-bottom: 24px;
    }

    .modal-header h3 {
        font-size: 24px;
        color: var(--dark);
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .modal-body {
        margin-bottom: 32px;
        color: var(--gray-600);
        line-height: 1.6;
    }

    .modal-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
    }

    .modal-btn {
        padding: 12px 24px;
        border: none;
        border-radius: var(--radius-sm);
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        font-size: 14px;
    }

    .modal-btn.confirm {
        background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
        color: white;
    }

    .modal-btn.cancel {
        background: var(--gray-200);
        color: var(--gray-700);
    }

    .modal-btn:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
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
        
        .stats-cards {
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
        
        .stats-cards {
            grid-template-columns: 1fr;
        }
        
        .indicador {
            flex-direction: column;
            align-items: stretch;
            gap: 20px;
        }
        
        .indicador-actions {
            width: 100%;
            justify-content: space-between;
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
        
        .filters {
            flex-direction: column;
        }
        
        .filter-group {
            min-width: 100%;
        }
    }

    @media (max-width: 480px) {
        .dashboard-header h1 {
            font-size: 24px;
        }
        
        .stat-number {
            font-size: 32px;
        }
        
        .indicators-container {
            padding: 24px 16px;
        }
        
        .user-meta {
            flex-direction: column;
            gap: 8px;
        }
        
        .modal-content {
            padding: 24px;
        }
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
    </style>
</head>
<body>

<!-- Header Principal -->
<header class="main-header">
    <div class="header-container">
        <!-- Logo e Título -->
        <div class="logo-section">
            <div class="logo-icon">
                <i class="fas fa-user-friends"></i>
            </div>
            <div class="logo-text">
                <h1>Club de Indicações</h1>
                <div class="subtitle">Gerenciamento de Indicadores</div>
            </div>
        </div>

        <!-- Controles -->
        <div class="user-controls">
            <a href="../dashboard.php" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> Voltar ao Painel
            </a>
        </div>
    </div>
</header>

<div class="container">

    <!-- Cabeçalho da Dashboard -->
    <div class="dashboard-header">
        <h1><i class="fas fa-users-cog"></i> Gerenciar Indicadores</h1>
        <p>Gerencie os indicadores do sistema, aprove ou reprove conforme necessário</p>
    </div>

    <hr class="divider">

    <!-- Cards de Estatísticas -->
    <!-- Cards de Estatísticas -->
<div class="stats-cards">
    <div class="stat-card">
        <h3><i class="fas fa-users"></i> Total Indicadores</h3>
        <div class="stat-number"><?= $totalIndicadores ?></div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-check-circle"></i> Aprovados</h3>
        <div class="stat-number"><?= $aprovados ?></div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-clock"></i> Pendentes</h3>
        <div class="stat-number"><?= $pendentes ?></div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-percentage"></i> Taxa Aprovação</h3>
        <div class="stat-number"><?= number_format($taxaAprovacao, 1) ?>%</div>
    </div>
</div>
    <!-- Filtros -->
    <div class="filters">
        <div class="filter-group">
            <label for="filterStatus"><i class="fas fa-filter"></i> Status</label>
            <select id="filterStatus" onchange="filterIndicators()">
                <option value="">Todos os Status</option>
                <option value="aprovado">Aprovados</option>
                <option value="pendente">Pendentes</option>
            </select>
        </div>
        <div class="filter-group">
            <label for="searchIndicador"><i class="fas fa-search"></i> Buscar</label>
            <input type="text" 
                   id="searchIndicador" 
                   placeholder="Nome ou email do indicador..."
                   onkeyup="searchIndicators()">
        </div>
    </div>

    <!-- Botões em Lote -->
    <div class="batch-actions">
        <button class="batch-btn aprovar-all" onclick="batchApprove()">
            <i class="fas fa-check-double"></i> Aprovar Todos os Pendentes
        </button>
        <button class="batch-btn reprovar-all" onclick="batchDisapprove()">
            <i class="fas fa-times-circle"></i> Reprovar Todos os Aprovados
        </button>
    </div>

    <!-- Container Principal -->
    <div class="indicators-container">
        <div class="indicators-header">
            <h2><i class="fas fa-list"></i> Lista de Indicadores</h2>
            <div class="indicators-count" id="indicatorsCount">
                <?= count($indicadores ?? []) ?> indicadores
            </div>
        </div>

        <!-- Lista de Indicadores -->
        <div class="indicators-list" id="indicatorsList">
            <?php if (!empty($indicadores)): ?>
                <?php foreach ($indicadores as $index => $i): ?>
                <div class="indicador" 
                     data-status="<?= $i['aprovado'] ? 'aprovado' : 'pendente' ?>"
                     data-name="<?= htmlspecialchars(strtolower($i['nome'])) ?>"
                     data-email="<?= htmlspecialchars(strtolower($i['email'])) ?>"
                     style="animation-delay: <?= $index * 0.1 ?>s">
                    <div class="indicador-info">
                        <div class="avatar-container">
                            <img 
                                class="avatar-lg" 
                                src="../../uploads/<?= htmlspecialchars($i['foto'] ?? 'default.png') ?>" 
                                alt="Foto de <?= htmlspecialchars($i['nome']) ?>"
                                onerror="this.src='../../uploads/default.png'"
                            >
                            <div class="avatar-status <?= $i['aprovado'] ? 'aprovado' : 'pendente' ?>"></div>
                        </div>
                        <div class="user-details">
                            <strong><?= htmlspecialchars($i['nome']) ?></strong>
                            <small><?= htmlspecialchars($i['email']) ?></small>
                            <div class="user-meta">
                                <?php if (!empty($i['telefone'])): ?>
                                <div class="meta-item">
                                    <i class="fas fa-phone"></i>
                                    <span><?= htmlspecialchars($i['telefone']) ?></span>
                                </div>
                                <?php endif; ?>
                                <?php if (!empty($i['banco'])): ?>
                                <div class="meta-item">
                                    <i class="fas fa-university"></i>
                                    <span><?= htmlspecialchars($i['banco']) ?></span>
                                </div>
                                <?php endif; ?>
                                <div class="meta-item">
                                    <i class="fas fa-calendar"></i>
                                    <span>
                                        <?php 
                                        if (!empty($i['created_at'])) {
                                            $date = DateTime::createFromFormat('Y-m-d H:i:s', $i['created_at']);
                                            echo $date ? $date->format('d/m/Y') : '--/--/----';
                                        } else {
                                            echo '--/--/----';
                                        }
                                        ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="indicador-actions">
                        <span class="status-badge <?= $i['aprovado'] ? 'aprovado' : 'pendente' ?>">
                            <?= $i['aprovado'] ? 'Aprovado' : 'Pendente' ?>
                        </span>
                        <?php if ($i['aprovado']): ?>
                            <a class="action-btn btn-reprovar" 
                               href="?reprovar=<?= $i['id'] ?>"
                               onclick="return confirmAction('reprovar', '<?= addslashes($i['nome']) ?>')">
                                <i class="fas fa-times"></i> Reprovar
                            </a>
                        <?php else: ?>
                            <a class="action-btn btn-aprovar" 
                               href="?aprovar=<?= $i['id'] ?>"
                               onclick="return confirmAction('aprovar', '<?= addslashes($i['nome']) ?>')">
                                <i class="fas fa-check"></i> Aprovar
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-user-slash"></i>
                    <p>Nenhum indicador encontrado</p>
                    <p class="subtext">Quando usuários se cadastrarem como indicadores, eles aparecerão aqui.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- Modal de Confirmação -->
<div class="modal" id="confirmationModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-exclamation-triangle"></i> <span id="modalTitle">Confirmar Ação</span></h3>
        </div>
        <div class="modal-body">
            <p id="modalMessage">Tem certeza que deseja realizar esta ação?</p>
        </div>
        <div class="modal-actions">
            <button class="modal-btn cancel" onclick="closeModal()">Cancelar</button>
            <button class="modal-btn confirm" id="modalConfirmBtn">Confirmar</button>
        </div>
    </div>
</div>

<script>
let pendingAction = null;
let pendingActionParams = null;

// Filtro de indicadores
function filterIndicators() {
    const statusFilter = document.getElementById('filterStatus').value;
    const indicators = document.querySelectorAll('.indicador');
    let visibleCount = 0;
    
    indicators.forEach(indicator => {
        const indicatorStatus = indicator.getAttribute('data-status');
        let show = true;
        
        if (statusFilter && indicatorStatus !== statusFilter) {
            show = false;
        }
        
        indicator.style.display = show ? '' : 'none';
        if (show) visibleCount++;
    });
    
    // Atualiza contador
    document.getElementById('indicatorsCount').textContent = `${visibleCount} indicadores`;
}

// Busca de indicadores
function searchIndicators() {
    const searchTerm = document.getElementById('searchIndicador').value.toLowerCase();
    const indicators = document.querySelectorAll('.indicador');
    let visibleCount = 0;
    
    indicators.forEach(indicator => {
        const name = indicator.getAttribute('data-name');
        const email = indicator.getAttribute('data-email');
        const currentDisplay = indicator.style.display;
        
        // Se já estiver oculto pelo filtro de status, não mostra
        if (currentDisplay === 'none') {
            return;
        }
        
        const matches = name.includes(searchTerm) || email.includes(searchTerm);
        indicator.style.display = matches ? '' : 'none';
        if (matches) visibleCount++;
    });
    
    document.getElementById('indicatorsCount').textContent = `${visibleCount} indicadores`;
}

// Confirmação de ação individual
function confirmAction(action, userName) {
    const actionText = action === 'aprovar' ? 'aprovar' : 'reprovar';
    const message = `Tem certeza que deseja ${actionText} o indicador "${userName}"?`;
    
    return confirm(message);
}

// Ações em lote
// Ações em lote
function batchApprove() {
    const pendentes = document.querySelectorAll('.indicador[data-status="pendente"]');
    if (pendentes.length === 0) {
        alert('Não há indicadores pendentes para aprovar.');
        return;
    }
    
    if (confirm(`Deseja aprovar todos os ${pendentes.length} indicadores pendentes?`)) {
        // Coleta todos os IDs dos pendentes
        const ids = Array.from(pendentes).map(indicator => {
            const link = indicator.querySelector('.btn-aprovar');
            return link ? link.href.split('=')[1] : null;
        }).filter(id => id !== null);
        
        // Redireciona para aprovar todos
        if (ids.length > 0) {
            window.location.href = `?aprovar_todos=${ids.join(',')}`;
        }
    }
}

function batchDisapprove() {
    const aprovados = document.querySelectorAll('.indicador[data-status="aprovado"]');
    if (aprovados.length === 0) {
        alert('Não há indicadores aprovados para reprovar.');
        return;
    }
    
    if (confirm(`Deseja reprovar todos os ${aprovados.length} indicadores aprovados?`)) {
        // Coleta todos os IDs dos aprovados
        const ids = Array.from(aprovados).map(indicator => {
            const link = indicator.querySelector('.btn-reprovar');
            return link ? link.href.split('=')[1] : null;
        }).filter(id => id !== null);
        
        // Redireciona para reprovar todos
        if (ids.length > 0) {
            window.location.href = `?reprovar_todos=${ids.join(',')}`;
        }
    }
}

// Modal functions
function openModal(title, message, confirmCallback) {
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalMessage').textContent = message;
    document.getElementById('modalConfirmBtn').onclick = confirmCallback;
    document.getElementById('confirmationModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('confirmationModal').style.display = 'none';
    pendingAction = null;
    pendingActionParams = null;
}

// Inicialização
document.addEventListener('DOMContentLoaded', function() {
    // Adiciona tooltips
    const buttons = document.querySelectorAll('.action-btn, .batch-btn');
    buttons.forEach(btn => {
        btn.title = btn.textContent.trim();
    });
    
    // Animações de entrada escalonadas
    const indicators = document.querySelectorAll('.indicador');
    indicators.forEach((indicator, index) => {
        indicator.style.animationDelay = `${index * 0.1}s`;
    });
    
    // Fecha modal ao clicar fora
    document.getElementById('confirmationModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });
    
    // Fecha modal com ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
});
</script>

</body>
</html>
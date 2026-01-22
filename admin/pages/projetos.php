<?php 
// Adicionar no início para evitar erro de memória
ini_set('memory_limit', '512M');
require '../../api/indicadoress_back.php'; 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Projetos - Sistema de Indicações</title>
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
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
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
        color: var(--primary);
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

    /* Filtros e Controles */
    .controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 32px;
        gap: 20px;
        flex-wrap: wrap;
        animation: fadeIn 0.6s ease-out 0.1s both;
    }

    .stats-summary {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }

    .stat-badge {
        background: white;
        padding: 10px 20px;
        border-radius: var(--radius-md);
        border: 2px solid var(--gray-200);
        font-size: 14px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
    }

    .stat-badge:hover {
        border-color: var(--primary);
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }

    .stat-badge i {
        color: var(--primary);
        font-size: 16px;
    }

    .filters {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .filter-select {
        padding: 10px 16px;
        border: 2px solid var(--gray-300);
        border-radius: var(--radius-sm);
        background: white;
        color: var(--gray-700);
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
        min-width: 180px;
    }

    .filter-select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    /* Tabela Principal */
    .table-container {
        background: white;
        border-radius: var(--radius-lg);
        padding: 32px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--gray-200);
        animation: fadeIn 0.7s ease-out 0.2s both;
        overflow-x: auto;
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
    }

    .table-header h2 {
        font-size: 26px;
        color: var(--dark);
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .table-header h2 i {
        color: var(--primary);
        background: var(--gray-100);
        padding: 10px;
        border-radius: 10px;
    }

    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 1000px;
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
        white-space: nowrap;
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
        vertical-align: middle;
    }

    tbody tr {
        transition: var(--transition);
    }

    tbody tr:hover {
        background: var(--gray-50);
    }

    tbody tr:last-child td {
        border-bottom: none;
    }

    /* Estilos específicos da tabela */
    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--gray-300);
    }

    .user-details {
        display: flex;
        flex-direction: column;
    }

    .user-name {
        font-weight: 600;
        color: var(--dark);
    }

    .user-contact {
        font-size: 13px;
        color: var(--gray-500);
    }

    .badge {
        display: inline-block;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge.fechado {
        background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
        color: white;
        box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
    }

    .badge.aberto {
        background: linear-gradient(135deg, var(--warning) 0%, var(--warning-dark) 100%);
        color: white;
        box-shadow: 0 2px 4px rgba(245, 158, 11, 0.2);
    }

    .badge.negociacao {
        background: orange;
        color: white;
        box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2);
    }
    .badge.recusado {
        background-color: red;
        color: white;
        box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2);
    }
    .muted {
        color: var(--gray-400);
        font-style: italic;
    }

    .action-btn {
        padding: 8px 16px;
        border: none;
        border-radius: var(--radius-sm);
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        display: inline-block;
        text-align: center;
        min-width: 100px;
    }

    .btn-confirmar {
        background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
        color: white;
        box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
    }

    .btn-confirmar:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .btn-pagar {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        box-shadow: 0 2px 4px rgba(79, 70, 229, 0.2);
    }

    .btn-pagar:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    /* Modal de Pagamento */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1999;
        animation: fadeIn 0.3s ease-out;
    }

    .modal-overlay.show {
        display: block;
    }

    .modal {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        border-radius: var(--radius-lg);
        padding: 40px;
        width: 90%;
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: var(--shadow-lg);
        z-index: 2000;
        animation: slideUp 0.3s ease-out;
    }

    .modal.show {
        display: block;
    }

    .modal-header {
        margin-bottom: 28px;
    }

    .modal-header h3 {
        font-size: 24px;
        color: var(--dark);
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .modal-header h3 i {
        color: var(--primary);
        background: var(--gray-100);
        padding: 10px;
        border-radius: 10px;
    }

    .modal-section {
        margin-bottom: 28px;
    }

    .modal-section h4 {
        font-size: 16px;
        color: var(--gray-600);
        margin-bottom: 16px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .indicador-info {
        background: var(--gray-50);
        border-radius: var(--radius-md);
        padding: 20px;
        border: 2px solid var(--gray-200);
    }

    .indicador-details {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .detail-label {
        font-size: 12px;
        color: var(--gray-500);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    .detail-value {
        font-size: 15px;
        color: var(--dark);
        font-weight: 500;
    }

    .projects-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        max-height: 300px;
        overflow-y: auto;
        padding-right: 8px;
    }

    .project-item {
        background: var(--gray-50);
        border-radius: var(--radius-sm);
        padding: 16px;
        border: 2px solid var(--gray-200);
        transition: var(--transition);
    }

    .project-item:hover {
        border-color: var(--primary);
        background: white;
    }

    .project-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .project-name {
        font-weight: 600;
        color: var(--dark);
    }

    .project-value {
        font-family: 'JetBrains Mono', monospace;
        font-weight: 700;
        color: var(--success);
    }

    .project-details {
        display: flex;
        gap: 16px;
        font-size: 13px;
        color: var(--gray-500);
    }

    .total-section {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        border-radius: var(--radius-md);
        padding: 24px;
        margin-top: 32px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .total-label {
        font-size: 16px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .total-value {
        font-size: 28px;
        font-weight: 800;
        font-family: 'JetBrains Mono', monospace;
    }

    .modal-actions {
        display: flex;
        gap: 12px;
        margin-top: 32px;
    }

    .modal-btn {
        flex: 1;
        padding: 16px 24px;
        border: none;
        border-radius: var(--radius-md);
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .modal-btn.confirm {
        background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
        color: white;
        box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
    }

    .modal-btn.confirm:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .modal-btn.cancel {
        background: var(--gray-200);
        color: var(--gray-700);
    }

    .modal-btn.cancel:hover {
        background: var(--gray-300);
        transform: translateY(-2px);
    }

    /* Animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translate(-50%, -40%);
        }
        to {
            opacity: 1;
            transform: translate(-50%, -50%);
        }
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .container {
            padding: 24px 20px;
        }
        
        .controls {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .filters {
            width: 100%;
        }
        
        .filter-select {
            flex: 1;
            min-width: 0;
        }
    }

    @media (max-width: 768px) {
        .container {
            padding: 20px 16px;
        }
        
        .dashboard-header h1 {
            font-size: 28px;
        }
        
        .table-container {
            padding: 24px 16px;
        }
        
        .modal {
            padding: 24px;
            width: 95%;
        }
        
        .indicador-details {
            grid-template-columns: 1fr;
        }
        
        .modal-actions {
            flex-direction: column;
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
        
        .stat-badge {
            width: 100%;
            justify-content: space-between;
        }
        
        th, td {
            padding: 16px 12px;
            font-size: 14px;
        }
        
        .modal {
            padding: 20px 16px;
        }
        
        .total-value {
            font-size: 24px;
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
    /* Adicione estas classes ao seu CSS */
.project-count-badge {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    margin-left: 10px;
    vertical-align: middle;
    display: inline-block;
    animation: fadeIn 0.3s ease-out;
}

.project-item {
    background: white;
    border-radius: 8px;
    padding: 16px;
    margin-bottom: 12px;
    border: 1px solid var(--gray-200);
    transition: all 0.2s ease;
    animation: fadeIn 0.3s ease-out;
}

.project-item:hover {
    border-color: var(--primary);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.1);
    transform: translateY(-1px);
}

.project-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 12px;
}

.project-name {
    font-weight: 600;
    color: var(--dark);
    font-size: 16px;
}

.project-value {
    font-family: 'JetBrains Mono', monospace;
    font-weight: 700;
    font-size: 18px;
    color: var(--success);
}

.project-details {
    display: flex;
    gap: 16px;
    font-size: 13px;
    color: var(--gray-600);
    flex-wrap: wrap;
}

.project-details span {
    display: flex;
    align-items: center;
    gap: 5px;
    background: var(--gray-100);
    padding: 4px 10px;
    border-radius: 4px;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.detail-label {
    font-size: 12px;
    color: var(--gray-500);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}

.detail-value {
    font-size: 15px;
    color: var(--dark);
    font-weight: 500;
}

/* Animações */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Responsividade */
@media (max-width: 768px) {
    .project-header {
        flex-direction: column;
        gap: 10px;
    }
    
    .project-details {
        flex-direction: column;
        gap: 8px;
    }
    
    .project-details span {
        width: 100%;
        justify-content: space-between;
    }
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
                <i class="fas fa-project-diagram"></i>
            </div>
            <div class="logo-text">
                <h1>Club de Indicações</h1>
                <div class="subtitle">Gerenciamento de Projetos</div>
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
        <h1><i class="fas fa-list-check"></i> Projetos e Indicados</h1>
        <p>Gerencie todos os projetos e visualize os indicadores associados</p>
    </div>

    <hr class="divider">

    <!-- Filtros e Estatísticas -->
    <div class="controls">
        <div class="stats-summary">
            <div class="stat-badge">
                <i class="fas fa-users"></i>
                <span>Total: <strong><?= count($usuarios ?? []) ?></strong> projetos</span>
            </div>
            <div class="stat-badge">
                <i class="fas fa-check-circle"></i>
                <span>Fechados: <strong id="fechadosCount">0</strong></span>
            </div>
            <div class="stat-badge">
                <i class="fas fa-clock"></i>
                <span>Abertos: <strong id="abertosCount">0</strong></span>
            </div>
        </div>

        <div class="filters">
            <select class="filter-select" id="filterStatus" onchange="filterTable()">
                <option value="">Todos os Status</option>
                <option value="negociacao">negociação</option>
                <option value="fechado">aceito</option>
                <option value="recusado">recusados</option>
            </select>
            <select class="filter-select" id="filterPayment" onchange="filterTable()">
                <option value="">Todos os Pagamentos</option>
                <option value="pagar">Pendentes</option>
                <option value="pago">Pagamentos Devidos</option>
            </select>
        </div>
    </div>

    <!-- Tabela de Projetos -->
    <div class="table-container">
        <div class="table-header">
            <h2><i class="fas fa-table"></i> Lista de Projetos</h2>
            <div style="font-size: 14px; color: var(--gray-500);">
                <button class="btn" onclick="exportToCSV()" style="background: var(--gray-200); padding: 8px 16px;">
                    <i class="fas fa-file-export"></i> Exportar CSV
                </button>
            </div>
        </div>

        <table id="projectsTable">
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Servico</th>
                    <th>Contato</th>
                    <th>Indicador</th>
                    <th>Status</th>
                    <th>Data</th>
                    <th>aceitar</th>
                    <th>recusar</th>
                    <th>Pagamento</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($usuarios)): ?>
                    <?php 
                    $fechados = 0;
                    $abertos = 0;
                    ?>
                    <?php foreach ($usuarios as $usuario): ?>
                    <?php
                        if ($usuario['status'] === 'fechado') $fechados++;
                        else $abertos++;
                    ?>
                    <tr data-status="<?= htmlspecialchars($usuario['status']) ?>"
                        data-payment="<?= ($usuario['status'] === 'fechado' && !$usuario['pago']) ? 'pendente' : 'pago' ?>"
                        data-indicator="<?= htmlspecialchars($usuario['nome_indicador'] ?? '') ?>">
                        <td>
                            <div class="user-info">
                                <img 
                                    src="../../uploads/<?= htmlspecialchars($usuario['foto'] ?? 'default.png') ?>" 
                                    alt="Foto" 
                                    class="user-avatar"
                                    onerror="this.src='../../uploads/default.png'"
                                >
                                <div class="user-details">
                                    <span class="user-name"><?= htmlspecialchars($usuario['nome']) ?></span>
                                    <span class="user-contact"><?= htmlspecialchars($usuario['email']) ?></span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="user-info">
                                <div class="user-details">
                                    <span class="user-name"><?= htmlspecialchars($usuario['servico']) ?></span>
                                    
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="user-details">
                                <span class="user-name"><?= htmlspecialchars($usuario['telefone']) ?></span>
                                <span class="user-contact"><?= htmlspecialchars($usuario['email']) ?></span>
                            </div>
                        </td>
                        <td>
                            <?php if ($usuario['nome_indicador']): ?>
                                <div class="user-info">
                                    <img 
                                        src="../../uploads/<?= htmlspecialchars($usuario['foto_indicador'] ?? 'default.png') ?>" 
                                        alt="Foto do Indicador" 
                                        class="user-avatar"
                                        onerror="this.src='../../uploads/default.png'"
                                    >
                                    <div class="user-details">
                                        <span class="user-name"><?= htmlspecialchars($usuario['nome_indicador']) ?></span>
                                        <?php if ($usuario['email_indicador']): ?>
                                        <span class="user-contact"><?= htmlspecialchars($usuario['email_indicador']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <span class="muted">Sem indicador</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($usuario['status'] === 'fechado'): ?>    
                            <span class="badge <?= htmlspecialchars($usuario['status']) ?>">
                                Aceito
                            </span>
                            <?php elseif($usuario['status'] === 'recusado'): ?>
                            <span class="badge <?= htmlspecialchars($usuario['status']) ?>">
                                recusado
                            </span>
                            <?php else: ?>
                                                        <span class="badge <?= htmlspecialchars($usuario['status']) ?>">
                                Negociacao
                            </span>    
                           <?php endif; ?> 
                            <?php if ($usuario['valor']): ?>
                            <div style="margin-top: 4px; font-size: 13px; color: var(--gray-500);">
                                R$ <?= number_format($usuario['valor'], 2, ',', '.') ?>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php 
                            if (!empty($usuario['created_at'])) {
                                $date = DateTime::createFromFormat('Y-m-d H:i:s', $usuario['created_at']);
                                echo $date ? $date->format('d/m/Y') : '--/--/----';
                            } else {
                                echo '--/--/----';
                            }
                            ?>
                        </td>
                        <td>
                            <?php if ($usuario['status'] !== 'fechado' && $usuario['status'] !== 'recusado' ): ?>
                                <a class="action-btn btn-confirmar" 
                                   href="fechar.php?id=<?= $usuario['id'] ?>"
                                   title="Fechar projeto">
                                    <i class="fas fa-check"></i> Confirmar
                                </a>
                            <?php elseif($usuario['status'] !== 'recusado'): ?>

                                <span class="muted">Recusado</span>
                             <?php else:?> 
                                <span class="muted">Aceito</span>
                            <?php endif; ?>
                        </td>
<td>
    <?php if ($usuario['status'] === 'negociacao'): ?>

        <button 
            class="action-btn btn-recusar"
            onclick="recusarProjeto(<?= $usuario['id'] ?>)">
            <i class="fas fa-times"></i> Recusar
        </button>

    <?php else: ?>
        <span class="muted"><?= ucfirst($usuario['status']) ?></span>
    <?php endif; ?>
</td>
<script>
function recusarProjeto(id) {
    if (!confirm('Deseja RECUSAR este projeto?')) return;

    fetch('../../api/recusar_projetos.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'id=' + id
    })
    .then(res => res.text())
    .then(res => {
        if (res === 'OK') {
            location.reload(); // ou atualizar só a linha
        } else {
            alert(res);
        }
    })
    .catch(() => alert('Erro ao recusar projeto'));
}
</script>

                        <td>
                            <?php if ($usuario['status'] === 'fechado' && !$usuario['pago'] && $usuario['indicador_id']): ?>
                                <button class="action-btn btn-pagar"
                                        onclick="abrirPagamento(
                                            <?= $usuario['indicador_id'] ?>,
                                            '<?= addslashes($usuario['nome_indicador']) ?>',
                                            '<?= addslashes($usuario['email_indicador'] ?? '') ?>',
                                            '<?= addslashes($usuario['telefone_indicador'] ?? '') ?>'
                                        )"
                                        title="Pagar comissão">
                                    <i class="fas fa-money-bill-wave"></i> Pagar
                                </button>
                            <?php elseif ($usuario['status'] === 'fechado' && $usuario['pago']): ?>
                                <span class="badge fechado" style="font-size: 12px; padding: 4px 12px;">
                                    <i class="fas fa-check"></i> Pago
                                </span>
                            <?php else: ?>
                                <span class="muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <script>
                        document.getElementById('fechadosCount').textContent = '<?= $fechados ?>';
                        document.getElementById('abertosCount').textContent = '<?= $abertos ?>';
                    </script>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">
                            <div class="empty-state">
                                <i class="fas fa-clipboard-list"></i>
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

<!-- Modal de Pagamento -->
<div id="modalOverlay" class="modal-overlay" onclick="fecharModal()"></div>
<div id="modalPagamento" class="modal">
    <div class="modal-header">
        <h3><i class="fas fa-money-bill-wave"></i> Pagamento do Indicador</h3>
    </div>
    
    <div class="modal-section">
        <h4><i class="fas fa-user"></i> Dados do Indicador</h4>
        <div class="indicador-info">
            <div class="indicador-details" id="dadosIndicador">
                <!-- Dados serão preenchidos via JavaScript -->
            </div>
        </div>
    </div>
    
    <div class="modal-section">
        <h4><i class="fas fa-project-diagram"></i> Projetos para Pagamento</h4>
        <div class="projects-list" id="listaProjetos">
            <!-- Lista de projetos será preenchida via JavaScript -->
        </div>
    </div>
    
    <div class="total-section">
        <div class="total-label">Total a Pagar</div>
        <div class="total-value" id="total">R$ 0,00</div>
    </div>
    
    <div class="modal-actions">
        <button class="modal-btn cancel" onclick="fecharModal()">
            <i class="fas fa-times"></i> Cancelar
        </button>
        <button class="modal-btn confirm" onclick="confirmarPagamento()" id="confirmPaymentBtn">
            <i class="fas fa-check"></i> Confirmar Pagamento
        </button>
    </div>
</div>

<script>
// Variáveis globais
let currentIndicadorId = null;
let currentIndicadorName = '';
let currentIndicadorEmail = '';
let currentIndicadorPhone = '';

// Filtragem da tabela
function filterTable() {
    const statusFilter = document.getElementById('filterStatus').value;
    const paymentFilter = document.getElementById('filterPayment').value;
    const rows = document.querySelectorAll('#projectsTable tbody tr');
    
    let visibleCount = 0;
    let fechadosCount = 0;
    let abertosCount = 0;
    
    rows.forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        const rowPayment = row.getAttribute('data-payment');
        let show = true;
        
        if (statusFilter && rowStatus !== statusFilter) {
            show = false;
        }
        
        if (paymentFilter && rowPayment !== paymentFilter) {
            show = false;
        }
        
        row.style.display = show ? '' : 'none';
        
        if (show) {
            visibleCount++;
            if (rowStatus === 'fechado') fechadosCount++;
            else abertosCount++;
        }
    });
    
    // Atualiza contadores
    document.getElementById('fechadosCount').textContent = fechadosCount;
    document.getElementById('abertosCount').textContent = abertosCount;
    
    // Se não há resultados, mostra mensagem
    if (visibleCount === 0 && rows.length > 0) {
        const tbody = document.querySelector('#projectsTable tbody');
        let emptyRow = tbody.querySelector('.empty-row');
        
        if (!emptyRow) {
            emptyRow = document.createElement('tr');
            emptyRow.className = 'empty-row';
            emptyRow.innerHTML = `
                <td colspan="7" class="text-center">
                    <div class="empty-state" style="padding: 40px 20px;">
                        <i class="fas fa-search"></i>
                        <p>Nenhum projeto encontrado</p>
                        <p class="subtext">Tente alterar os filtros para ver mais resultados.</p>
                    </div>
                </td>
            `;
            tbody.appendChild(emptyRow);
        }
        emptyRow.style.display = '';
    } else {
        const emptyRow = document.querySelector('.empty-row');
        if (emptyRow) {
            emptyRow.style.display = 'none';
        }
    }
}

// Abrir modal de pagamento
function abrirPagamento(indicadorId, nome, email, telefone) {
    currentIndicadorId = indicadorId;
    currentIndicadorName = nome;
    currentIndicadorEmail = email || '';
    currentIndicadorPhone = telefone || '';
    
    // Preenche dados do indicador
    const dadosIndicador = document.getElementById('dadosIndicador');
    dadosIndicador.innerHTML = `
        <div class="detail-item">
            <span class="detail-label">Nome</span>
            <span class="detail-value">${nome}</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">Email</span>
            <span class="detail-value">${email || 'Não informado'}</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">Telefone</span>
            <span class="detail-value">${telefone || 'Não informado'}</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">ID</span>
            <span class="detail-value">#${indicadorId}</span>
        </div>
    `;
    
    // Busca projetos pendentes para este indicador
    carregarProjetosPendentes(indicadorId, nome, email, telefone);
    
    // Mostra o modal
    document.getElementById('modalOverlay').classList.add('show');
    document.getElementById('modalPagamento').classList.add('show');
    document.body.style.overflow = 'hidden';
}

// Fechar modal
function fecharModal() {
    document.getElementById('modalOverlay').classList.remove('show');
    document.getElementById('modalPagamento').classList.remove('show');
    document.body.style.overflow = '';
    currentIndicadorId = null;
    currentIndicadorName = '';
    currentIndicadorEmail = '';
    currentIndicadorPhone = '';
}

// Carregar projetos pendentes
function carregarProjetosPendentes(indicadorId, nomeIndicador, emailIndicador, telefoneIndicador) {
    const listaProjetos = document.getElementById('listaProjetos');
    const totalElement = document.getElementById('total');
    const dadosIndicador = document.getElementById('dadosIndicador');
    const confirmBtn = document.getElementById('confirmPaymentBtn');
    
    // Preencher dados do indicador
    if (dadosIndicador) {
        dadosIndicador.innerHTML = `
            <div class="detail-item">
                <span class="detail-label">Nome</span>
                <span class="detail-value">${nomeIndicador}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Email</span>
                <span class="detail-value">${emailIndicador || 'Não informado'}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Telefone</span>
                <span class="detail-value">${telefoneIndicador || 'Não informado'}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">ID</span>
                <span class="detail-value">#${indicadorId}</span>
            </div>
        `;
    }
    
    // Mostrar loading
    listaProjetos.innerHTML = `
        <div style="text-align: center; padding: 40px;">
            <div class="spinner" style="
                width: 40px;
                height: 40px;
                border: 4px solid var(--gray-300);
                border-top: 4px solid var(--primary);
                border-radius: 50%;
                animation: spin 1s linear infinite;
                margin: 0 auto 15px auto;
            "></div>
            <p style="color: var(--gray-500); margin: 0;">Buscando projetos pendentes...</p>
        </div>
    `;
    
    // Desabilitar botão de confirmação enquanto carrega
    if (confirmBtn) {
        confirmBtn.disabled = true;
        confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Carregando...';
    }
    
    // Buscar dados da API
    fetch(`../../api/get_projetos_pendentes.php?indicador_id=${indicadorId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`Erro HTTP: ${response.status} ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('? Dados recebidos da API:', data);
            
            if (data.success && data.projetos && data.projetos.length > 0) {
                mostrarProjetos(data, listaProjetos, totalElement, confirmBtn);
                
                // Adicionar badge com contagem no título
                const modalHeader = document.querySelector('.modal-header h3');
                if (modalHeader) {
                    // Remove badge anterior se existir
                    const badgeAnterior = modalHeader.querySelector('.project-count-badge');
                    if (badgeAnterior) badgeAnterior.remove();
                    
                    const badge = document.createElement('span');
                    badge.className = 'project-count-badge';
                    badge.style.cssText = `
                        background: var(--primary);
                        color: white;
                        padding: 4px 12px;
                        border-radius: 20px;
                        font-size: 14px;
                        font-weight: 600;
                        margin-left: 10px;
                        vertical-align: middle;
                    `;
                    badge.textContent = `${data.total} projeto(s)`;
                    modalHeader.appendChild(badge);
                }
                
            } else {
                // Se não há projetos
                listaProjetos.innerHTML = `
                    <div style="text-align: center; padding: 40px; color: var(--gray-500);">
                        <i class="fas fa-check-circle fa-2x" style="color: var(--success);"></i>
                        <p style="margin-top: 10px; font-weight: 600;">Nenhum projeto pendente</p>
                        <p style="font-size: 14px; margin-top: 5px;">${data.message || 'Todos os projetos já foram pagos'}</p>
                    </div>
                `;
                
                if (confirmBtn) {
                    confirmBtn.disabled = true;
                    confirmBtn.innerHTML = '<i class="fas fa-check"></i> Nada a pagar';
                    confirmBtn.style.opacity = '0.6';
                }
                
                totalElement.textContent = 'R$ 0,00';
            }
        })
        .catch(error => {
            console.error('? Erro ao carregar projetos:', error);
            
            // Fallback com mensagem de erro
            listaProjetos.innerHTML = `
                <div style="text-align: center; padding: 40px; color: var(--danger);">
                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                    <p style="margin-top: 10px; font-weight: 600;">Erro ao carregar projetos</p>
                    <p style="font-size: 12px; margin-top: 5px; color: var(--gray-600);">
                        Não foi possível conectar com o servidor.
                    </p>
                    <p style="font-size: 11px; margin-top: 5px; color: var(--gray-500);">
                        Detalhes: ${error.message}
                    </p>
                    <button onclick="carregarProjetosPendentes(${indicadorId}, '${nomeIndicador}', '${emailIndicador}', '${telefoneIndicador}')" 
                            style="margin-top: 20px; padding: 10px 20px; 
                                   background: var(--gray-200); color: var(--gray-700);
                                   border: none; border-radius: 6px; 
                                   cursor: pointer; font-weight: 600;
                                   transition: all 0.2s;">
                        <i class="fas fa-redo"></i> Tentar novamente
                    </button>
                </div>
            `;
            
            if (confirmBtn) {
                confirmBtn.disabled = true;
                confirmBtn.innerHTML = '<i class="fas fa-times"></i> Erro ao carregar';
            }
        });
}

// Função para mostrar projetos na tela
function mostrarProjetos(data, listaProjetos, totalElement, confirmBtn) {
    let total = data.total_comissao || 0;
    let projetosHTML = '';
    
    data.projetos.forEach((projeto, index) => {
        const comissao = parseFloat(projeto.comissao) || 0;
        const valor = parseFloat(projeto.valor) || 0;
        const porcentagem = parseFloat(projeto.porcentagem) || 0;
        
        // Formatar data
        let dataFormatada = '--/--/----';
        if (projeto.data_fechamento) {
            // Se a data já está no formato brasileiro, usar como está
            if (projeto.data_fechamento.includes('/')) {
                dataFormatada = projeto.data_fechamento;
            } else {
                // Se está no formato MySQL, converter
                const dataObj = new Date(projeto.data_fechamento);
                if (!isNaN(dataObj.getTime())) {
                    dataFormatada = dataObj.toLocaleDateString('pt-BR');
                }
            }
        }
        
        // Determinar status da comissão
        const comissaoPaga = comissao > 0;
        const statusComissao = comissaoPaga ? 'Pendente' : 'Aguardando cálculo';
        const statusColor = comissaoPaga ? 'var(--warning)' : 'var(--gray-400)';
        const borderColor = comissaoPaga ? 'var(--warning)' : 'var(--gray-300)';
        const bgColor = index % 2 === 0 ? 'var(--gray-50)' : 'white';
        
        projetosHTML += `
            <div class="project-item" style="
                background: ${bgColor};
                border-left: 4px solid ${borderColor};
                animation: fadeIn 0.3s ease-out ${index * 0.1}s both;
            ">
                <div class="project-header">
                    <div>
                        <span class="project-name">${projeto.nome || 'Projeto #' + projeto.id}</span>
                        <div style="display: flex; gap: 10px; margin-top: 5px; flex-wrap: wrap;">
                            <span style="font-size: 12px; color: var(--gray-500);">
                                <i class="fas fa-hashtag"></i> ${projeto.id}
                            </span>
                            <span style="font-size: 12px; color: ${statusColor};">
                                <i class="fas ${comissaoPaga ? 'fa-clock' : 'fa-calculator'}"></i> 
                                ${statusComissao}
                            </span>
                            <span style="font-size: 12px; color: var(--gray-500);">
                                <i class="fas fa-briefcase"></i> ${projeto.servico_nome || '---'}
                            </span>
                        </div>
                    </div>
                    <span class="project-value" style="color: ${comissaoPaga ? 'var(--success)' : 'var(--gray-500)'};">
                        R$ ${comissao.toLocaleString('pt-BR', { 
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2 
                        })}
                    </span>
                </div>
                <div class="project-details">
                    <span title="Comissão">
                        <i class="fas fa-percentage"></i> ${porcentagem}%
                    </span>
                    <span title="Valor do projeto">
                        <i class="fas fa-money-bill-wave"></i> R$ ${valor.toLocaleString('pt-BR', { 
                            minimumFractionDigits: 2 
                        })}
                    </span>
                    <span title="Data de fechamento">
                        <i class="fas fa-calendar"></i> ${dataFormatada}
                    </span>
                    <span title="Status">
                        <i class="fas fa-circle" style="font-size: 8px; color: ${projeto.status === 'fechado' ? 'var(--success)' : 'var(--warning)'};"></i>
                        ${projeto.status || 'fechado'}
                    </span>
                </div>
                ${!comissaoPaga ? `
                <div style="margin-top: 10px; padding: 8px; background: rgba(245, 158, 11, 0.1); border-radius: 4px;">
                    <small style="color: var(--warning);">
                        <i class="fas fa-info-circle"></i> 
                        Comissão não calculada. O valor será calculado automaticamente.
                    </small>
                </div>
                ` : ''}
            </div>
        `;
    });
    
    listaProjetos.innerHTML = projetosHTML;
    
    // Formatar total
    totalElement.textContent = `R$ ${total.toLocaleString('pt-BR', { 
        minimumFractionDigits: 2,
        maximumFractionDigits: 2 
    })}`;
    
    // Adicionar descrição do total
    const totalContainer = totalElement.parentNode;
    const existingDesc = totalContainer.querySelector('.total-description');
    if (existingDesc) existingDesc.remove();
    
    const totalDesc = document.createElement('div');
    totalDesc.className = 'total-description';
    totalDesc.style.cssText = `
        font-size: 12px;
        color: var(--gray-500);
        text-align: center;
        margin-top: 5px;
    `;
    totalDesc.innerHTML = `<i class="fas fa-info-circle"></i> Total de ${data.total} projeto(s)`;
    totalContainer.appendChild(totalDesc);
    
    // Habilitar botão de confirmação
    if (confirmBtn) {
        confirmBtn.disabled = false;
        confirmBtn.innerHTML = '<i class="fas fa-check"></i> Confirmar Pagamento';
        confirmBtn.style.opacity = '1';
        
        // Adicionar tooltip
        confirmBtn.title = `Pagar R$ ${total.toLocaleString('pt-BR', { minimumFractionDigits: 2 })} para ${data.indicador.nome}`;
    }
}

// Confirmar pagamento
function confirmarPagamento() {
    if (!currentIndicadorId || !currentIndicadorName) {
        alert('Erro: Indicador não selecionado.');
        return;
    }
    
    // Buscar total atual
    const totalText = document.getElementById('total').textContent;
    const total = parseFloat(totalText.replace('R$', '').replace('.', '').replace(',', '.'));
    
    const confirmMessage = `CONFIRMAR PAGAMENTO\n\n` +
                         `Indicador: ${currentIndicadorName}\n` +
                         `Valor total: R$ ${total.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}\n\n` +
                         `??  ATENÇÃO:\n` +
                         `Esta ação marcará todos os projetos como PAGOS.\n` +
                         `O indicador será notificado e os registros serão atualizados.\n\n` +
                         `Deseja continuar?`;
    
    if (!confirm(confirmMessage)) {
        return;
    }
    
    const btn = document.getElementById('confirmPaymentBtn');
    const originalHTML = btn.innerHTML;
    const originalBackground = btn.style.background;
    
    // Mostrar loading
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processando...';
    btn.disabled = true;
    
    // Enviar requisição
    fetch(`../../api/processar_pagamento.php?indicador_id=${currentIndicadorId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`Erro HTTP: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Resposta do pagamento:', data);
        
        if (data.success) {
                       // Sucesso
            btn.innerHTML = '<i class="fas fa-check"></i> Pago!';
            btn.style.background = 'linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%)';
            
            // Feedback visual
            const modalContent = document.querySelector('.modal-content');
            
            // Remover mensagem anterior se existir
            const existingSuccess = modalContent.querySelector('.payment-success');
            if (existingSuccess) existingSuccess.remove();
            
            const successDiv = document.createElement('div');
            successDiv.className = 'payment-success';
            successDiv.style.cssText = `
                background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
                color: white;
                padding: 25px;
                border-radius: 12px;
                margin: 20px 0;
                text-align: center;
                animation: fadeIn 0.5s ease-out;
                box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            `;
            successDiv.innerHTML = `
                <i class="fas fa-check-circle fa-3x" style="margin-bottom: 15px; opacity: 0.9;"></i>
                <h4 style="margin: 10px 0; font-weight: 800; font-size: 20px;">Pagamento Confirmado!</h4>
                <p style="margin: 10px 0; font-size: 16px;">${data.message || 'Pagamento processado com sucesso.'}</p>
                <div style="background: rgba(255, 255, 255, 0.2); padding: 15px; border-radius: 8px; margin-top: 15px;">
                    <p style="margin: 0; font-size: 14px;">
                        <i class="fas fa-user"></i> ${currentIndicadorName}
                    </p>
                    <p style="margin: 5px 0 0 0; font-size: 24px; font-weight: 800;">
                        R$ ${total.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}
                    </p>
                </div>
                <p style="font-size: 14px; margin-top: 15px; opacity: 0.9;">
                    <i class="fas fa-clock"></i> O indicador será notificado em instantes.
                </p>
            `;
            
            modalContent.insertBefore(successDiv, modalContent.querySelector('.modal-actions'));
            
            // Atualizar lista de projetos após 3 segundos
            setTimeout(() => {
                carregarProjetosPendentes(
                    currentIndicadorId, 
                    currentIndicadorName, 
                    currentIndicadorEmail, 
                    currentIndicadorPhone
                );
            }, 3000);
            
            // Fechar modal após 4 segundos e recarregar página
            setTimeout(() => {
                fecharModal();
                
                // Recarregar página principal após o modal ser fechado
                setTimeout(() => {
                    window.location.reload();
                }, 500); // Reduzir para 500ms é suficiente
            }, 4000);
            
        } else {
            // Erro
            btn.innerHTML = originalHTML;
            btn.disabled = false;
            btn.style.background = originalBackground;
            
            alert('? Erro ao processar pagamento:\n' + (data.message || 'Erro desconhecido'));
        }
    })
.catch(error => {
    console.error('Erro:', error);
    btn.innerHTML = originalHTML;
    btn.disabled = false;
    btn.style.background = originalBackground;
    
    
    
    // Forçar atualização da página imediatamente
    window.location.reload();
});
}

// Exportar para CSV
function exportToCSV() {
    const rows = document.querySelectorAll('#projectsTable tbody tr:not([style*="none"])');
    let csv = [];
    
    // Cabeçalhos
    const headers = ['ID', 'Cliente', 'Telefone', 'Email', 'Indicador', 'Status', 'Valor', 'Data', 'Pagamento'];
    csv.push(headers.join(';'));
    
    // Dados
    rows.forEach(row => {
        if (row.style.display !== 'none') {
            const cells = row.querySelectorAll('td');
            const rowData = [];
            
            // ID (da primeira célula se tiver hashtag)
            const idMatch = row.textContent.match(/#(\d+)/);
            rowData.push(idMatch ? idMatch[1] : '');
            
            // Cliente (da primeira célula com nome)
            const nome = cells[0].querySelector('.user-name')?.textContent || '';
            rowData.push(`"${nome}"`);
            
            // Telefone
            const telefone = cells[1].querySelector('.user-name')?.textContent || '';
            rowData.push(`"${telefone}"`);
            
            // Email
            const email = cells[0].querySelector('.user-contact')?.textContent || '';
            rowData.push(`"${email}"`);
            
            // Indicador
            const indicador = cells[2].querySelector('.user-name')?.textContent || 'Sem indicador';
            rowData.push(`"${indicador}"`);
            
            // Status
            const status = cells[3].querySelector('.badge')?.textContent || '';
            rowData.push(`"${status}"`);
            
            // Valor
            const valorDiv = cells[3].querySelector('div');
            const valor = valorDiv ? valorDiv.textContent.replace('R$', '').trim() : '0,00';
            rowData.push(`"${valor}"`);
            
            // Data
            rowData.push(`"${cells[4].textContent.trim()}"`);
            
            // Pagamento
            let pagamento = 'N/A';
            if (cells[6].textContent.includes('Pagar')) {
                pagamento = 'Pendente';
            } else if (cells[6].textContent.includes('Pago')) {
                pagamento = 'Pago';
            }
            rowData.push(`"${pagamento}"`);
            
            csv.push(rowData.join(';'));
        }
    });
    
    // Cria o arquivo
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    const dataAtual = new Date().toISOString().split('T')[0];
    link.setAttribute('download', `projetos_${dataAtual}.csv`);
    link.style.visibility = 'hidden';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    // Feedback visual
    const btn = document.querySelector('.btn[onclick="exportToCSV()"]');
    if (btn) {
        const originalHTML = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i> Exportado!';
        btn.style.background = 'linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%)';
        
        setTimeout(() => {
            btn.innerHTML = originalHTML;
            btn.style.background = '';
        }, 2000);
    }
}

// Inicialização
document.addEventListener('DOMContentLoaded', function() {
    console.log('? Script de projetos carregado');
    
    // Inicializa filtros
    filterTable();
    
    // Fecha modal com ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            fecharModal();
        }
    });
    
    // Fecha modal ao clicar fora
    document.getElementById('modalOverlay')?.addEventListener('click', fecharModal);
    
    // Adiciona animação CSS
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .spinner {
            animation: spin 1s linear infinite;
        }
        
        .project-item {
            animation: fadeIn 0.3s ease-out;
        }
    `;
    document.head.appendChild(style);
    
    // Adiciona tooltips aos botões de ação
    document.querySelectorAll('.btn-pagar, .btn-confirmar').forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        btn.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Log de inicialização
    console.log(`Projetos na tabela: ${document.querySelectorAll('#projectsTable tbody tr').length}`);
});
</script>

</body>
</html>
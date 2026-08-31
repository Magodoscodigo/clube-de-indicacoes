<?php 
// Adicionar no início para evitar erro de memória
ini_set('memory_limit', '512M');
require '../../api/cadastrar_servico_back.php'; 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Serviço - Sistema de Indicações</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    :root {
        --primary: #4f46e5;
        --primary-dark: #4338ca;
        --success: #10b981;
        --success-dark: #059669;
        --danger: #ef4444;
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
        background-image: 
            radial-gradient(at 40% 20%, rgba(99, 102, 241, 0.1) 0px, transparent 50%),
            radial-gradient(at 80% 0%, rgba(139, 92, 246, 0.1) 0px, transparent 50%),
            radial-gradient(at 0% 50%, rgba(14, 165, 233, 0.1) 0px, transparent 50%);
    }

    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 24px;
    }

    /* Header Principal (Consistente com o painel) */
    .main-header {
        background: var(--light);
        color: black;
        padding: 15px 30px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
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
        background: #5c6bc0;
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

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 15px;
        background: rgba(255, 255, 255, 0);
        border-radius: 30px;
        transition: all 0.3s ease;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid rgba(0, 0, 0, 0.3);
        object-fit: cover;
    }

    .user-greeting {
        font-size: 16px;
        font-weight: 500;
    }

    .user-name {
        font-weight: 600;
        color: #000000;
    }

    .header-buttons {
        display: flex;
        gap: 10px;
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

    .btn-logout {
        background-color: #e5383500;
        color: black;
    }

    .btn-logout:hover {
        background-color: #d32f2f00;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    /* Card Principal */
    .card {
        background: white;
        border-radius: var(--radius-lg);
        padding: 48px;
        width: 100%;
        max-width: 520px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
        position: relative;
        overflow: hidden;
        animation: slideUp 0.5s ease-out;
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--info));
    }

    .card::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(79, 70, 229, 0.1) 0%, transparent 70%);
        border-radius: 50%;
        z-index: 0;
    }

    .card > * {
        position: relative;
        z-index: 1;
    }

    h1 {
        font-size: 32px;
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

    h1 i {
        color: var(--primary);
        background: var(--gray-100);
        padding: 12px;
        border-radius: 12px;
    }

    .subtitle {
        color: var(--gray-500);
        font-size: 16px;
        margin-bottom: 36px;
        line-height: 1.6;
    }

    /* Mensagens */
    .msg {
        background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
        color: white;
        padding: 16px 24px;
        border-radius: var(--radius-md);
        margin-bottom: 28px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        animation: fadeIn 0.3s ease-out;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2);
    }

    .msg.error {
        background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%);
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.2);
    }

    .msg.warning {
        background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%);
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.2);
    }

    /* Formulário */
    form {
        margin-top: 8px;
    }

    .field {
        margin-bottom: 28px;
        animation: fadeIn 0.4s ease-out;
        animation-fill-mode: both;
    }

    .field:nth-child(1) { animation-delay: 0.1s; }
    .field:nth-child(2) { animation-delay: 0.2s; }

    label {
        display: block;
        font-size: 15px;
        color: var(--gray-600);
        margin-bottom: 10px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    label i {
        color: var(--primary);
        font-size: 14px;
    }

    input {
        width: 100%;
        padding: 16px 20px;
        border: 2px solid var(--gray-300);
        border-radius: var(--radius-md);
        font-size: 16px;
        background: var(--gray-50);
        color: var(--dark);
        transition: var(--transition);
        font-weight: 500;
    }

    input:focus {
        outline: none;
        border-color: var(--primary);
        background: white;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        transform: translateY(-1px);
    }

    input::placeholder {
        color: var(--gray-400);
        font-weight: 400;
    }

    /* Botão de Submit */
    button[type="submit"] {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        border: none;
        padding: 18px 32px;
        border-radius: var(--radius-md);
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        transition: var(--transition);
        margin-top: 32px;
        box-shadow: 0 4px 6px rgba(79, 70, 229, 0.2);
        animation: fadeIn 0.5s ease-out 0.3s both;
    }

    button[type="submit"]:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(79, 70, 229, 0.3);
    }

    button[type="submit"]:active {
        transform: translateY(0);
    }

    button[type="submit"]:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    /* Animations */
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

    @keyframes pulse {
        0%, 100% {
            box-shadow: 0 0 0 0 rgba(79, 70, 229, 0.4);
        }
        50% {
            box-shadow: 0 0 0 8px rgba(79, 70, 229, 0);
        }
    }

    /* Responsividade */
    @media (max-width: 768px) {
        .container {
            padding: 16px;
        }
        
        .card {
            padding: 32px 24px;
            margin-top: 80px;
        }
        
        h1 {
            font-size: 26px;
        }
        
        .main-header {
            padding: 15px 20px;
        }
        
        .logo-text h1 {
            font-size: 20px;
        }
        
        .header-buttons .btn {
            padding: 8px 15px;
            font-size: 13px;
        }
        
        input, button[type="submit"] {
            padding: 14px 18px;
        }
    }

    @media (max-width: 480px) {
        .card {
            padding: 24px 20px;
            margin-top: 70px;
        }
        
        h1 {
            font-size: 22px;
        }
        
        .subtitle {
            font-size: 14px;
        }
        
        .header-container {
            flex-direction: column;
            gap: 10px;
        }
        
        .user-controls {
            width: 100%;
            justify-content: space-between;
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

    /* Loading State */
    .loading {
        position: relative;
        pointer-events: none;
    }

    .loading::after {
        content: '';
        position: absolute;
        top: 50%;
        right: 20px;
        transform: translateY(-50%);
        width: 20px;
        height: 20px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-top-color: white;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
        to {
            transform: translateY(-50%) rotate(360deg);
        }
    }
    </style>
</head>
<body>

<!-- Header Principal (Consistente com o painel) -->
<header class="main-header">
    <div class="header-container">
        <!-- Logo e Título -->
        <div class="logo-section">
            <div class="logo-icon">
                <i class="fas fa-briefcase"></i>
            </div>
            <div class="logo-text">
                <h1>Club de Indicações</h1>
                <div class="subtitle">Cadastrar Novo Serviço</div>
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
    <div class="card">
        <h1><i class="fas fa-plus-circle"></i> Cadastrar Serviço</h1>
        <p class="subtitle">Preencha os dados abaixo para cadastrar um novo serviço no sistema de indicações</p>

        <?php if (!empty($msg)): ?>
            <div class="msg <?= isset($error) && $error ? 'error' : '' ?>">
                <i class="fas <?= isset($error) && $error ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i>
                <?= htmlspecialchars($msg) ?>
            </div>
        <?php endif; ?>

        <form method="POST" id="serviceForm">
            <div class="field">
                <label for="nome"><i class="fas fa-tag"></i> Nome do Serviço</label>
                <input type="text" id="nome" name="nome" 
                       placeholder="Ex: Consultoria Web, Desenvolvimento de Site" 
                       required
                       value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">
            </div>

            <div class="field">
                <label for="porcentagem"><i class="fas fa-percentage"></i> Porcentagem (%)</label>
                <input type="number" id="porcentagem" name="porcentagem" 
                       step="0.01" min="0" max="100"
                       placeholder="Ex: 15.5"
                       required
                       value="<?= htmlspecialchars($_POST['porcentagem'] ?? '') ?>">
                <small style="display: block; margin-top: 8px; color: var(--gray-500); font-size: 13px;">
                    Porcentagem de comissão que será paga ao indicador
                </small>
            </div>

            <button type="submit" name="cadastrar" id="submitBtn">
                <i class="fas fa-save"></i> Cadastrar Serviço
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('serviceForm');
    const submitBtn = document.getElementById('submitBtn');
    
    form.addEventListener('submit', function(e) {
        const nome = document.getElementById('nome').value.trim();
        const porcentagem = document.getElementById('porcentagem').value;
        
        // Validação básica
        if (!nome || nome.length < 3) {
            e.preventDefault();
            showError('Por favor, insira um nome válido para o serviço (mínimo 3 caracteres)');
            return;
        }
        
        if (!porcentagem || porcentagem < 0 || porcentagem > 100) {
            e.preventDefault();
            showError('Por favor, insira uma porcentagem válida (0-100%)');
            return;
        }
        
        // Mostrar estado de loading
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Cadastrando...';
        submitBtn.disabled = true;
        submitBtn.classList.add('loading');
    });
    
    function showError(message) {
        // Remove mensagens existentes
        const existingMsg = document.querySelector('.msg');
        if (existingMsg) existingMsg.remove();
        
        // Cria nova mensagem de erro
        const msgDiv = document.createElement('div');
        msgDiv.className = 'msg error';
        msgDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
        
        // Insere após o subtítulo
        const subtitle = document.querySelector('.subtitle');
        subtitle.parentNode.insertBefore(msgDiv, subtitle.nextSibling);
        
        // Animação
        msgDiv.style.animation = 'fadeIn 0.3s ease-out';
        
        // Rola até a mensagem
        msgDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
        
        // Adiciona animação de shake no input problemático
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            if (!input.value.trim() || (input.id === 'porcentagem' && (input.value < 0 || input.value > 100))) {
                input.style.borderColor = 'var(--danger)';
                input.style.animation = 'pulse 0.5s ease-in-out';
                setTimeout(() => {
                    input.style.animation = '';
                }, 500);
            }
        });
    }
    
    // Adiciona validação em tempo real
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            this.style.borderColor = 'var(--gray-300)';
            const errorMsg = document.querySelector('.msg.error');
            if (errorMsg && this.value.trim()) {
                errorMsg.remove();
            }
        });
        
        input.addEventListener('focus', function() {
            this.style.borderColor = 'var(--primary)';
            this.style.transform = 'translateY(-1px)';
        });
        
        input.addEventListener('blur', function() {
            this.style.transform = 'translateY(0)';
            if (!this.value.trim()) {
                this.style.borderColor = 'var(--gray-300)';
            }
        });
    });
    
    // Adiciona máscara para porcentagem
    const porcentagemInput = document.getElementById('porcentagem');
    porcentagemInput.addEventListener('change', function() {
        let value = parseFloat(this.value);
        if (value < 0) this.value = 0;
        if (value > 100) this.value = 100;
        if (value) {
            this.value = value.toFixed(2);
        }
    });
});
</script>

</body>
</html>
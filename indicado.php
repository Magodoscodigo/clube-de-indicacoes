<?php require 'api/indicado_back.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Club de Indicações - Cadastro de Cliente</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary-color: #64748b;
            --light-gray: #f8fafc;
            --border-color: #e2e8f0;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            display: flex;
            width: 100%;
            max-width: 1200px;
            min-height: 700px;
            background-color: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }
        
        .welcome-section {
            flex: 1.3;
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: white;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        
        .welcome-section::before {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.03)"/></svg>');
            background-size: cover;
        }
        
        .form-section {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
            position: relative;
            z-index: 1;
        }
        
        .logo-icon {
            background-color: rgba(255, 255, 255, 0.2);
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 24px;
        }
        
        .logo-text {
            font-size: 28px;
            font-weight: 700;
        }
        
        .welcome-title {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
            position: relative;
            z-index: 1;
        }
        
        .highlight {
            color: #fbbf24;
        }
        
        .welcome-subtitle {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 40px;
            line-height: 1.6;
            position: relative;
            z-index: 1;
            max-width: 90%;
        }
        
        .benefits {
            list-style: none;
            margin-top: 40px;
            position: relative;
            z-index: 1;
        }
        
        .benefits li {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            font-size: 17px;
            background: rgba(255, 255, 255, 0.1);
            padding: 18px 22px;
            border-radius: 12px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            transition: transform 0.3s ease;
        }
        
        .benefits li:hover {
            transform: translateX(10px);
            background: rgba(255, 255, 255, 0.15);
        }
        
        .benefits i {
            background-color: rgba(255, 255, 255, 0.2);
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 18px;
            font-size: 18px;
        }
        
        .form-header {
            margin-bottom: 40px;
        }
        
        .form-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--text-dark);
        }
        
        .form-subtitle {
            font-size: 16px;
            color: var(--text-light);
            line-height: 1.6;
        }
        
        .referral-badge {
            display: inline-flex;
            align-items: center;
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: white;
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .referral-badge i {
            margin-right: 8px;
        }
        
        .form-group {
            margin-bottom: 28px;
        }
        
        .form-label {
            display: block;
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--text-dark);
        }
        
        .required {
            color: #ef4444;
            margin-left: 4px;
        }
        
        .input-container {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 18px;
            z-index: 1;
        }
        
        .form-control {
            width: 100%;
            padding: 16px 20px 16px 55px;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            color: var(--text-dark);
            background-color: white;
        }
        
        .form-control:hover {
            border-color: #94a3b8;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
        }
        
        .form-control::placeholder {
            color: #94a3b8;
        }
        
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 20px center;
            background-size: 18px;
            padding-right: 60px;
            cursor: pointer;
        }
        
        .submit-button {
            width: 100%;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border: none;
            border-radius: 12px;
            padding: 20px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.25);
        }
        
        .submit-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.35);
        }
        
        .submit-button:active {
            transform: translateY(-1px);
        }
        
        .submit-button i {
            margin-right: 12px;
            font-size: 20px;
        }
        
        .privacy-notice {
            margin-top: 25px;
            font-size: 13px;
            color: var(--text-light);
            text-align: center;
            line-height: 1.5;
        }
        
        .privacy-notice a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }
        
        .privacy-notice a:hover {
            text-decoration: underline;
        }
        
        .trust-badges {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid var(--border-color);
        }
        
        .trust-badge {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        .trust-badge i {
            font-size: 24px;
            color: var(--primary-color);
            margin-bottom: 8px;
        }
        
        .trust-badge span {
            font-size: 12px;
            color: var(--text-light);
            font-weight: 500;
        }
        
        .stats {
            display: flex;
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 15px;
            padding: 25px;
            backdrop-filter: blur(10px);
            position: relative;
            z-index: 1;
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-top: 40px;
        }
        
        .stat-item {
            flex: 1;
            text-align: center;
            padding: 10px;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
        }
        
        .message {
            padding: 18px 22px;
            border-radius: 12px;
            margin-bottom: 30px;
            font-size: 15px;
            display: none;
            position: relative;
            overflow: hidden;
            border-left: 5px solid;
        }
        
        .message.success {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
            border-color: var(--success-color);
            display: block;
        }
        
        .message.warning {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning-color);
            border-color: var(--warning-color);
            display: block;
        }
        
        /* Animações */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .form-section > * {
            animation: fadeInUp 0.6s ease forwards;
            opacity: 0;
        }
        
        .form-section > *:nth-child(1) { animation-delay: 0.1s; }
        .form-section > *:nth-child(2) { animation-delay: 0.2s; }
        .form-section > *:nth-child(3) { animation-delay: 0.3s; }
        .form-section > *:nth-child(4) { animation-delay: 0.4s; }
        .form-section > *:nth-child(5) { animation-delay: 0.5s; }
        .form-section > *:nth-child(6) { animation-delay: 0.6s; }
        .form-section > *:nth-child(7) { animation-delay: 0.7s; }
        
        /* Responsividade */
        @media (max-width: 992px) {
            .container {
                flex-direction: column;
                max-width: 700px;
                min-height: auto;
            }
            
            .welcome-section, .form-section {
                padding: 40px 30px;
            }
            
            .welcome-title {
                font-size: 36px;
            }
            
            .stats {
                margin-top: 30px;
            }
        }
        
        @media (max-width: 576px) {
            .welcome-section, .form-section {
                padding: 30px 20px;
            }
            
            .welcome-title {
                font-size: 28px;
            }
            
            .form-title {
                font-size: 26px;
            }
            
            .benefits li {
                padding: 15px 18px;
                font-size: 15px;
            }
            
            .trust-badges {
                flex-wrap: wrap;
                gap: 15px;
            }
            
            .trust-badge {
                flex: 0 0 calc(50% - 10px);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Seção de boas-vindas -->
        <div class="welcome-section">
            <div class="logo-container">
                <div class="logo-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="logo-text">Club de Indicações</div>
            </div>
            
            <div>
                <h1 class="welcome-title">
                    Você foi <span class="highlight">indicado</span> com sucesso!
                </h1>
                
                <p class="welcome-subtitle">
                    Parabéns! Você recebeu uma indicação exclusiva para nossos serviços. 
                    Complete seu cadastro para ter acesso a condições especiais reservadas 
                    para clientes indicados.
                </p>
                
                <ul class="benefits">
                    <li>
                        <i class="fas fa-gift"></i>
                        <span>Condições especiais para indicados</span>
                    </li>
                    <li>
                        <i class="fas fa-clock"></i>
                        <span>Atendimento prioritário e rápido</span>
                    </li>
                    <li>
                        <i class="fas fa-shield-alt"></i>
                        <span>Garantia de satisfação em todos os serviços</span>
                    </li>
                    <li>
                        <i class="fas fa-headset"></i>
                        <span>Suporte dedicado durante todo o processo</span>
                    </li>
                </ul>
            </div>
            
            <div class="stats">
                <div class="stat-item">
                    <div class="stat-number">+500</div>
                    <div class="stat-label">Clientes Satisfeitos</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Taxa de Sucesso</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24h</div>
                    <div class="stat-label">Resposta Rápida</div>
                </div>
            </div>
        </div>
        
        <!-- Seção do formulário -->
        <div class="form-section">
            <div class="form-header">
                <div class="referral-badge">
                    <i class="fas fa-user-friends"></i> Cliente Indicado
                </div>
                
                <h2 class="form-title">Complete seu Cadastro</h2>
                <p class="form-subtitle">
                    Preencha os dados abaixo para validar sua indicação e iniciar seu atendimento especial.
                    Todos os campos são obrigatórios.
                </p>
            </div>
            
        <!--    <//?php if(!empty($msg)): ?>
                <div class="message <//?php echo strpos(strtolower($msg), 'sucesso') !== false ? 'success' : 'warning'; ?>">
                    <//?= $msg ?>
                </div>
            <//?php endif; ?>-->
            
            <form method="post">
                <div class="form-group">
                    <label for="nome" class="form-label">
                        Seu nome completo <span class="required">*</span>
                    </label>
                    <div class="input-container">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" id="nome" name="nome" class="form-control" 
                               placeholder="Como gostaria de ser chamado?" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">
                        Seu melhor e-mail <span class="required">*</span>
                    </label>
                    <div class="input-container">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" id="email" name="email" class="form-control" 
                               placeholder="exemplo@email.com" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="telefone" class="form-label">
                        Telefone para contato <span class="required">*</span>
                    </label>
                    <div class="input-container">
                        <i class="fas fa-phone input-icon"></i>
                        <input type="tel" id="telefone" name="telefone" class="form-control" 
                               placeholder="(11) 99999-9999" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="servico" class="form-label">
                        Serviço de interesse <span class="required">*</span>
                    </label>
                    <div class="input-container">
                        <i class="fas fa-briefcase input-icon"></i>
                        <select id="servico" name="servico" class="form-control" required>
                            <option value="">Selecione o serviço desejado</option>
                            <?php foreach ($servicos as $s): ?>
                                <option value="<?= $s['id'] ?>">
                                    <?= htmlspecialchars($s['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="servicos_name" id="servicos_name">
<script>
    const selectServico = document.getElementById('servico');
    const servicoNameInput = document.getElementById('servicos_name');

    selectServico.addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        servicoNameInput.value = selectedOption.text;
    });
</script>

                    </div>
                </div>
                
                <button type="submit" class="submit-button">
                    <i class="fas fa-check-circle"></i> Confirmar Indicação
                </button>
                
                <div class="privacy-notice">
                    Ao clicar em "Confirmar Indicação", você concorda com nossos 
                    <a href="#">Termos de Uso</a> e <a href="#">Política de Privacidade</a>. 
                    Seus dados estão seguros conosco.
                </div>
                 <?php if(!empty($msg)): ?>
                <div class="message <?php echo strpos(strtolower($msg), 'sucesso') !== false ? 'success' : 'warning'; ?>">
                    <?= $msg ?>
                </div>
            <?php endif; ?>
            </form>
            
            <div class="trust-badges">
                <div class="trust-badge">
                    <i class="fas fa-lock"></i>
                    <span>Dados Protegidos</span>
                </div>
                <div class="trust-badge">
                    <i class="fas fa-bolt"></i>
                    <span>Resposta em 24h</span>
                </div>
                <div class="trust-badge">
                    <i class="fas fa-handshake"></i>
                    <span>Indicação Válida</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Máscara para telefone
        document.getElementById('telefone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length <= 10) {
                value = value.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
            } else {
                value = value.replace(/(\d{2})(\d{5})(\d{0,4})/, '($1) $2-$3');
            }
            
            e.target.value = value;
        });
        
        // Foco no primeiro campo
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('nome').focus();
            
            // Animar elementos da seção de boas-vindas
            const benefits = document.querySelectorAll('.benefits li');
            benefits.forEach((item, index) => {
                item.style.animationDelay = `${0.2 + index * 0.1}s`;
                item.style.opacity = '0';
                item.style.animation = `fadeInUp 0.5s ease forwards ${0.2 + index * 0.1}s`;
            });
        });
        
        // Validação do formulário
        document.querySelector('form').addEventListener('submit', function(e) {
            const telefone = document.getElementById('telefone').value.replace(/\D/g, '');
            const servico = document.getElementById('servico').value;
            
            if (telefone.length < 10) {
                alert('Por favor, informe um telefone válido com DDD e número.');
                e.preventDefault();
                return false;
            }
            
            if (!servico) {
                alert('Por favor, selecione o serviço de interesse para podermos te atender melhor.');
                e.preventDefault();
                return false;
            }
            
            // Efeito de loading
            const button = document.querySelector('.submit-button');
            const originalText = button.innerHTML;
            
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processando sua indicação...';
            button.disabled = true;
            
            // Permitir que o formulário seja enviado
            return true;
        });
    </script>
</body>
</html>
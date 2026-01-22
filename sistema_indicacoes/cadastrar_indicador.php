<?php require 'api/cadastrar_indicador_back.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Club de Indicações - Cadastro de Indicador</title>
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
            --danger-color: #ef4444;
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
            background-color: #f9fafb;
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            display: flex;
            width: 90%;
            max-width: 1100px;
            
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }
        
        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: white;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .right-panel {
            flex: 1.5;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .logo-icon {
            background-color: rgba(255, 255, 255, 0.2);
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
        }
        
        .logo-text {
            font-size: 24px;
            font-weight: 700;
        }
        
        .panel-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .panel-subtitle {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 30px;
        }
        
        .features {
            list-style: none;
            margin-top: 20px;
        }
        
        .features li {
            display: flex;
            align-items: center;
            margin-bottom: 18px;
            font-size: 15px;
        }
        
        .features i {
            background-color: rgba(255, 255, 255, 0.2);
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 12px;
        }
        
        .form-header {
            margin-bottom: 30px;
        }
        
        .form-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--text-dark);
        }
        
        .form-subtitle {
            font-size: 14px;
            color: var(--text-light);
        }
        
        .avatar-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .avatar-container {
            position: relative;
            width: 120px;
            height: 120px;
            margin-bottom: 15px;
        }
        
        .avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: var(--shadow-md);
            cursor: pointer;
            background-color: #f1f5f9;
        }
        
        .avatar-edit {
            position: absolute;
            bottom: 0;
            right: 0;
            background-color: var(--primary-color);
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: var(--shadow-sm);
        }
        
        .avatar-label {
            font-size: 14px;
            color: var(--text-light);
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group.full-width {
            grid-column: span 2;
        }
        
        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 6px;
            color: var(--text-dark);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 15px;
            transition: border-color 0.2s;
            color: var(--text-dark);
            background-color: white;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .form-control::placeholder {
            color: #94a3b8;
        }
        
        .password-hint {
            font-size: 12px;
            color: var(--text-light);
            margin-top: 5px;
            display: flex;
            align-items: center;
        }
        
        .password-hint i {
            margin-right: 5px;
            color: var(--warning-color);
        }
        
        .payment-section {
            background-color: #f8fafc;
            border-radius: 10px;
            padding: 25px;
            margin-top: 10px;
            margin-bottom: 20px;
            border-left: 4px solid var(--primary-color);
        }
        
        .payment-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text-dark);
            display: flex;
            align-items: center;
        }
        
        .payment-title i {
            margin-right: 10px;
            color: var(--primary-color);
        }
        
        .submit-button {
            width: 100%;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 16px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .submit-button:hover {
            background-color: var(--primary-dark);
        }
        
        .submit-button:active {
            transform: translateY(1px);
        }
        
        .submit-button i {
            margin-right: 10px;
        }
        
        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            margin-top: 25px;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        .back-link i {
            margin-right: 8px;
        }
        
        .message {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 14px;
            display: none;
        }
        
        .message.success {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
            border: 1px solid rgba(16, 185, 129, 0.3);
            display: block;
        }
        
        .message.error {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger-color);
            border: 1px solid rgba(239, 68, 68, 0.3);
            display: block;
        }
        
        .message.warning {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning-color);
            border: 1px solid rgba(245, 158, 11, 0.3);
            display: block;
        }
        
        .stats {
            display: flex;
            margin-top: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 15px;
        }
        
        .stat-item {
            flex: 1;
            text-align: center;
            padding: 10px;
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        
        .stat-label {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.8);
        }
        
        input[type="file"] {
            display: none;
        }
        
        .required {
            color: var(--danger-color);
        }
        
        /* Responsividade */
        @media (max-width: 900px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .form-group.full-width {
                grid-column: span 1;
            }
        }
        
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                max-width: 600px;
            }
            
            .left-panel, .right-panel {
                padding: 40px 30px;
            }
            
            .stats {
                margin-top: 30px;
            }
        }
        
        @media (max-width: 480px) {
            .left-panel, .right-panel {
                padding: 30px 20px;
            }
            
            .payment-section {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Painel esquerdo com informações -->
        <div class="left-panel">
            <div class="logo-container">
                <div class="logo-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="logo-text">Club de Indicações</div>
            </div>
            
            <h1 class="panel-title">Cadastro de Indicador</h1>
            <p class="panel-subtitle">Preencha os dados para cadastrar um novo indicador no sistema</p>
            
            <ul class="features">
                <li><i class="fas fa-check"></i> Cadastro rápido e seguro</li>
                <li><i class="fas fa-check"></i> Dados protegidos e criptografados</li>
                <li><i class="fas fa-check"></i> Informações de pagamento seguras</li>
                <li><i class="fas fa-check"></i> Acesso imediato ao sistema</li>
                <li><i class="fas fa-check"></i> Suporte à comissões por indicações</li>
            </ul>
            
          <!-- <div class="stats">
                <div class="stat-item">
                    <div class="stat-number">16</div>
                    <div class="stat-label">Projetos</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">16</div>
                    <div class="stat-label">Fechados</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">0</div>
                    <div class="stat-label">Abertos</div>
                </div>
            </div>-->
          </div>
        
        <!-- Painel direito com formulário de cadastro -->
        <div class="right-panel">
            <div class="form-header">
                <h2 class="form-title">Novo Indicador</h2>
                <p class="form-subtitle">Preencha todos os campos obrigatórios para completar o cadastro</p>
            </div>
            
            <?php if(!empty($msg)): ?>
                <div class="message <?php echo strpos(strtolower($msg), 'sucesso') !== false ? 'success' : (strpos(strtolower($msg), 'erro') !== false ? 'error' : 'warning'); ?>">
                    <?= $msg ?>
                </div>
            <?php endif; ?>
            
            <!-- Upload de foto -->
            <div class="avatar-section">
                <div class="avatar-container">
                    <img src="uploads/default.png" id="preview" class="avatar">
                    <div class="avatar-edit" onclick="document.getElementById('fotoInput').click()">
                        <i class="fas fa-camera"></i>
                    </div>
                </div>
                <span class="avatar-label">Clique na imagem para adicionar uma foto</span>
            </div>
            
            <form method="post" enctype="multipart/form-data" onsubmit="return confirmarPagamento()">
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="nome" class="form-label">Nome  <span class="required">*</span></label>
                        <input type="text" id="nome" name="nome" class="form-control" placeholder="Digite seu nome" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">E-mail <span class="required">*</span></label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="exemplo@email.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="senha" class="form-label">Senha <span class="required">*</span></label>
                        <input 
                            type="password" 
                            id="senha" 
                            name="senha"
                            class="form-control"
                            placeholder="Crie uma senha segura"
                            pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}"
                            required
                        >
                        <div class="password-hint">
                            <i class="fas fa-info-circle"></i> Mínimo 8 caracteres com letras maiúsculas, minúsculas, números e símbolos
                        </div>
                    </div>
                </div>
                
                <input type="file" name="foto" id="fotoInput" accept="image/*" onchange="previewFoto(event)">
                
                <!-- Seção de dados bancários -->
                <div class="payment-section">
                    <div class="payment-title">
                        <i class="fas fa-university"></i> Dados Bancários para Pagamento
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="banco" class="form-label">Banco <span class="required">*</span></label>
                            <input type="text" id="banco" name="banco" class="form-control" placeholder="Nome do banco" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="agencia" class="form-label">Agência <span class="required">*</span></label>
                            <input type="text" id="agencia" name="agencia" class="form-control" placeholder="Número da agência" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="conta" class="form-label">Conta <span class="required">*</span></label>
                            <input type="text" id="conta" name="conta" class="form-control" placeholder="Número da conta" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="pix" class="form-label">Chave PIX <span class="required">*</span></label>
                            <input type="text" id="pix" name="pix" class="form-control" placeholder="Chave PIX (CPF, e-mail, telefone)" required>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="submit-button">
                    <i class="fas fa-user-plus"></i> Cadastrar Indicador
                </button>
            </form>
            
            <a href="index.html" class="back-link">
                <i class="fas fa-arrow-left"></i> Voltar ao início
            </a>
        </div>
    </div>

    <script>
        // Preview da foto de perfil
        function previewFoto(e){
            const img = document.getElementById('preview');
            const file = e.target.files[0];
            if(file){
                img.src = URL.createObjectURL(file);
            }
        }
        
        // Confirmação dos dados bancários
        function confirmarPagamento(){
            const banco   = document.querySelector('[name="banco"]').value;
            const agencia = document.querySelector('[name="agencia"]').value;
            const conta   = document.querySelector('[name="conta"]').value;
            const pix     = document.querySelector('[name="pix"]').value;

            const texto = `
Confirme os dados de pagamento:

📊 Banco: ${banco || '-'}
🏦 Agência: ${agencia || '-'}
💳 Conta: ${conta || '-'}
🔑 PIX: ${pix || '-'}

Se estiver correto, clique em OK para finalizar o cadastro.
            `;

            return confirm(texto);
        }
        
        // Foco no primeiro campo ao carregar a página
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('nome').focus();
        });
    </script>
</body>
</html>
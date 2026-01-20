<?php 
// Adicionar no início para evitar erro de memória
ini_set('memory_limit', '512M');
require '../../api/fechar_back.php'; 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fechar Projeto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .container {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 5px;
        }
        .info-box {
            background: white;
            padding: 15px;
            margin-bottom: 20px;
            border-left: 4px solid #007bff;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
        }
        button {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        button:hover {
            background: #218838;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Fechar Projeto</h1>
        <p class="subtitle">Finalize o projeto informando o valor final</p>

        <?php if (isset($erro)): ?>
            <div class="error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <div class="info-box">
            <p><strong>Projeto:</strong> <?= htmlspecialchars($projeto['nome']) ?></p>
            <p><strong>Cliente:</strong> <?= htmlspecialchars($projeto['email']) ?></p>
            <p><strong>Status atual:</strong> <?= htmlspecialchars($projeto['status']) ?></p>
            <?php if ($projeto['servico_nome']): ?>
                <p><strong>Serviço:</strong> <?= htmlspecialchars($projeto['servico_nome']) ?></p>
            <?php endif; ?>
            <?php if ($projeto['porcentagem']): ?>
                <p><strong>Comissão:</strong> <?= htmlspecialchars($projeto['porcentagem']) ?>%</p>
            <?php endif; ?>
        </div>

        <form method="post">
            <div class="field">
                <label for="valor"><strong>Valor do Projeto (R$)</strong></label>
                <input 
                    type="number" 
                    id="valor" 
                    name="valor" 
                    step="0.01" 
                    placeholder="Ex: 1200.00" 
                    required
                    value="<?= isset($_POST['valor']) ? htmlspecialchars($_POST['valor']) : '' ?>"
                >
            </div>

            <!-- BOTÃO CORRETO COM name="fechar" -->
            <button type="submit" name="fechar">
                Fechar Projeto
            </button>
        </form>
        
        <?php if (isset($comissao)): ?>
            <div style="margin-top: 20px; padding: 15px; background: #d4edda; border-radius: 5px;">
                <p><strong>Comissão calculada:</strong> R$ <?= number_format($comissao, 2, ',', '.') ?></p>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
    // Validação básica no cliente
    document.querySelector('form').addEventListener('submit', function(e) {
        const valor = document.getElementById('valor').value;
        if (!valor || parseFloat(valor) <= 0) {
            e.preventDefault();
            alert('Por favor, insira um valor válido maior que zero.');
            return false;
        }
        
        if (!confirm('Tem certeza que deseja fechar este projeto?\n\nEsta ação não pode ser desfeita.')) {
            e.preventDefault();
            return false;
        }
        
        // Mostrar loading
        const btn = this.querySelector('button[type="submit"]');
        btn.innerHTML = 'Processando...';
        btn.disabled = true;
    });
    </script>
</body>
</html>
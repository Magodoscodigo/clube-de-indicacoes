<?php
$html = <<<HTML



HTML;

require __DIR__ . '/config.php';


$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome  = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senhaOriginal = $_POST['senha'];

    $banco   = $_POST['banco'];
    $agencia = $_POST['agencia'];
    $conta   = $_POST['conta'];
    $pix     = $_POST['pix'];

    // ✅ 1. Valida email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "Informe um email válido.";

    // ✅ 2. Valida senha forte
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $senhaOriginal)) {
        $msg = "A senha deve ter no mínimo 8 caracteres, letra maiúscula, minúscula, número e caractere especial.";

    } else {

        // ✅ 3. Verifica email duplicado
        $check = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $msg = "Este email já está cadastrado.";
        } else {

            // ✅ 4. Upload da foto
            $foto = null;
            if (!empty($_FILES['foto']['name'])) {
                $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
                $foto = uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $foto);
            }

            // ✅ 5. Cria hash da senha
            $senha = password_hash($senhaOriginal, PASSWORD_DEFAULT);

            // ✅ 6. Insert
            $stmt = $pdo->prepare("
                INSERT INTO usuarios 
                (nome, email, senha, tipo, aprovado, foto, banco, agencia, conta, pix)
                VALUES (?, ?, ?, 'indicador', 0, ?, ?, ?, ?, ?)
            ");

            if ($stmt->execute([
                $nome,
                $email,
                $senha,
                $foto,
                $banco,
                $agencia,
                $conta,
                $pix
            ])) {
                 require __DIR__ . '/../email/MailService.php';

                $usuario = [
                'nome'  => $nome,
                'email' => $email
         ];

    MailService::novoUsuario($usuario);

    $msg = "Cadastro enviado com sucesso! Aguarde aprovação, Você recebera uma notificação por email.";
    echo $html;
                
            } else {
                $msg = "Erro ao realizar cadastro.";
            }
        }
    }
}
?>

<?php
// logout.php
session_start();

// Registrar log de logout (opcional)
if(isset($_SESSION['id'])){
    // Você pode registrar em um arquivo ou banco de dados
    error_log("Usuário ID " . $_SESSION['id'] . " fez logout em " . date('Y-m-d H:i:s'));
}

// Destruir a sessão completamente
session_unset();    // Remove todas as variáveis de sessão
session_destroy();  // Destrói a sessão

// Invalida o cookie de sessão
if(isset($_COOKIE[session_name()])){
    setcookie(session_name(), '', time()-3600, '/');
}

// Redirecionar com mensagem de sucesso via GET
header("Location: login.php?msg=logout_success");
exit;
?>
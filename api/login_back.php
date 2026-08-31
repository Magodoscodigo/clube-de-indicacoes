<?php

require __DIR__ . '/config.php';


$msg = '';

if($_POST){
  $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email=?");
  $stmt->execute([$_POST['email']]);
  $u = $stmt->fetch();

  if($u && password_verify($_POST['senha'],$u['senha'])){

    if($u['tipo'] == 'indicador' && $u['aprovado'] == 0){
      $msg = "Seu cadastro ainda não foi aprovado.";
    } else {

      $_SESSION['id']   = $u['id'];
      $_SESSION['tipo'] = $u['tipo'];

      header("Location: ".$u['tipo']."/dashboard.php");
      exit;
    }

  } else {
    $msg = "Email ou senha inválidos.";
  }
}
?>
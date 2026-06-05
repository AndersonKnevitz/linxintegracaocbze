<?php
session_start();
$error='';
if($_SERVER['REQUEST_METHOD']=='POST'){
 if($_POST['user']=='suporte' && $_POST['pass']=='1'){
   $_SESSION['admin']=true; header('Location: admin.php'); exit;
 }
 $error='Credenciais inválidas';
}
?><!DOCTYPE html><html><head><link rel="stylesheet" href="assets/css/style.css"></head>
<body><div class="login-box"><form method="post">
<h2>Login</h2><input name="user" placeholder="Usuário">
<input type="password" name="pass" placeholder="Senha">
<button class="btn">Entrar</button><p><?= $error ?></p></form></div></body></html>
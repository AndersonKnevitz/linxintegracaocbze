<?php require 'config/database.php';
if(empty($_SESSION['admin'])){header('Location: login.php');exit;}
if(isset($_POST['add'])){
$stmt=$pdo->prepare("INSERT INTO products(cbz_code,description,ean) VALUES(?,?,?)");
$stmt->execute([$_POST['cbz'],$_POST['description'],$_POST['ean']]);
}
if(isset($_GET['del'])){
$pdo->prepare("DELETE FROM products WHERE id=?")->execute([$_GET['del']]);
}
$products=$pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?><!DOCTYPE html><html><head><link rel="stylesheet" href="assets/css/style.css"></head>
<body><header><h1>Painel Administrativo</h1><a class="btn" href="logout.php">Logout</a></header>
<div class="container">
<form method="post" class="card">
<h3>Cadastrar Produto</h3>
<input name="cbz" placeholder="Código CBZ" required>
<input name="description" placeholder="Descrição" required>
<input name="ean" placeholder="EAN" required>
<button name="add" class="btn">Salvar</button>
</form>
<table><tr><th>CBZ</th><th>Descrição</th><th>EAN</th><th>Ação</th></tr>
<?php foreach($products as $p): ?>
<tr><td><?=$p['cbz_code']?></td><td><?=$p['description']?></td><td><?=$p['ean']?></td><td><a href="?del=<?=$p['id']?>">Excluir</a></td></tr>
<?php endforeach; ?></table></div></body></html>
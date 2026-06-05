<?php require 'config/database.php';
$products=$pdo->query("SELECT * FROM products ORDER BY description")->fetchAll(PDO::FETCH_ASSOC); ?>
<!DOCTYPE html><html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Consulta de Produtos CBZ</title>
<link rel="stylesheet" href="assets/css/style.css">
</head><body>
<header><h1>Consulta de Produtos CBZ</h1><a class="btn" href="login.php">Administração</a></header>
<div class="container">
<input id="search" placeholder="Pesquisar por Código CBZ, Descrição ou EAN...">
<table id="productsTable">
<thead><tr><th>Código CBZ</th><th>Descrição</th><th>EAN</th></tr></thead>
<tbody>
<?php foreach($products as $p): ?>
<tr><td><?=htmlspecialchars($p['cbz_code'])?></td><td><?=htmlspecialchars($p['description'])?></td><td><?=htmlspecialchars($p['ean'])?></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<script src="assets/js/script.js"></script>
</body></html>
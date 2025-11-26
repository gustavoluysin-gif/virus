<?php
session_start();

// Inicializa posts de exemplo
if (!isset($_SESSION['posts'])) {
    $_SESSION['posts'] = [
        ["autor" => "Luna", "msg" => "Bem-vindo à NeoSphere ✨"],
        ["autor" => "Orion", "msg" => "RGB em tudo 🚀"]
    ];
}

$posts = $_SESSION['posts'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>NeoSphere — Rede Social Escura</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container rgb-border">
    <h1>NeoSphere</h1>

    <form action="processa.php" method="post">
      <input type="text" name="autor" placeholder="Seu nome" required>
      <textarea name="msg" placeholder="O que está pensando?" required></textarea>
      <button type="submit">Postar</button>
    </form>

    <div class="posts">
      <?php foreach ($posts as $p): ?>
        <div class="post rgb-border">
          <strong><?= htmlspecialchars($p["autor"]) ?></strong><br>
          <?= htmlspecialchars($p["msg"]) ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>

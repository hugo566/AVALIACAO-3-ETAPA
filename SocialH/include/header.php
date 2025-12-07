<?php
if(session_status() == PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>SocialH</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container">
    <a href="feed.php" class="logo">SocialH</a>
    <div class="search">
      <form action="pesquisa.php" method="get">
        <input type="search" name="q" placeholder="Pesquisar usuários...">
      </form>
    </div>
    <nav class="topnav">
      <?php if(isset($_SESSION['user_id'])): ?>
        <a href="feed.php">Feed</a>
        <a href="perfil.php">Ver Perfil</a>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="index.php">Entrar</a>
        <a href="cadastro.php">Cadastrar</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
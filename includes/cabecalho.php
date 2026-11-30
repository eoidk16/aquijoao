<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Agenda de Contatos</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<header class="topo">
    <div class="container">
        <h1>📒 Agenda de Contatos</h1>
        <nav>
            <a href="index.php">Listar</a>
            <a href="criar.php" class="btn">+ Novo contato</a>
        </nav>
    </div>
</header>
<main class="container">
<?php if (!empty($_SESSION['msg'])): ?>
    <div class="alerta <?= $_SESSION['msg']['tipo'] ?>"><?= htmlspecialchars($_SESSION['msg']['texto']) ?></div>
    <?php unset($_SESSION['msg']); ?>
<?php endif; ?>

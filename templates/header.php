<?php

//header.php: A parte de cima do site 

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> 📁 Tarefas 2026</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<!-- essa e a barra de navegacao escura que fica no topo da página -->

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <!-- o BASE_URL garante que o link sempre volte para a págna inicial -->
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>index.php"> 📁 Tarefas 2026</a>
    </div>
</nav>
    <!-- container principal onde o conteúdo de cada página vai aparecer -->

    <div class="container">
    <!-- Aqui acontee a magia da mensageiro (FLASH) -->
    <!-- O php vai na memória e pergunta "tem algum recado guardado? -->
    
    <?php $mensagem = flash_get(); ?>
    
    <!-- se existir uma mensagem, ele desenha esse aviso verde do Bootstrap -->
    <?php if ($mensagem): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <!-- a vacina e() protege o texto antes de mostrar na tela -->
            <?= e($mensagem) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    <?php endif; ?>

<!-- se não tiver mensagem, o php não desenha nada e segue normal -->

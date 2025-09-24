<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'MuscleTrack - Sistema de Gestão de Treinos'; ?></title>
    
    <!-- Fontes do Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
    <!-- CSS Principal -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/muscletrak_logo.png">
</head>
<body class="<?php echo $body_class ?? ''; ?>">
    
    <?php if (!isset($hide_header) || !$hide_header): ?>
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="assets/muscletrak_logo.png" alt="MuscleTrack Logo" class="logo-img">
                    <span class="logo-text">MuscleTrack</span>
                </div>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                <div class="user-menu">
                    <span class="user-name">Olá, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Usuário'); ?></span>
                    <a href="logout.php" class="logout-btn">Sair</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <?php endif; ?>
    
    <main class="main-content"><?php


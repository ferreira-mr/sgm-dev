<?php
/**
 * Header padrão para todas as páginas
 */
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'SGM - Sistema de Gestão'; ?></title>
    <link rel="stylesheet" href="/sgm-dev/assets/css/styles.css">
    <!-- Font Awesome para ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <a class="navbar-brand" href="/sgm-dev">SGM</a>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="/sgm-dev/views/colaboradores">Colaboradores</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <?php if (isset($pageTitle) && $pageTitle !== "Bem-vindo"): ?>
            <h2 class="mb-4"><?php echo $pageTitle; ?></h2>
        <?php endif; ?>
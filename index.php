<?php
$pageTitle = "Bem-vindo";
require_once __DIR__ . '/views/layouts/header.php';
?>

<div class="page-wrapper">
    <div class="d-flex align-items-center justify-content-center flex-grow-1">
        <div class="text-center">
            <h1 class="display-5 fw-bold mb-4">Bem-vindo ao Sistema de Gestão de Manutenção</h1>
            <div class="col-lg-6 mx-auto">
                <p class="lead mb-4">
                    Sistema para gerenciamento de Ordens de Serviços.
                </p>
                <div class="mt-4">
                    <a href="/sgm-dev/views/colaboradores" class="btn btn-primary">
                        <i class="fas fa-users"></i> Acessar Sistema
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/views/layouts/footer.php'; ?>
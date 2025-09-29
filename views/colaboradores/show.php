<?php
$pageTitle = "Detalhes do Colaborador";
require_once __DIR__ . '/../layouts/header.php';
?>

        <p>Implemente a leitura do colaborador por ID (GET) nesta página. Exemplo estático abaixo:</p>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Ana Silva</h5>
                <p class="card-text"><strong>ID:</strong> 1</p>
                <p class="card-text"><strong>NIF:</strong> 123456789</p>
                <p class="card-text"><strong>Email:</strong> ana.silva@example.com</p>
            </div>
        </div>

        <a href="index.php" class="btn btn-primary mt-3">Voltar para a Lista</a>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
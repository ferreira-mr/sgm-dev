<?php
// Página autônoma de exibição de detalhes
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Colaborador.php';

$database = new Database();
$db = $database->getConnection();
$colaborador = new Colaborador($db);

if (isset($_GET['id'])) {
    $colaborador->id = $_GET['id'];
    $colaborador->readOne();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Colaborador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Detalhes do Colaborador</h2>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><?php echo $colaborador->nome; ?></h5>
                <p class="card-text"><strong>ID:</strong> <?php echo $colaborador->id; ?></p>
                <p class="card-text"><strong>NIF:</strong> <?php echo $colaborador->nif; ?></p>
                <p class="card-text"><strong>Email:</strong> <?php echo $colaborador->email; ?></p>
            </div>
        </div>

        <a href="index.php" class="btn btn-primary mt-3">Voltar para a Lista</a>
    </div>
</body>
</html>
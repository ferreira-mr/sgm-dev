<?php
// Página autônoma de criação (didática, sem validações)
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Colaborador.php';

$database = new Database();
$db = $database->getConnection();
$colaborador = new Colaborador($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $colaborador->nome = $_POST['nome'] ?? '';
    $colaborador->nif = $_POST['nif'] ?? '';
    $colaborador->email = $_POST['email'] ?? '';
    $colaborador->senha = $_POST['senha'] ?? '';

    if ($colaborador->create()) {
        header('Location: index.php?status=success');
        exit;
    } else {
        header('Location: index.php?status=error');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Colaborador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Adicionar Novo Colaborador</h2>

        <form action="create.php" method="POST">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" class="form-control" id="nome" name="nome">
            </div>
            <div class="mb-3">
                <label for="nif" class="form-label">NIF</label>
                <input type="text" class="form-control" id="nif" name="nif">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email">
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label">Senha</label>
                <input type="password" class="form-control" id="senha" name="senha">
            </div>
            <button type="submit" class="btn btn-success">Salvar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</body>
</html>
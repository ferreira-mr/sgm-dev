<?php
// Página autônoma de edição (didática)
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Colaborador.php';

$database = new Database();
$db = $database->getConnection();
$colaborador = new Colaborador($db);

// Carrega dados se for GET com id
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $colaborador->id = $_GET['id'];
    $colaborador->readOne();
}

// Processa atualização
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $colaborador->id = $_POST['id'] ?? '';
    $colaborador->nome = $_POST['nome'] ?? '';
    $colaborador->nif = $_POST['nif'] ?? '';
    $colaborador->email = $_POST['email'] ?? '';
    $colaborador->senha = $_POST['senha'] ?? '';

    if ($colaborador->update()) {
        header('Location: index.php?status=updated');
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
    <title>Editar Colaborador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Editar Colaborador</h2>

        <form action="edit.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $colaborador->id; ?>">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" class="form-control" id="nome" name="nome" value="<?php echo $colaborador->nome; ?>">
            </div>
            <div class="mb-3">
                <label for="nif" class="form-label">NIF</label>
                <input type="text" class="form-control" id="nif" name="nif" value="<?php echo $colaborador->nif; ?>">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo $colaborador->email; ?>">
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label">Nova Senha</label>
                <input type="password" class="form-control" id="senha" name="senha">
                <small class="form-text text-muted">Deixe em branco para não alterar a senha.</small>
            </div>
            <button type="submit" class="btn btn-success">Atualizar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</body>
</html>
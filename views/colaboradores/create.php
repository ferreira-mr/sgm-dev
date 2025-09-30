<?php
$pageTitle = "Adicionar Novo Colaborador";
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../controllers/ColaboradorController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $nif = $_POST['nif'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $controller = new ColaboradorController($conexao);
    
    if ($controller->criar($nome, $nif, $email, $senha)) {
        header("Location: index.php");
        exit();
    } else {
        $erro = "Erro ao criar colaborador.";
    }
}
?>
        <form action="create.php" method="POST">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" class="form-control" id="nome" name="nome" required>
            </div>
            <div class="mb-3">
                <label for="nif" class="form-label">NIF</label>
                <input type="text" class="form-control" id="nif" name="nif" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label">Senha</label>
                <input type="password" class="form-control" id="senha" name="senha" required>
            </div>
            <button type="submit" class="btn btn-success">Salvar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
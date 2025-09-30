<?php
$pageTitle = "Editar Colaborador";
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../controllers/ColaboradorController.php';

$controller = new ColaboradorController($conexao);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $nome = $_POST['nome'] ?? '';
    $nif = $_POST['nif'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if ($controller->atualizar($id, $nome, $nif, $email, $senha)) {
        header("Location: index.php");
        exit();
    } else {
        $erro = "Erro ao atualizar colaborador.";
    }
}

$id = $_GET['id'] ?? '';
$colaborador = $controller->buscar($id);

if (!$colaborador) {
    header("Location: index.php");
    exit();
}
        ?>

        <form action="edit.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $colaborador['id']; ?>">
            
            <div class="mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" class="form-control" id="nome" name="nome" value="<?php echo $colaborador['nome']; ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="nif" class="form-label">NIF</label>
                <input type="text" class="form-control" id="nif" name="nif" value="<?php echo $colaborador['nif']; ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo $colaborador['email']; ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="senha" class="form-label">Nova Senha</label>
                <input type="password" class="form-control" id="senha" name="senha">
                <small class="form-text">Deixe em branco para não alterar a senha.</small>
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-success">Atualizar</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
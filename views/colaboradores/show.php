<?php
$pageTitle = "Detalhes do Colaborador";
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../controllers/ColaboradorController.php';

$controller = new ColaboradorController($conexao);

// Obtém o ID do colaborador da URL
$id = $_GET['id'] ?? '';

// Busca o colaborador no banco
$colaborador = $controller->buscar($id);

// Se não encontrar o colaborador, redireciona para a lista
if (!$colaborador) {
    header("Location: index.php");
    exit();
}
?>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($colaborador['nome']); ?></h5>
                <p class="card-text"><strong>ID:</strong> <?php echo htmlspecialchars($colaborador['id']); ?></p>
                <p class="card-text"><strong>NIF:</strong> <?php echo htmlspecialchars($colaborador['nif']); ?></p>
                <p class="card-text"><strong>Email:</strong> <?php echo htmlspecialchars($colaborador['email']); ?></p>
                <p class="card-text"><strong>Data de Criação:</strong> <?php echo htmlspecialchars($colaborador['criado_em']); ?></p>
            </div>
        </div>

        <div class="mt-3">
            <a href="edit.php?id=<?php echo htmlspecialchars($colaborador['id']); ?>" class="btn btn-warning">
                <i class="fas fa-edit"></i> Editar
            </a>
            <a href="delete.php?id=<?php echo htmlspecialchars($colaborador['id']); ?>" class="btn btn-danger">
                <i class="fas fa-trash"></i> Excluir
            </a>
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Voltar para a Lista
            </a>
        </div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
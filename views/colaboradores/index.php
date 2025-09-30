<?php
$pageTitle = "Lista de Colaboradores";
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../controllers/ColaboradorController.php';

$controller = new ColaboradorController($conexao);

$colaboradores = $controller->listar();
?>

        <a href="create.php" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Adicionar Colaborador
        </a>

        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>NIF</th>
                    <th>Email</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($colaboradores)): ?>
                    <tr>
                        <td colspan="5" class="text-center">Nenhum colaborador cadastrado.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($colaboradores as $colaborador): ?>
                        <tr>
                            <td><?php echo $colaborador['id']; ?></td>
                            <td><?php echo $colaborador['nome']; ?></td>
                            <td><?php echo $colaborador['nif']; ?></td>
                            <td><?php echo $colaborador['email']; ?></td>
                            <td class="actions">
                                <a href="show.php?id=<?php echo $colaborador['id']; ?>" 
                                   class="btn btn-info btn-sm" 
                                   title="Visualizar">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="edit.php?id=<?php echo $colaborador['id']; ?>" 
                                   class="btn btn-warning btn-sm" 
                                   title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete.php?id=<?php echo $colaborador['id']; ?>" 
                                   class="btn btn-danger btn-sm confirm-delete" 
                                   title="Deletar">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
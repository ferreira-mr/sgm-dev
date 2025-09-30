<?php
$pageTitle = "Lista de Colaboradores";
require_once __DIR__ . '/../layouts/header.php';

// Array de colaboradores para exemplo
$colaboradores = [
    [
        'id' => 1,
        'nome' => 'Ana Silva',
        'nif' => '123456789',
        'email' => 'ana.silva@example.com'
    ],
    [
        'id' => 2,
        'nome' => 'Bruno Costa',
        'nif' => '987654321',
        'email' => 'bruno.costa@example.com'
    ],
    [
        'id' => 3,
        'nome' => 'Carla Lima',
        'nif' => '111222333',
        'email' => 'carla.lima@example.com'
    ]
];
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
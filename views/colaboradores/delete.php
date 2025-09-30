<?php
$pageTitle = "Confirmar Exclusão de Colaborador";
require_once __DIR__ . '/../layouts/header.php';

// Aqui você irá buscar os dados do colaborador pelo ID
$colaborador = [
    'id' => 1,
    'nome' => 'Ana Silva',
    'nif' => '123456789',
    'email' => 'ana.silva@example.com'
];
?>

<div class="card">
    <div class="card-body">
        <h5 class="card-title text-danger">
            <i class="fas fa-exclamation-triangle"></i> 
            Tem certeza que deseja remover este colaborador?
        </h5>

        <div class="mt-4">
            <table class="table">
                <tr>
                    <th width="100">ID:</th>
                    <td><?php echo $colaborador['id']; ?></td>
                </tr>
                <tr>
                    <th>Nome:</th>
                    <td><?php echo $colaborador['nome']; ?></td>
                </tr>
                <tr>
                    <th>NIF:</th>
                    <td><?php echo $colaborador['nif']; ?></td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td><?php echo $colaborador['email']; ?></td>
                </tr>
            </table>
        </div>

        <div class="button-group">
            <form action="delete.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $colaborador['id']; ?>">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Excluir
                </button>
            </form>
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancelar
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
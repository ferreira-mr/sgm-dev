<?php
// Página autônoma: lista de colaboradores (didática, sem validações)
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Colaborador.php';

$database = new Database();
$db = $database->getConnection();
$colaborador = new Colaborador($db);
$stmt = $colaborador->read();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Colaboradores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Lista de Colaboradores</h2>

        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'success'): ?>
                <div class="alert alert-success">Colaborador criado com sucesso!</div>
            <?php elseif ($_GET['status'] == 'updated'): ?>
                <div class="alert alert-success">Colaborador atualizado com sucesso!</div>
            <?php elseif ($_GET['status'] == 'deleted'): ?>
                <div class="alert alert-success">Colaborador deletado com sucesso!</div>
            <?php elseif ($_GET['status'] == 'error'): ?>
                <div class="alert alert-danger">Ocorreu um erro ao processar a sua requisição.</div>
            <?php endif; ?>
        <?php endif; ?>

        <a href="create.php" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Adicionar Colaborador
        </a>

        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>NIF</th>
                    <th>Email</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['nome']; ?></td>
                    <td><?php echo $row['nif']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td>
                        <a href="show.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm" title="Visualizar">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm" title="Editar">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja deletar este colaborador?');" title="Deletar">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
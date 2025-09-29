<h2 class="mb-4">Lista de Colaboradores</h2>

<?php
if (isset($_GET['status'])) {
    $status = $_GET['status'];
    if ($status == 'success') {
        echo '<div class="alert alert-success">Colaborador criado com sucesso!</div>';
    } elseif ($status == 'updated') {
        echo '<div class="alert alert-success">Colaborador atualizado com sucesso!</div>';
    } elseif ($status == 'deleted') {
        echo '<div class="alert alert-success">Colaborador deletado com sucesso!</div>';
    } elseif ($status == 'error') {
        echo '<div class="alert alert-danger">Ocorreu um erro ao processar a sua requisição.</div>';
    }
}
?>

<a href="index.php?controller=colaborador&action=create" class="btn btn-primary mb-3">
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
                <a href="index.php?controller=colaborador&action=show&id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm" title="Visualizar">
                    <i class="fas fa-eye"></i>
                </a>
                <a href="index.php?controller=colaborador&action=edit&id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm" title="Editar">
                    <i class="fas fa-edit"></i>
                </a>
                <a href="index.php?controller=colaborador&action=delete&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja deletar este colaborador?');" title="Deletar">
                    <i class="fas fa-trash"></i>
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
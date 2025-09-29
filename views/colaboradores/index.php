<?php
$pageTitle = "Lista de Colaboradores";
require_once __DIR__ . '/../layouts/header.php';
?>

        <p>Esta versão foi simplificada para os alunos implementarem a lógica PHP. A tabela abaixo contém alguns registros de exemplo estáticos.</p>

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
                <tr>
                    <td>1</td>
                    <td>Ana Silva</td>
                    <td>123456789</td>
                    <td>ana.silva@example.com</td>
                    <td>
                        <a href="show.php" class="btn btn-info btn-sm" title="Visualizar"><i class="fas fa-eye"></i></a>
                        <a href="edit.php" class="btn btn-warning btn-sm" title="Editar"><i class="fas fa-edit"></i></a>
                        <a href="delete.php" class="btn btn-danger btn-sm" title="Deletar"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Bruno Costa</td>
                    <td>987654321</td>
                    <td>bruno.costa@example.com</td>
                    <td>
                        <a href="show.php" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                        <a href="edit.php" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                        <a href="delete.php" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Carla Lima</td>
                    <td>111222333</td>
                    <td>carla.lima@example.com</td>
                    <td>
                        <a href="show.php" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                        <a href="edit.php" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                        <a href="delete.php" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
            </tbody>
        </table>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
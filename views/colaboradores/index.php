<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Colaboradores (estática)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Lista de Colaboradores (versão estática)</h2>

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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
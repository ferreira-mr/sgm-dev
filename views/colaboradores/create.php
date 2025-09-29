<h2 class="mb-4">Adicionar Novo Colaborador</h2>

<form action="index.php?controller=colaborador&action=store" method="POST">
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
    <a href="index.php?action=index" class="btn btn-secondary">Cancelar</a>
</form>
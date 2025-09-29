<h2 class="mb-4">Editar Colaborador</h2>

<form action="index.php?controller=colaborador&action=update" method="POST">
    <input type="hidden" name="id" value="<?php echo $this->colaborador->id; ?>">
    <div class="mb-3">
        <label for="nome" class="form-label">Nome</label>
        <input type="text" class="form-control" id="nome" name="nome" value="<?php echo $this->colaborador->nome; ?>" required>
    </div>
    <div class="mb-3">
        <label for="nif" class="form-label">NIF</label>
        <input type="text" class="form-control" id="nif" name="nif" value="<?php echo $this->colaborador->nif; ?>" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="<?php echo $this->colaborador->email; ?>" required>
    </div>
    <div class="mb-3">
        <label for="senha" class="form-label">Nova Senha</label>
        <input type="password" class="form-control" id="senha" name="senha">
        <small class="form-text text-muted">Deixe em branco para não alterar a senha.</small>
    </div>
    <button type="submit" class="btn btn-success">Atualizar</button>
    <a href="index.php?action=index" class="btn btn-secondary">Cancelar</a>
</form>
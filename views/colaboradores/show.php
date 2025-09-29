<h2 class="mb-4">Detalhes do Colaborador</h2>

<div class="card">
    <div class="card-body">
        <h5 class="card-title"><?php echo $this->colaborador->nome; ?></h5>
        <p class="card-text"><strong>ID:</strong> <?php echo $this->colaborador->id; ?></p>
        <p class="card-text"><strong>NIF:</strong> <?php echo $this->colaborador->nif; ?></p>
        <p class="card-text"><strong>Email:</strong> <?php echo $this->colaborador->email; ?></p>
    </div>
</div>

<a href="index.php?action=index" class="btn btn-primary mt-3">Voltar para a Lista</a>
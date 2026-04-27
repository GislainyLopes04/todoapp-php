<?php include 'header.php'; ?>

<div class="container" style="max-width: 600px;">
    <div class="card card-custom p-4 mb-4">
        <form method="POST" class="d-flex gap-2">
            <input class="form-control border-0 bg-light py-2" 
                   type="text" 
                   name="titulo" 
                   placeholder="O que você vai realizar hoje?" 
                   required>
            <button class="btn btn-primary btn-add" type="submit" name="acao" value="cadastrar">
                Criar
            </button>
        </form>
    </div>

    <div class="card card-custom overflow-hidden">
        <ul class="list-group list-group-flush">
            <?php if (empty($tarefas)): ?>
                <li class="list-group-item text-center py-5 text-muted">
                    <p class="mb-0">Sem tarefas!</p>
                </li>
            <?php else: ?>
                <?php foreach ($tarefas as $t): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3 task-item">
                        <div>
                            <span class="fw-medium"><?= htmlspecialchars($t['titulo']) ?></span>
                            <span class="badge rounded-pill bg-light text-primary ms-2 border">
                                <?= $t['status'] ?>
                            </span>
                        </div>
                        <a class="btn btn-sm btn-outline-danger border-0" 
                           href="?excluir=<?= $t['id'] ?>" 
                           title="Remover tarefa">
                           Remover
                        </a>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</div>  

<?php include 'footer.php'; ?>
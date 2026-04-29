<?php
require_once 'layout.php';

// Verificar sessão
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'conexao.php';

// Buscar tarefas do usuário logado
$stmt = $pdo->prepare("SELECT * FROM tarefas ORDER BY id DESC");
$stmt->execute([]);
$tarefas = $stmt->fetchAll();

renderHeader('Minhas Tarefas');
?>

<div class="main-container fade-in">
    <div class="page-header">
        <h1 class="page-title">
            <i class="bi bi-list-check"></i> Minhas Tarefas
        </h1>
        <a href="nova.php" class="btn btn-primary-custom">
            <i class="bi bi-plus-lg"></i> Nova Tarefa
        </a>
    </div>

    <div class="card-glass">
        <?php if (count($tarefas) === 0): ?>
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h5>Nenhuma tarefa encontrada</h5>
                <p>Comece criando sua primeira tarefa!</p>
                <a href="nova.php" class="btn btn-primary-custom mt-2">
                    <i class="bi bi-plus-lg"></i> Criar Tarefa
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Status</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tarefas as $tarefa): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($tarefa['titulo']) ?></strong>
                                    <?php if (!empty($tarefa['descricao'])): ?>
                                        <br>
                                        <small class="text-muted"><?= htmlspecialchars(mb_strimwidth($tarefa['descricao'], 0, 60, '...')) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($tarefa['status'] === 'concluida'): ?>
                                        <span class="badge-concluida">
                                            <i class="bi bi-check-circle"></i> Concluída
                                        </span>
                                    <?php else: ?>
                                        <span class="badge-pendente">
                                            <i class="bi bi-clock"></i> Pendente
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-end">
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="editar.php?id=<?= $tarefa['id'] ?>" class="btn-action btn-action-edit" title="Editar">
                                            <i class="bi bi-pencil"></i> Editar
                                        </a>
                                        <?php if ($tarefa['status'] !== 'concluida'): ?>
                                            <a href="concluir.php?id=<?= $tarefa['id'] ?>" class="btn-action btn-action-complete" title="Concluir">
                                                <i class="bi bi-check-lg"></i> Concluir
                                            </a>
                                        <?php endif; ?>
                                        <a href="excluir.php?id=<?= $tarefa['id'] ?>" class="btn-action btn-action-delete" title="Excluir"
                                           onclick="return confirm('Tem certeza que deseja excluir esta tarefa?')">
                                            <i class="bi bi-trash"></i> Excluir
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php renderFooter(); ?>
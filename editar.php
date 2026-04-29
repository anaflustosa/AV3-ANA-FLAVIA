<?php
require_once 'layout.php';

// Verificar sessão
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'conexao.php';

// Receber id via GET
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Buscar a tarefa no banco (somente do usuário logado)
$stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id = ?");
$stmt->execute([$id]);
$tarefa = $stmt->fetch();

if (!$tarefa) {
    header("Location: index.php");
    exit;
}

$erro = '';

// Processar edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $status = $_POST['status'] ?? 'pendente';

    // Validar status
    if (!in_array($status, ['pendente', 'concluida'])) {
        $status = 'pendente';
    }

    if ($titulo === '') {
        $erro = 'O título é obrigatório.';
    } else {
        $stmt = $pdo->prepare("UPDATE tarefas SET titulo = ?, descricao = ?, status = ? WHERE id = ?");
        $stmt->execute([$titulo, $descricao, $status, $id]);
        header("Location: index.php");
        exit;
    }
}

renderHeader('Editar Tarefa');
?>

<div class="main-container fade-in">
    <div class="page-header">
        <h1 class="page-title">
            <i class="bi bi-pencil-square"></i> Editar Tarefa
        </h1>
        <a href="index.php" class="btn btn-secondary-custom">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>

    <div class="card-glass" style="max-width: 650px;">
        <?php if ($erro): ?>
            <div class="alert-custom-danger mb-3 fade-in">
                <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($erro) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="editar.php?id=<?= $id ?>">
            <div class="mb-3">
                <label for="titulo" class="form-label-custom">
                    <i class="bi bi-type-bold"></i> Título <span style="color: var(--danger-red);">*</span>
                </label>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="titulo"
                    name="titulo"
                    placeholder="Digite o título da tarefa"
                    value="<?= htmlspecialchars($titulo ?? $tarefa['titulo']) ?>"
                    required
                    autofocus
                >
            </div>

            <div class="mb-3">
                <label for="descricao" class="form-label-custom">
                    <i class="bi bi-text-paragraph"></i> Descrição
                </label>
                <textarea
                    class="form-control form-control-custom"
                    id="descricao"
                    name="descricao"
                    rows="4"
                    placeholder="Descreva os detalhes da tarefa (opcional)"
                ><?= htmlspecialchars($descricao ?? $tarefa['descricao']) ?></textarea>
            </div>

            <div class="mb-4">
                <label for="status" class="form-label-custom">
                    <i class="bi bi-flag"></i> Status
                </label>
                <select class="form-select form-select-custom" id="status" name="status">
                    <option value="pendente" <?= ($tarefa['status'] === 'pendente') ? 'selected' : '' ?>>
                        🕐 Pendente
                    </option>
                    <option value="concluida" <?= ($tarefa['status'] === 'concluida') ? 'selected' : '' ?>>
                        ✅ Concluída
                    </option>
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom">
                    <i class="bi bi-check-lg"></i> Salvar Alterações
                </button>
                <a href="index.php" class="btn btn-secondary-custom">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<?php renderFooter(); ?>
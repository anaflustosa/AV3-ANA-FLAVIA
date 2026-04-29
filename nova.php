<?php
require_once 'layout.php';

// Verificar sessão
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'conexao.php';

$erro = '';

// Processar formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    if ($titulo === '') {
        $erro = 'O título é obrigatório.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO tarefas (titulo, descricao) VALUES (?, ?)");
        $stmt->execute([$titulo, $descricao]);
        header("Location: index.php");
        exit;
    }
}

renderHeader('Nova Tarefa');
?>

<div class="main-container fade-in">
    <div class="page-header">
        <h1 class="page-title">
            <i class="bi bi-plus-circle"></i> Nova Tarefa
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

        <form method="POST" action="nova.php">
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
                    value="<?= htmlspecialchars($titulo ?? '') ?>"
                    required
                    autofocus
                >
            </div>

            <div class="mb-4">
                <label for="descricao" class="form-label-custom">
                    <i class="bi bi-text-paragraph"></i> Descrição
                </label>
                <textarea
                    class="form-control form-control-custom"
                    id="descricao"
                    name="descricao"
                    rows="4"
                    placeholder="Descreva os detalhes da tarefa (opcional)"
                ><?= htmlspecialchars($descricao ?? '') ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom">
                    <i class="bi bi-check-lg"></i> Salvar Tarefa
                </button>
                <a href="index.php" class="btn btn-secondary-custom">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<?php renderFooter(); ?>
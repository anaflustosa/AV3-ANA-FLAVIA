<?php
session_start();
require_once 'conexao.php';

// Se já estiver logado, redireciona para index
if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$erro = '';

// Processar login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    if ($usuario === '' || $senha === '') {
        $erro = 'Preencha todos os campos.';
    } else {
        $stmt = $pdo->prepare("SELECT id, usuario FROM usuarios WHERE usuario = ? AND senha = MD5(?)");
        $stmt->execute([$usuario, $senha]);
        $user = $stmt->fetch();

        if ($user) {
            // Login correto
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario'] = $user['usuario'];
            header("Location: index.php");
            exit;
        } else {
            $erro = 'Usuário ou senha incorretos.';
        }
    }
}

require_once 'layout.php';
renderHeader('Login - Sistema de Tarefas');
?>

<div class="login-wrapper">
    <div class="login-card fade-in">
        <div class="card-glass" style="padding: 2.5rem;">
            <h1 class="login-title">
                <i class="bi bi-check2-square"></i> Tarefas
            </h1>
            <p class="login-subtitle">Faça login para gerenciar suas tarefas</p>

            <?php if ($erro): ?>
                <div class="alert-custom-danger mb-3 fade-in">
                    <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="mb-3">
                    <label for="usuario" class="form-label-custom">
                        <i class="bi bi-person"></i> Usuário
                    </label>
                    <input
                        type="text"
                        class="form-control form-control-custom"
                        id="usuario"
                        name="usuario"
                        placeholder="Digite seu usuário"
                        value="<?= htmlspecialchars($usuario ?? '') ?>"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-4">
                    <label for="senha" class="form-label-custom">
                        <i class="bi bi-lock"></i> Senha
                    </label>
                    <input
                        type="password"
                        class="form-control form-control-custom"
                        id="senha"
                        name="senha"
                        placeholder="Digite sua senha"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="bi bi-box-arrow-in-right"></i> Entrar
                </button>
            </form>
        </div>
    </div>
</div>

<?php renderFooter(); ?>
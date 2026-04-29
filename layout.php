<?php
session_start();

/**
 * Layout principal do sistema de tarefas
 * Contém o <head> com importação do Bootstrap 5 e a Navbar dinâmica
 */
function renderHeader($titulo = 'To-Do List') {
    $usuario = isset($_SESSION['usuario']) ? htmlspecialchars($_SESSION['usuario']) : '';
    $logado = isset($_SESSION['usuario_id']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistema de gerenciamento de tarefas">
    <title><?= htmlspecialchars($titulo) ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --bg-dark: #0f0f23;
            --bg-card: #1a1a2e;
            --bg-card-hover: #222240;
            --text-primary: #e0e0ff;
            --text-secondary: #8888aa;
            --accent-purple: #764ba2;
            --accent-blue: #667eea;
            --border-color: #2a2a4a;
            --success-green: #00d68f;
            --warning-yellow: #ffaa00;
            --danger-red: #ff3d71;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* Navbar */
        .navbar-custom {
            background: rgba(26, 26, 46, 0.95) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-color);
            padding: 0.8rem 0;
        }

        .navbar-brand-custom {
            font-weight: 700;
            font-size: 1.3rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar-user {
            color: var(--text-secondary);
            font-weight: 500;
            margin-right: 1rem;
        }

        .navbar-user i {
            color: var(--accent-blue);
            margin-right: 0.3rem;
        }

        .btn-logout {
            background: rgba(255, 61, 113, 0.15);
            color: var(--danger-red);
            border: 1px solid rgba(255, 61, 113, 0.3);
            border-radius: 8px;
            padding: 0.4rem 1rem;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-logout:hover {
            background: rgba(255, 61, 113, 0.25);
            color: var(--danger-red);
            transform: translateY(-1px);
        }

        /* Cards & Containers */
        .main-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        .card-glass {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        .card-glass-sm {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        }

        /* Formulários */
        .form-control-custom,
        .form-select-custom {
            background: rgba(15, 15, 35, 0.8);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
        }

        .form-control-custom:focus,
        .form-select-custom:focus {
            background: rgba(15, 15, 35, 0.9);
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
            color: var(--text-primary);
            outline: none;
        }

        .form-control-custom::placeholder {
            color: var(--text-secondary);
        }

        .form-label-custom {
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        /* Botões */
        .btn-primary-custom {
            background: var(--primary-gradient);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            color: #fff;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(102, 126, 234, 0.45);
            color: #fff;
        }

        .btn-secondary-custom {
            background: rgba(136, 136, 170, 0.15);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            color: var(--text-secondary);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-secondary-custom:hover {
            background: rgba(136, 136, 170, 0.25);
            color: var(--text-primary);
            transform: translateY(-1px);
        }

        /* Tabela */
        .table-custom {
            color: var(--text-primary);
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-custom thead th {
            background: rgba(102, 126, 234, 0.1);
            border-bottom: 2px solid var(--border-color);
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1rem;
        }

        .table-custom tbody tr {
            transition: all 0.2s ease;
        }

        .table-custom tbody tr:hover {
            background: var(--bg-card-hover);
        }

        .table-custom tbody td {
            border-bottom: 1px solid var(--border-color);
            padding: 1rem;
            vertical-align: middle;
        }

        /* Badges */
        .badge-concluida {
            background: rgba(0, 214, 143, 0.15);
            color: var(--success-green);
            border: 1px solid rgba(0, 214, 143, 0.3);
            padding: 0.35rem 0.8rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.78rem;
        }

        .badge-pendente {
            background: rgba(255, 170, 0, 0.15);
            color: var(--warning-yellow);
            border: 1px solid rgba(255, 170, 0, 0.3);
            padding: 0.35rem 0.8rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.78rem;
        }

        /* Action buttons */
        .btn-action {
            padding: 0.35rem 0.65rem;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 500;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }

        .btn-action-edit {
            background: rgba(102, 126, 234, 0.12);
            color: var(--accent-blue);
            border-color: rgba(102, 126, 234, 0.25);
        }

        .btn-action-edit:hover {
            background: rgba(102, 126, 234, 0.25);
            color: var(--accent-blue);
        }

        .btn-action-complete {
            background: rgba(0, 214, 143, 0.12);
            color: var(--success-green);
            border-color: rgba(0, 214, 143, 0.25);
        }

        .btn-action-complete:hover {
            background: rgba(0, 214, 143, 0.25);
            color: var(--success-green);
        }

        .btn-action-delete {
            background: rgba(255, 61, 113, 0.12);
            color: var(--danger-red);
            border-color: rgba(255, 61, 113, 0.25);
        }

        .btn-action-delete:hover {
            background: rgba(255, 61, 113, 0.25);
            color: var(--danger-red);
        }

        /* Alertas */
        .alert-custom-danger {
            background: rgba(255, 61, 113, 0.1);
            border: 1px solid rgba(255, 61, 113, 0.3);
            color: var(--danger-red);
            border-radius: 10px;
            padding: 0.85rem 1.2rem;
            font-size: 0.9rem;
        }

        .alert-custom-success {
            background: rgba(0, 214, 143, 0.1);
            border: 1px solid rgba(0, 214, 143, 0.3);
            color: var(--success-green);
            border-radius: 10px;
            padding: 0.85rem 1.2rem;
            font-size: 0.9rem;
        }

        /* Login Page */
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-dark);
            position: relative;
            overflow: hidden;
        }

        .login-wrapper::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.15) 0%, transparent 70%);
            top: -100px;
            right: -100px;
            border-radius: 50%;
        }

        .login-wrapper::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(118, 75, 162, 0.12) 0%, transparent 70%);
            bottom: -80px;
            left: -80px;
            border-radius: 50%;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 1;
        }

        .login-title {
            font-size: 1.8rem;
            font-weight: 700;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-align: center;
            margin-bottom: 0.3rem;
        }

        .login-subtitle {
            text-align: center;
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }

        /* Page titles */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .page-title i {
            color: var(--accent-blue);
            margin-right: 0.5rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-container {
                padding: 0 1rem;
                margin: 1rem auto;
            }

            .card-glass {
                padding: 1.2rem;
            }

            .table-custom {
                font-size: 0.85rem;
            }

            .btn-action {
                padding: 0.3rem 0.5rem;
                font-size: 0.75rem;
            }
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--text-secondary);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--border-color);
            margin-bottom: 1rem;
            display: block;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.4s ease-out;
        }
    </style>
</head>
<body>
<?php if ($logado): ?>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand navbar-brand-custom" href="index.php">
            <i class="bi bi-check2-square"></i> To-Do List
        </a>
        <div class="d-flex align-items-center">
            <span class="navbar-user">
                <i class="bi bi-person-circle"></i>
                <?= $usuario ?>
            </span>
            <a href="logout.php" class="btn-logout">
                <i class="bi bi-box-arrow-right"></i> Sair
            </a>
        </div>
    </div>
</nav>
<?php endif; ?>
<?php
}

function renderFooter() {
?>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
}
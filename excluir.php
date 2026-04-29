<?php
session_start();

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

// Excluir tarefa (somente do usuário logado)
$stmt = $pdo->prepare("DELETE FROM tarefas WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
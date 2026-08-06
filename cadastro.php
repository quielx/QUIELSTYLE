<?php
session_start();
require_once __DIR__ . '/config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit'])) {
    header('Location: login.php');
    exit();
}

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';
$senhaConfirmar = $_POST['senha_confirmar'] ?? '';

if ($nome === '' || $email === '' || $senha === '' || $senhaConfirmar === '') {
    header('Location: login.php?cadastro=erro');
    exit();
}

if ($senha !== $senhaConfirmar) {
    header('Location: login.php?cadastro=erro');
    exit();
}

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$verificar = $conexao->prepare('SELECT id FROM usuarios WHERE email = ?');
$verificar->execute([$email]);

if ($verificar->fetch()) {
    header('Location: login.php?cadastro=erro');
    exit();
}

$stmt = $conexao->prepare('INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)');
$stmt->execute([$nome, $email, $senhaHash]);

$_SESSION['usuario'] = [
    'id' => (int) $conexao->lastInsertId(),
    'nome' => $nome,
    'email' => $email
];

header('Location: index.php');
exit();
?>
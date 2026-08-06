<?php
session_start();
require_once __DIR__ . '/config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

$email = trim($_POST['email'] ?? '');
$senha = trim($_POST['senha'] ?? '');

if ($email === '' || $senha === '') {
    header('Location: login.php?erro=1');
    exit();
}

$stmt = $conexao->prepare('SELECT id, nome, email, senha FROM usuarios WHERE email = ?');
$stmt->execute([$email]);
$usuario = $stmt->fetch();

if ($usuario && password_verify($senha, $usuario['senha'])) {
    $_SESSION['usuario'] = [
        'id' => (int) $usuario['id'],
        'nome' => $usuario['nome'],
        'email' => $usuario['email']
    ];

    session_regenerate_id(true);
    header('Location: index.php');
    exit();
}

header('Location: login.php?erro=1');
exit();
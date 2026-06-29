<?php
session_start();
include_once("config/conexao.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit'])) {
    header("Location: login.php");
    exit();
}

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';
$senhaConfirmar = $_POST['senha_confirmar'] ?? '';

if ($nome === '' || $email === '' || $senha === '' || $senhaConfirmar === '') {
    header("Location: login.php?cadastro=erro");
    exit();
}

if ($senha !== $senhaConfirmar) {
    header("Location: login.php?cadastro=erro");
    exit();
}

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$verificar = $conexao->prepare("SELECT id FROM usuarios WHERE email = ?");
$verificar->bind_param("s", $email);
$verificar->execute();
$verificar->store_result();

if ($verificar->num_rows > 0) {
    header("Location: login.php?cadastro=erro");
    exit();
}

$sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("sss", $nome, $email, $senhaHash);

if ($stmt->execute()) {
    header("Location: login.php?cadastro=sucesso");
    exit();
}

header("Location: login.php?cadastro=erro");
exit();
?>
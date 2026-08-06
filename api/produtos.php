<?php
require_once __DIR__ . '/../config/conexao.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$categoria = isset($_GET['categoria']) ? trim($_GET['categoria']) : '';

$sql = 'SELECT id, nome, categoria, preco, imagem, descricao, desconto, avaliacao, fornecedor, prazo FROM produtos WHERE ativo = 1';
$params = [];

if ($categoria !== '' && $categoria !== 'all') {
    $sql .= ' AND categoria = ?';
    $params[] = $categoria;
}

$sql .= ' ORDER BY id DESC';

$stmt = $conexao->prepare($sql);
$produtos = [];

if ($stmt) {
    $stmt->execute($params);

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $produtos[] = [
            'id' => (int) $row['id'],
            'name' => $row['nome'],
            'category' => $row['categoria'],
            'price' => (float) $row['preco'],
            'image' => $row['imagem'],
            'description' => $row['descricao'],
            'discount' => (int) $row['desconto'],
            'rating' => (float) $row['avaliacao'],
            'supplier' => $row['fornecedor'],
            'eta' => $row['prazo'],
            'badge' => ((int) $row['desconto'] > 0) ? 'Oferta' : 'Novo'
        ];
    }
}

echo json_encode(['produtos' => $produtos]);

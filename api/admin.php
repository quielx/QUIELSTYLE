<?php
session_start();
require_once __DIR__ . '/../config/conexao.php';

$message = '';
$products = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'import') {
        if (isset($_FILES['csv']) && $_FILES['csv']['error'] === UPLOAD_ERR_OK) {
            $handle = fopen($_FILES['csv']['tmp_name'], 'r');
            $imported = 0;

            if ($handle) {
                fgetcsv($handle, 1000, ',');

                while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                    if (!$row || count($row) < 5) {
                        continue;
                    }

                    $data = [
                        'nome' => trim($row[0] ?? ''),
                        'categoria' => trim($row[1] ?? 'masculina'),
                        'preco' => (float) ($row[2] ?? 0),
                        'imagem' => trim($row[3] ?? ''),
                        'descricao' => trim($row[4] ?? ''),
                        'desconto' => (int) ($row[5] ?? 0),
                        'avaliacao' => (float) ($row[6] ?? 4.8),
                        'fornecedor' => trim($row[7] ?? 'QUIELSTYLE'),
                        'prazo' => trim($row[8] ?? '15-30 dias')
                    ];

                    if ($data['nome'] === '') {
                        continue;
                    }

                    $stmt = $conexao->prepare('INSERT INTO produtos (nome, categoria, preco, imagem, descricao, desconto, avaliacao, fornecedor, prazo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
                    $stmt->execute([$data['nome'], $data['categoria'], $data['preco'], $data['imagem'], $data['descricao'], $data['desconto'], $data['avaliacao'], $data['fornecedor'], $data['prazo']]);
                    $imported++;
                }

                fclose($handle);
            }

            $message = "Importação concluída com $imported produtos.";
        } else {
            $message = 'Erro ao processar o arquivo CSV.';
        }
    } else {
        $nome = trim($_POST['nome'] ?? '');
        $categoria = trim($_POST['categoria'] ?? 'masculina');
        $preco = (float) ($_POST['preco'] ?? 0);
        $imagem = trim($_POST['imagem'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $desconto = (int) ($_POST['desconto'] ?? 0);
        $avaliacao = (float) ($_POST['avaliacao'] ?? 4.8);
        $fornecedor = trim($_POST['fornecedor'] ?? 'QUIELSTYLE');
        $prazo = trim($_POST['prazo'] ?? '15-30 dias');

        if ($nome !== '') {
            $stmt = $conexao->prepare('INSERT INTO produtos (nome, categoria, preco, imagem, descricao, desconto, avaliacao, fornecedor, prazo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$nome, $categoria, $preco, $imagem, $descricao, $desconto, $avaliacao, $fornecedor, $prazo]);
            $message = 'Produto cadastrado com sucesso.';
        } else {
            $message = 'Informe pelo menos o nome do produto.';
        }
    }
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $conexao->prepare('UPDATE produtos SET ativo = 0 WHERE id = ?');
    $stmt->execute([$id]);
    $message = 'Produto removido do catálogo.';
}

$result = $conexao->query('SELECT id, nome, categoria, preco, imagem, desconto, avaliacao, fornecedor FROM produtos WHERE ativo = 1 ORDER BY id DESC LIMIT 20');
while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    $products[] = $row;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - QUIELSTYLE</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <nav>
        <div class="nav-brand" onclick="window.location.href='index.php'">QUIELSTYLE</div>
        <div class="nav-links">
            <p onclick="window.location.href='index.php'">Voltar à loja</p>
        </div>
    </nav>

    <main class="admin-shell">
        <section class="admin-card">
            <h1>Painel administrativo</h1>
            <p>Cadastre produtos, use imagens de fornecedores e importe uma planilha CSV para alimentar o catálogo.</p>

            <?php if ($message !== ''): ?>
                <div class="admin-alert"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form method="post" class="admin-form">
                <input type="text" name="nome" placeholder="Nome do produto" required>
                <select name="categoria">
                    <option value="masculina">Masculina</option>
                    <option value="feminina">Feminina</option>
                    <option value="acessorios">Acessórios</option>
                    <option value="infantil">Infantil</option>
                </select>
                <input type="number" step="0.01" name="preco" placeholder="Preço" required>
                <input type="text" name="imagem" placeholder="URL da imagem">
                <input type="text" name="descricao" placeholder="Descrição curta">
                <input type="number" name="desconto" placeholder="Desconto (%)" min="0" max="100">
                <input type="number" step="0.1" name="avaliacao" placeholder="Avaliação" value="4.8">
                <input type="text" name="fornecedor" placeholder="Fornecedor">
                <input type="text" name="prazo" placeholder="Prazo de entrega">
                <button type="submit">Salvar produto</button>
            </form>

            <form method="post" enctype="multipart/form-data" class="admin-form csv-form">
                <input type="hidden" name="action" value="import">
                <label class="csv-label" for="csv">Importar CSV</label>
                <input type="file" name="csv" id="csv" accept=".csv" required>
                <button type="submit">Importar planilha</button>
            </form>
        </section>

        <section class="admin-card">
            <h2>Produtos recentes</h2>
            <div class="admin-product-list">
                <?php if (empty($products)): ?>
                    <p class="empty-state">Nenhum produto cadastrado ainda.</p>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <article class="admin-product-item">
                            <div>
                                <strong><?php echo htmlspecialchars($product['nome']); ?></strong>
                                <p><?php echo htmlspecialchars($product['categoria']); ?> • R$ <?php echo number_format($product['preco'], 2, ',', '.'); ?></p>
                            </div>
                            <a href="admin.php?delete=<?php echo (int) $product['id']; ?>" class="admin-delete">Remover</a>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>

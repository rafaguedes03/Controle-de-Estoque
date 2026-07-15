<?php
require_once 'db.php';

// Handle Create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $produto = htmlspecialchars($_POST['produto'] ?? '');
    $quantidade = htmlspecialchars($_POST['quantidade'] ?? '');
    $preco = htmlspecialchars($_POST['preco'] ?? '');

    $stmt = $pdo->prepare("INSERT INTO products (produto, quantidade, preco) VALUES (?, ?, ?)");
    $stmt->execute([$produto, $quantidade, $preco]);
    header('Location: index.php');
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}

// Fetch Items
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle Edit
$editItem = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch();
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = (int)$_POST['id'];
    $produto = htmlspecialchars($_POST['produto'] ?? '');
    $quantidade = htmlspecialchars($_POST['quantidade'] ?? '');
    $preco = htmlspecialchars($_POST['preco'] ?? '');

    $stmt = $pdo->prepare("UPDATE products SET produto = ?, quantidade = ?, preco = ? WHERE id = ?");
    $stmt->execute([$produto, $quantidade, $preco, $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Estoque</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body>
    <div class="background">
        <div class="blob1"></div>
        <div class="blob2"></div>
    </div>

    <div class="container">
        <header>
            <h1><i class="ph-fill ph-package"></i> Controle de Estoque</h1>
            <p>Gerencie seus produtos</p>
        </header>

        <section class="form-section glass">
            <?php if ($editItem): ?>
                <h2>Editar Registro</h2>
                <form action="index.php" method="POST">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= $editItem['id'] ?>">
                    <div class="input-group">
                        <label for="produto">Produto</label>
                        <input type="text" id="produto" name="produto" value="<?= htmlspecialchars($editItem['produto']) ?>"  required>
                    </div>
                    <div class="input-group">
                        <label for="quantidade">Quantidade</label>
                        <input type="number" id="quantidade" name="quantidade" value="<?= htmlspecialchars($editItem['quantidade']) ?>"  required>
                    </div>
                    <div class="input-group">
                        <label for="preco">Preço (R$)</label>
                        <input type="number" id="preco" name="preco" value="<?= htmlspecialchars($editItem['preco']) ?>" step="0.01" required>
                    </div>
                    <div class="form-actions">
                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                    </div>
                </form>
            <?php else: ?>
                <h2>Novo Registro</h2>
                <form action="index.php" method="POST">
                    <input type="hidden" name="action" value="create">
                    <div class="input-group">
                        <label for="produto">Produto</label>
                        <input type="text" id="produto" name="produto" placeholder="Nome do produto"  required>
                    </div>
                    <div class="input-group">
                        <label for="quantidade">Quantidade</label>
                        <input type="number" id="quantidade" name="quantidade" placeholder="0"  required>
                    </div>
                    <div class="input-group">
                        <label for="preco">Preço (R$)</label>
                        <input type="number" id="preco" name="preco" placeholder="0.00" step="0.01" required>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="ph ph-plus"></i> Adicionar</button>
                </form>
            <?php endif; ?>
        </section>

        <section class="items-section">
            <?php if (empty($items)): ?>
                <div class="empty-state glass">
                    <i class="ph ph-package"></i>
                    <p>Nenhum registro encontrado.</p>
                </div>
            <?php else: ?>
                <div class="item-list">
                    <?php foreach ($items as $item): ?>
                        <div class="item-card glass">
                            <div class="item-content">
                                <h3><?= htmlspecialchars($item['produto']) ?></h3>
                                <p class="item-details">
                                    <span><strong>Quantidade:</strong> <?= htmlspecialchars($item['quantidade']) ?></span><br>
                                    <span><strong>Preço (R$):</strong> <?= htmlspecialchars($item['preco']) ?></span><br>
                                </p>
                            </div>
                            <div class="item-actions">
                                <a href="index.php?edit=<?= $item['id'] ?>" class="btn-icon" title="Editar">
                                    <i class="ph ph-pencil-simple"></i>
                                </a>
                                <a href="index.php?delete=<?= $item['id'] ?>" class="btn-icon delete" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir?');">
                                    <i class="ph ph-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>
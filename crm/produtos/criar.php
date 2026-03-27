<?php
require_once __DIR__ . '/../config/database.php';
$pdo = getConnection();

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $preco_minimo = (float) ($_POST['preco_minimo'] ?? 0);
    $preco_final = (float) ($_POST['preco_final'] ?? 0);
    $descricao = trim($_POST['descricao'] ?? '');
    $tempo = (int) ($_POST['tempo_desenvolvimento_dias'] ?? 0);
    $ativo = isset($_POST['ativo']) ? 1 : 0;

    if (empty($nome)) {
        $erro = 'O nome é obrigatório.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO produtos (nome, preco_minimo, preco_final, descricao, tempo_desenvolvimento_dias, ativo) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $preco_minimo, $preco_final, $descricao, $tempo, $ativo]);
        header('Location: index.php');
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h2><i class="bi bi-plus-circle"></i> Novo Produto</h2>
</div>

<?php if ($erro): ?>
    <div class="alert alert-danger"><?= $erro ?></div>
<?php endif; ?>

<div class="card p-4">
    <form method="POST">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nome *</label>
                <input type="text" name="nome" class="form-control" required value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Preço Mínimo (R$)</label>
                <input type="number" name="preco_minimo" class="form-control" step="0.01" min="0" value="<?= htmlspecialchars($_POST['preco_minimo'] ?? '0') ?>">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Preço Final (R$)</label>
                <input type="number" name="preco_final" class="form-control" step="0.01" min="0" value="<?= htmlspecialchars($_POST['preco_final'] ?? '0') ?>">
            </div>
            <div class="col-md-8 mb-3">
                <label class="form-label">Descrição</label>
                <textarea name="descricao" class="form-control" rows="3"><?= htmlspecialchars($_POST['descricao'] ?? '') ?></textarea>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Tempo de Desenvolvimento (dias)</label>
                <input type="number" name="tempo_desenvolvimento_dias" class="form-control" min="0" value="<?= htmlspecialchars($_POST['tempo_desenvolvimento_dias'] ?? '0') ?>">
            </div>
            <div class="col-md-12 mb-3">
                <div class="form-check">
                    <input type="checkbox" name="ativo" class="form-check-input" id="ativo" checked>
                    <label class="form-check-label" for="ativo">Produto ativo</label>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Salvar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

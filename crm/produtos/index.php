<?php
require_once __DIR__ . '/../config/database.php';
$pdo = getConnection();

if (isset($_GET['excluir'])) {
    $id = (int) $_GET['excluir'];
    try {
        $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
        $stmt->execute([$id]);
        $msg = "Produto excluído com sucesso!";
        $msg_type = "success";
    } catch (PDOException $e) {
        $msg = "Não é possível excluir este produto pois ele está vinculado a vendas.";
        $msg_type = "danger";
    }
}

$produtos = $pdo->query("SELECT * FROM produtos ORDER BY nome")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center page-header">
    <h2><i class="bi bi-box-seam"></i> Produtos</h2>
    <a href="criar.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Novo Produto</a>
</div>

<?php if (isset($msg)): ?>
    <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show">
        <?= $msg ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (empty($produtos)): ?>
    <div class="alert alert-info">Nenhum produto cadastrado ainda.</div>
<?php else: ?>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Preço Mínimo</th>
                        <th>Preço Final</th>
                        <th>Tempo (dias)</th>
                        <th>Status</th>
                        <th width="150">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produtos as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= htmlspecialchars($p['nome']) ?></td>
                        <td>R$ <?= number_format($p['preco_minimo'], 2, ',', '.') ?></td>
                        <td>R$ <?= number_format($p['preco_final'], 2, ',', '.') ?></td>
                        <td><?= $p['tempo_desenvolvimento_dias'] ?></td>
                        <td>
                            <span class="badge bg-<?= $p['ativo'] ? 'success' : 'secondary' ?>">
                                <?= $p['ativo'] ? 'Ativo' : 'Inativo' ?>
                            </span>
                        </td>
                        <td>
                            <a href="editar.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="?excluir=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" title="Excluir"
                               onclick="return confirm('Tem certeza que deseja excluir este produto?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

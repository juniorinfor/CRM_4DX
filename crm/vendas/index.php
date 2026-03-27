<?php
require_once __DIR__ . '/../config/database.php';
$pdo = getConnection();

if (isset($_GET['excluir'])) {
    $id = (int) $_GET['excluir'];
    $stmt = $pdo->prepare("DELETE FROM vendas WHERE id = ?");
    $stmt->execute([$id]);
    $msg = "Venda excluída com sucesso!";
    $msg_type = "success";
}

$vendas = $pdo->query("
    SELECT v.*, c.nome AS cliente_nome, u.nome AS usuario_nome
    FROM vendas v
    JOIN clientes c ON c.id = v.cliente_id
    JOIN usuarios u ON u.id = v.usuario_id
    ORDER BY v.data_venda DESC
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center page-header">
    <h2><i class="bi bi-cart-check"></i> Vendas</h2>
    <a href="criar.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nova Venda</a>
</div>

<?php if (isset($msg)): ?>
    <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show">
        <?= $msg ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (empty($vendas)): ?>
    <div class="alert alert-info">Nenhuma venda registrada ainda.</div>
<?php else: ?>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Data</th>
                        <th>Cliente</th>
                        <th>Vendedor</th>
                        <th>Valor Total</th>
                        <th width="150">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vendas as $v): ?>
                    <tr>
                        <td><?= $v['id'] ?></td>
                        <td><?= date('d/m/Y', strtotime($v['data_venda'])) ?></td>
                        <td><?= htmlspecialchars($v['cliente_nome']) ?></td>
                        <td><?= htmlspecialchars($v['usuario_nome']) ?></td>
                        <td><strong>R$ <?= number_format($v['valor_total'], 2, ',', '.') ?></strong></td>
                        <td>
                            <a href="editar.php?id=<?= $v['id'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="?excluir=<?= $v['id'] ?>" class="btn btn-sm btn-outline-danger" title="Excluir"
                               onclick="return confirm('Tem certeza que deseja excluir esta venda?')">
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

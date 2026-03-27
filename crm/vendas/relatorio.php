<?php
require_once __DIR__ . '/../config/database.php';
$pdo = getConnection();

$data_inicio = $_GET['data_inicio'] ?? date('Y-m-01');
$data_fim = $_GET['data_fim'] ?? date('Y-m-d');

$stmt = $pdo->prepare("
    SELECT v.*, c.nome AS cliente_nome, u.nome AS usuario_nome
    FROM vendas v
    JOIN clientes c ON c.id = v.cliente_id
    JOIN usuarios u ON u.id = v.usuario_id
    WHERE v.data_venda BETWEEN ? AND ?
    ORDER BY v.data_venda DESC
");
$stmt->execute([$data_inicio, $data_fim]);
$vendas = $stmt->fetchAll();

$total_periodo = 0;
$venda_ids = [];
foreach ($vendas as $v) {
    $total_periodo += $v['valor_total'];
    $venda_ids[] = $v['id'];
}

// Buscar itens de todas as vendas do período
$itens_por_venda = [];
if (!empty($venda_ids)) {
    $placeholders = implode(',', array_fill(0, count($venda_ids), '?'));
    $stmt = $pdo->prepare("
        SELECT vi.*, p.nome AS produto_nome
        FROM venda_itens vi
        JOIN produtos p ON p.id = vi.produto_id
        WHERE vi.venda_id IN ($placeholders)
    ");
    $stmt->execute($venda_ids);
    foreach ($stmt->fetchAll() as $item) {
        $itens_por_venda[$item['venda_id']][] = $item;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h2><i class="bi bi-graph-up"></i> Relatório de Vendas</h2>
</div>

<div class="card p-4 mb-4">
    <form method="GET" class="row align-items-end">
        <div class="col-md-4 mb-2">
            <label class="form-label">Data Início</label>
            <input type="date" name="data_inicio" class="form-control" value="<?= htmlspecialchars($data_inicio) ?>">
        </div>
        <div class="col-md-4 mb-2">
            <label class="form-label">Data Fim</label>
            <input type="date" name="data_fim" class="form-control" value="<?= htmlspecialchars($data_fim) ?>">
        </div>
        <div class="col-md-4 mb-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Filtrar</button>
        </div>
    </form>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Total de Vendas</small>
                    <h3><?= count($vendas) ?></h3>
                </div>
                <i class="bi bi-cart-check stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card accent p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Valor Total</small>
                    <h3>R$ <?= number_format($total_periodo, 2, ',', '.') ?></h3>
                </div>
                <i class="bi bi-currency-dollar stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card secondary p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Ticket Médio</small>
                    <h3>R$ <?= count($vendas) > 0 ? number_format($total_periodo / count($vendas), 2, ',', '.') : '0,00' ?></h3>
                </div>
                <i class="bi bi-graph-up-arrow stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<?php if (empty($vendas)): ?>
    <div class="alert alert-info">Nenhuma venda encontrada no período selecionado.</div>
<?php else: ?>
    <?php foreach ($vendas as $v): ?>
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center" style="background: var(--bg-dark); color: #fff;">
            <span>
                <strong>Venda #<?= $v['id'] ?></strong> -
                <?= date('d/m/Y', strtotime($v['data_venda'])) ?>
            </span>
            <span class="badge bg-light text-dark">R$ <?= number_format($v['valor_total'], 2, ',', '.') ?></span>
        </div>
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-md-6"><strong>Cliente:</strong> <?= htmlspecialchars($v['cliente_nome']) ?></div>
                <div class="col-md-6"><strong>Vendedor:</strong> <?= htmlspecialchars($v['usuario_nome']) ?></div>
            </div>
            <?php if (!empty($v['observacoes'])): ?>
                <p class="text-muted mb-2"><small><strong>Obs:</strong> <?= htmlspecialchars($v['observacoes']) ?></small></p>
            <?php endif; ?>
            <?php if (!empty($itens_por_venda[$v['id']])): ?>
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Qtd</th>
                        <th>Preço Unit.</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($itens_por_venda[$v['id']] as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['produto_nome']) ?></td>
                        <td><?= $item['quantidade'] ?></td>
                        <td>R$ <?= number_format($item['preco_unitario'], 2, ',', '.') ?></td>
                        <td>R$ <?= number_format($item['preco_unitario'] * $item['quantidade'], 2, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>

    <div class="card p-3 text-end" style="background: var(--bg-dark); color: #fff;">
        <h4>Total do Período: R$ <?= number_format($total_periodo, 2, ',', '.') ?></h4>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

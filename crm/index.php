<?php
require_once __DIR__ . '/config/database.php';
$pdo = getConnection();

$total_clientes = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
$total_produtos = $pdo->query("SELECT COUNT(*) FROM produtos WHERE ativo = 1")->fetchColumn();
$total_usuarios = $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
$total_vendas = $pdo->query("SELECT COUNT(*) FROM vendas")->fetchColumn();

$vendas_mes = $pdo->query("
    SELECT COALESCE(SUM(valor_total), 0) as total
    FROM vendas
    WHERE MONTH(data_venda) = MONTH(CURRENT_DATE()) AND YEAR(data_venda) = YEAR(CURRENT_DATE())
")->fetch();

$ultimas_vendas = $pdo->query("
    SELECT v.*, c.nome AS cliente_nome, u.nome AS usuario_nome
    FROM vendas v
    JOIN clientes c ON c.id = v.cliente_id
    JOIN usuarios u ON u.id = v.usuario_id
    ORDER BY v.data_venda DESC
    LIMIT 5
")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
</div>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Clientes</small>
                    <h3><?= $total_clientes ?></h3>
                </div>
                <i class="bi bi-people stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card accent p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Produtos Ativos</small>
                    <h3><?= $total_produtos ?></h3>
                </div>
                <i class="bi bi-box-seam stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card secondary p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Vendas Totais</small>
                    <h3><?= $total_vendas ?></h3>
                </div>
                <i class="bi bi-cart-check stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card success p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Faturamento do Mês</small>
                    <h3>R$ <?= number_format($vendas_mes['total'], 2, ',', '.') ?></h3>
                </div>
                <i class="bi bi-currency-dollar stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center" style="background: var(--bg-dark); color: #fff;">
                <strong><i class="bi bi-clock-history"></i> Últimas Vendas</strong>
                <a href="vendas/" class="btn btn-sm btn-outline-light">Ver Todas</a>
            </div>
            <?php if (empty($ultimas_vendas)): ?>
                <div class="card-body">
                    <p class="text-muted mb-0">Nenhuma venda registrada ainda.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Cliente</th>
                                <th>Vendedor</th>
                                <th>Valor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ultimas_vendas as $v): ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($v['data_venda'])) ?></td>
                                <td><?= htmlspecialchars($v['cliente_nome']) ?></td>
                                <td><?= htmlspecialchars($v['usuario_nome']) ?></td>
                                <td><strong>R$ <?= number_format($v['valor_total'], 2, ',', '.') ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header" style="background: var(--bg-dark); color: #fff;">
                <strong><i class="bi bi-lightning"></i> Acesso Rápido</strong>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="vendas/criar.php" class="btn btn-accent"><i class="bi bi-cart-plus"></i> Nova Venda</a>
                    <a href="clientes/criar.php" class="btn btn-primary"><i class="bi bi-person-plus"></i> Novo Cliente</a>
                    <a href="produtos/criar.php" class="btn btn-outline-primary"><i class="bi bi-plus-circle"></i> Novo Produto</a>
                    <a href="vendas/relatorio.php" class="btn btn-outline-secondary"><i class="bi bi-graph-up"></i> Relatório de Vendas</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

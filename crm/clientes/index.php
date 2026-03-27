<?php
require_once __DIR__ . '/../config/database.php';
$pdo = getConnection();

// Excluir cliente
if (isset($_GET['excluir'])) {
    $id = (int) $_GET['excluir'];
    try {
        $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = ?");
        $stmt->execute([$id]);
        $msg = "Cliente excluído com sucesso!";
        $msg_type = "success";
    } catch (PDOException $e) {
        $msg = "Não é possível excluir este cliente pois ele possui vendas vinculadas.";
        $msg_type = "danger";
    }
}

$clientes = $pdo->query("SELECT * FROM clientes ORDER BY nome")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center page-header">
    <h2><i class="bi bi-people"></i> Clientes</h2>
    <a href="criar.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Novo Cliente</a>
</div>

<?php if (isset($msg)): ?>
    <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show">
        <?= $msg ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (empty($clientes)): ?>
    <div class="alert alert-info">Nenhum cliente cadastrado ainda.</div>
<?php else: ?>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Telefone</th>
                        <th>Empresa</th>
                        <th width="150">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clientes as $c): ?>
                    <tr>
                        <td><?= $c['id'] ?></td>
                        <td><?= htmlspecialchars($c['nome']) ?></td>
                        <td><?= htmlspecialchars($c['email'] ?? '') ?></td>
                        <td><?= htmlspecialchars($c['telefone'] ?? '') ?></td>
                        <td><?= htmlspecialchars($c['empresa'] ?? '') ?></td>
                        <td>
                            <a href="editar.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="?excluir=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger" title="Excluir"
                               onclick="return confirm('Tem certeza que deseja excluir este cliente?')">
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

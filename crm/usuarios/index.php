<?php
require_once __DIR__ . '/../config/database.php';
$pdo = getConnection();

if (isset($_GET['excluir'])) {
    $id = (int) $_GET['excluir'];
    try {
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        $msg = "Usuário excluído com sucesso!";
        $msg_type = "success";
    } catch (PDOException $e) {
        $msg = "Não é possível excluir este usuário pois ele possui vendas vinculadas.";
        $msg_type = "danger";
    }
}

$usuarios = $pdo->query("SELECT * FROM usuarios ORDER BY nome")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center page-header">
    <h2><i class="bi bi-person-badge"></i> Usuários</h2>
    <a href="criar.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Novo Usuário</a>
</div>

<?php if (isset($msg)): ?>
    <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show">
        <?= $msg ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (empty($usuarios)): ?>
    <div class="alert alert-info">Nenhum usuário cadastrado ainda.</div>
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
                        <th>Cargo</th>
                        <th width="150">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['nome']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['telefone'] ?? '') ?></td>
                        <td><?= htmlspecialchars($u['cargo'] ?? '') ?></td>
                        <td>
                            <a href="editar.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="?excluir=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger" title="Excluir"
                               onclick="return confirm('Tem certeza que deseja excluir este usuário?')">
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

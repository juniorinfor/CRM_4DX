<?php
require_once __DIR__ . '/../config/database.php';
$pdo = getConnection();

$id = (int) ($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = ?");
$stmt->execute([$id]);
$cliente = $stmt->fetch();
if (!$cliente) { header('Location: index.php'); exit; }

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $empresa = trim($_POST['empresa'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');

    if (empty($nome)) {
        $erro = 'O nome é obrigatório.';
    } else {
        $stmt = $pdo->prepare("UPDATE clientes SET nome=?, email=?, telefone=?, empresa=?, endereco=? WHERE id=?");
        $stmt->execute([$nome, $email, $telefone, $empresa, $endereco, $id]);
        header('Location: index.php');
        exit;
    }
    $cliente = array_merge($cliente, $_POST);
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h2><i class="bi bi-pencil-square"></i> Editar Cliente</h2>
</div>

<?php if ($erro): ?>
    <div class="alert alert-danger"><?= $erro ?></div>
<?php endif; ?>

<div class="card p-4">
    <form method="POST">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nome *</label>
                <input type="text" name="nome" class="form-control" required value="<?= htmlspecialchars($cliente['nome']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($cliente['email'] ?? '') ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Telefone</label>
                <input type="text" name="telefone" class="form-control" value="<?= htmlspecialchars($cliente['telefone'] ?? '') ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Empresa</label>
                <input type="text" name="empresa" class="form-control" value="<?= htmlspecialchars($cliente['empresa'] ?? '') ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Endereço</label>
                <input type="text" name="endereco" class="form-control" value="<?= htmlspecialchars($cliente['endereco'] ?? '') ?>">
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Atualizar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

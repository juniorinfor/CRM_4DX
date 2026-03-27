<?php
require_once __DIR__ . '/../config/database.php';
$pdo = getConnection();

$id = (int) ($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM vendas WHERE id = ?");
$stmt->execute([$id]);
$venda = $stmt->fetch();
if (!$venda) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM venda_itens WHERE venda_id = ?");
$stmt->execute([$id]);
$itens = $stmt->fetchAll();

$clientes = $pdo->query("SELECT id, nome FROM clientes ORDER BY nome")->fetchAll();
$usuarios = $pdo->query("SELECT id, nome FROM usuarios ORDER BY nome")->fetchAll();
$produtos = $pdo->query("SELECT id, nome, preco_final FROM produtos WHERE ativo = 1 ORDER BY nome")->fetchAll();

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente_id = (int) ($_POST['cliente_id'] ?? 0);
    $usuario_id = (int) ($_POST['usuario_id'] ?? 0);
    $data_venda = $_POST['data_venda'] ?? '';
    $observacoes = trim($_POST['observacoes'] ?? '');
    $produto_ids = $_POST['produto_id'] ?? [];
    $quantidades = $_POST['quantidade'] ?? [];
    $precos = $_POST['preco_unitario'] ?? [];

    if (!$cliente_id || !$usuario_id || !$data_venda) {
        $erro = 'Cliente, vendedor e data são obrigatórios.';
    } elseif (empty($produto_ids)) {
        $erro = 'Adicione pelo menos um produto à venda.';
    } else {
        $pdo->beginTransaction();
        try {
            $valor_total = 0;
            for ($i = 0; $i < count($produto_ids); $i++) {
                if (!empty($produto_ids[$i])) {
                    $valor_total += ((float) $precos[$i]) * ((int) $quantidades[$i]);
                }
            }

            $stmt = $pdo->prepare("UPDATE vendas SET cliente_id=?, usuario_id=?, data_venda=?, valor_total=?, observacoes=? WHERE id=?");
            $stmt->execute([$cliente_id, $usuario_id, $data_venda, $valor_total, $observacoes, $id]);

            $pdo->prepare("DELETE FROM venda_itens WHERE venda_id = ?")->execute([$id]);

            $stmt = $pdo->prepare("INSERT INTO venda_itens (venda_id, produto_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)");
            for ($i = 0; $i < count($produto_ids); $i++) {
                if (!empty($produto_ids[$i])) {
                    $stmt->execute([$id, (int) $produto_ids[$i], (int) $quantidades[$i], (float) $precos[$i]]);
                }
            }

            $pdo->commit();
            header('Location: index.php');
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $erro = 'Erro ao atualizar venda: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h2><i class="bi bi-pencil-square"></i> Editar Venda #<?= $id ?></h2>
</div>

<?php if ($erro): ?>
    <div class="alert alert-danger"><?= $erro ?></div>
<?php endif; ?>

<div class="card p-4">
    <form method="POST" id="formVenda">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Cliente *</label>
                <select name="cliente_id" class="form-select" required>
                    <option value="">Selecione...</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($c['id'] == $venda['cliente_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Vendedor *</label>
                <select name="usuario_id" class="form-select" required>
                    <option value="">Selecione...</option>
                    <?php foreach ($usuarios as $u): ?>
                        <option value="<?= $u['id'] ?>" <?= ($u['id'] == $venda['usuario_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($u['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Data da Venda *</label>
                <input type="date" name="data_venda" class="form-control" required value="<?= $venda['data_venda'] ?>">
            </div>
        </div>

        <h5 class="mt-3 mb-3"><i class="bi bi-bag"></i> Produtos</h5>
        <div id="itens-container">
            <?php foreach ($itens as $idx => $item): ?>
            <div class="row item-row align-items-end mb-2">
                <div class="col-md-5">
                    <label class="form-label">Produto</label>
                    <select name="produto_id[]" class="form-select produto-select" required>
                        <option value="">Selecione...</option>
                        <?php foreach ($produtos as $p): ?>
                            <option value="<?= $p['id'] ?>" data-preco="<?= $p['preco_final'] ?>" <?= ($p['id'] == $item['produto_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nome']) ?> - R$ <?= number_format($p['preco_final'], 2, ',', '.') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Qtd</label>
                    <input type="number" name="quantidade[]" class="form-control qtd-input" value="<?= $item['quantidade'] ?>" min="1" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Preço Unit. (R$)</label>
                    <input type="number" name="preco_unitario[]" class="form-control preco-input" step="0.01" min="0" value="<?= $item['preco_unitario'] ?>" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger btn-remover" title="Remover" <?= count($itens) <= 1 ? 'style="display:none"' : '' ?>>
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary mb-3" id="btnAddItem">
            <i class="bi bi-plus"></i> Adicionar Produto
        </button>

        <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label">Observações</label>
                <textarea name="observacoes" class="form-control" rows="2"><?= htmlspecialchars($venda['observacoes'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4>Total: R$ <span id="valor-total">0,00</span></h4>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Atualizar Venda</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </div>
    </form>
</div>

<script>
const produtosData = <?= json_encode($produtos) ?>;

document.getElementById('btnAddItem').addEventListener('click', function() {
    const container = document.getElementById('itens-container');
    const firstRow = container.querySelector('.item-row');
    const newRow = firstRow.cloneNode(true);
    newRow.querySelector('.produto-select').value = '';
    newRow.querySelector('.qtd-input').value = '1';
    newRow.querySelector('.preco-input').value = '0';
    newRow.querySelector('.btn-remover').style.display = '';
    container.appendChild(newRow);
    bindEvents(newRow);
    updateRemoveButtons();
});

function bindEvents(row) {
    row.querySelector('.produto-select').addEventListener('change', function() {
        const option = this.options[this.selectedIndex];
        const preco = option.dataset.preco || 0;
        row.querySelector('.preco-input').value = preco;
        calcularTotal();
    });
    row.querySelector('.qtd-input').addEventListener('input', calcularTotal);
    row.querySelector('.preco-input').addEventListener('input', calcularTotal);
    row.querySelector('.btn-remover').addEventListener('click', function() {
        row.remove();
        updateRemoveButtons();
        calcularTotal();
    });
}

function updateRemoveButtons() {
    const rows = document.querySelectorAll('.item-row');
    rows.forEach((row, i) => {
        row.querySelector('.btn-remover').style.display = rows.length > 1 ? '' : 'none';
    });
}

function calcularTotal() {
    let total = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const qtd = parseFloat(row.querySelector('.qtd-input').value) || 0;
        const preco = parseFloat(row.querySelector('.preco-input').value) || 0;
        total += qtd * preco;
    });
    document.getElementById('valor-total').textContent = total.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
}

document.querySelectorAll('.item-row').forEach(bindEvents);
calcularTotal();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

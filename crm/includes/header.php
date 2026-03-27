<?php
$base_url = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if (basename(dirname($_SERVER['SCRIPT_NAME'])) !== 'crm') {
    $base_url = dirname($base_url);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM - Agência 4DX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a0ca3;
            --secondary: #7209b7;
            --accent: #f72585;
            --bg-dark: #1a1a2e;
            --bg-card: #16213e;
            --bg-sidebar: #0f3460;
            --text-light: #e0e0e0;
        }
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: linear-gradient(135deg, var(--bg-dark), var(--bg-sidebar)) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            color: #fff !important;
        }
        .navbar-brand span {
            color: var(--accent);
        }
        .nav-link {
            color: var(--text-light) !important;
            font-weight: 500;
            transition: color 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--accent) !important;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }
        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }
        .btn-accent {
            background: var(--accent);
            border: none;
            color: #fff;
        }
        .btn-accent:hover {
            background: #d61e6e;
            color: #fff;
        }
        .page-header {
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--primary);
        }
        .table th {
            background: var(--bg-dark);
            color: #fff;
            font-weight: 600;
        }
        .stat-card {
            border-left: 4px solid var(--primary);
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
        }
        .stat-card .stat-icon {
            font-size: 2rem;
            color: var(--primary);
        }
        .stat-card.accent { border-left-color: var(--accent); }
        .stat-card.accent .stat-icon { color: var(--accent); }
        .stat-card.secondary { border-left-color: var(--secondary); }
        .stat-card.secondary .stat-icon { color: var(--secondary); }
        .stat-card.success { border-left-color: #2ec4b6; }
        .stat-card.success .stat-icon { color: #2ec4b6; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?= $base_url ?>/">
                <i class="bi bi-grid-3x3-gap-fill"></i> Agência <span>4DX</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>/"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>/clientes/"><i class="bi bi-people"></i> Clientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>/produtos/"><i class="bi bi-box-seam"></i> Produtos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>/usuarios/"><i class="bi bi-person-badge"></i> Usuários</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>/vendas/"><i class="bi bi-cart-check"></i> Vendas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>/vendas/relatorio.php"><i class="bi bi-graph-up"></i> Relatório</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container">

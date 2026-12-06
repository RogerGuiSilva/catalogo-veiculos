<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel - Veículos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('admin/veiculos') ?>">Painel Admin</a>
            <div>
                <a href="<?= base_url('admin/propostas') ?>" class="btn btn-outline-light btn-sm me-2">Propostas</a>
                <a href="<?= base_url('/') ?>" class="btn btn-outline-light btn-sm me-2">Vitrine</a>
                <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm">Sair</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Veículos Cadastrados</h4>
            <a href="<?= base_url('admin/veiculos/novo') ?>" class="btn btn-dark">+ Novo Veículo</a>
        </div>

        <?php if (session()->getFlashdata('sucesso')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('sucesso') ?></div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Marca / Modelo</th>
                            <th>Ano</th>
                            <th>Preço</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($veiculos as $v): ?>
                            <tr>
                                <td><?= $v['id'] ?></td>
                                <td><?= esc($v['marca_nome'] . ' ' . $v['modelo']) ?></td>
                                <td><?= $v['ano'] ?></td>
                                <td>R$ <?= number_format($v['preco'], 2, ',', '.') ?></td>
                                <td><?= esc($v['status']) ?></td>
                                <td>
                                    <a href="<?= base_url('admin/veiculos/editar/' . $v['id']) ?>" class="btn btn-sm btn-primary">Editar</a>
                                    <a href="<?= base_url('admin/veiculos/excluir/' . $v['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir este veículo?')">Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
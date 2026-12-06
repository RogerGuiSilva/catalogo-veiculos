<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel - Propostas Recebidas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('admin/veiculos') ?>">Painel Admin</a>
            <div>
                <a href="<?= base_url('admin/veiculos') ?>" class="btn btn-outline-light btn-sm me-2">Veículos</a>
                <a href="<?= base_url('/') ?>" class="btn btn-outline-light btn-sm me-2">Vitrine</a>
                <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm">Sair</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h4 class="mb-3">Propostas de Interessados</h4>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Veículo</th>
                            <th>Interessado</th>
                            <th>Telefone / E-mail</th>
                            <th>Mensagem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($propostas as $p): ?>
                            <tr>
                                <td><?= esc($p['marca_nome'] . ' ' . $p['veiculo_modelo']) ?></td>
                                <td><?= esc($p['nome_interessado']) ?></td>
                                <td><?= esc($p['telefone']) ?><br><small><?= esc($p['email']) ?></small></td>
                                <td><?= esc($p['mensagem']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Veículos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('/') ?>">AutoCatálogo</a>
            <div>
                <?php if (session()->get('logado')): ?>
                    <a href="<?= base_url('admin/veiculos') ?>" class="btn btn-outline-light btn-sm">Painel Admin</a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-outline-light btn-sm">Área Restrita</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <h3 class="mb-4">Veículos Disponíveis</h3>

        <div class="row">
            <?php foreach ($veiculos as $v): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= esc($v['imagem'] ?: 'https://placehold.co/600x400?text=Sem+Foto') ?>" class="card-img-top" alt="<?= esc($v['modelo']) ?>" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= esc($v['marca_nome'] . ' ' . $v['modelo']) ?></h5>
                            <p class="text-muted mb-2"><?= $v['ano'] ?> • <?= number_format($v['quilometragem'], 0, ',', '.') ?> km • <?= esc($v['cambio']) ?></p>
                            <h4 class="text-success mb-3">R$ <?= number_format($v['preco'], 2, ',', '.') ?></h4>
                            <a href="<?= base_url('veiculo/' . $v['id']) ?>" class="btn btn-dark mt-auto">Ver Detalhes e Proposta</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
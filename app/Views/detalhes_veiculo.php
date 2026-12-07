<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title><?= esc($veiculo['marca_nome'] . ' ' . $veiculo['modelo']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('/') ?>">AutoCatálogo</a>
            <a href="<?= base_url('/') ?>" class="btn btn-outline-light btn-sm">Voltar à Vitrine</a>
        </div>
    </nav>

    <div class="container mb-5">
        <?php if (session()->getFlashdata('sucesso')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('sucesso') ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-7 mb-4">
                <div class="card shadow-sm">
                    <img src="<?= esc($veiculo['imagem'] ?: 'https://placehold.co/800x500?text=Sem+Foto') ?>" class="card-img-top" alt="<?= esc($veiculo['modelo']) ?>">
                    <div class="card-body">
                        <h3><?= esc($veiculo['marca_nome'] . ' ' . $veiculo['modelo']) ?></h3>
                        <h4 class="text-success mb-3">R$ <?= number_format($veiculo['preco'], 2, ',', '.') ?></h4>
                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item"><strong>Ano:</strong> <?= $veiculo['ano'] ?></li>
                            <li class="list-group-item"><strong>Quilometragem:</strong> <?= number_format($veiculo['quilometragem'], 0, ',', '.') ?> km</li>
                            <li class="list-group-item"><strong>Câmbio:</strong> <?= esc($veiculo['cambio']) ?></li>
                            <li class="list-group-item"><strong>Combustível:</strong> <?= esc($veiculo['combustivel']) ?></li>
                        </ul>
                        <p><?= nl2br(esc($veiculo['descricao'])) ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Tenho Interesse</h5>
                        <form action="<?= base_url('veiculo/' . $veiculo['id'] . '/proposta') ?>" method="post">
                            <div class="mb-3">
                                <label class="form-label">Seu Nome</label>
                                <input type="text" name="nome_interessado" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">E-mail</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Telefone / WhatsApp</label>
                                <input type="text" name="telefone" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mensagem</label>
                                <textarea name="mensagem" class="form-control" rows="3" required>Olá, tenho interesse neste veículo!</textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Enviar Proposta</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title><?= $veiculo ? 'Editar Veículo' : 'Novo Veículo' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="mb-3"><?= $veiculo ? 'Editar Veículo' : 'Cadastrar Novo Veículo' ?></h4>

                        <form action="<?= $veiculo ? base_url('admin/veiculos/atualizar/' . $veiculo['id']) : base_url('admin/veiculos/salvar') ?>" method="post">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Marca</label>
                                    <select name="marca_id" class="form-select" required>
                                        <?php foreach ($marcas as $m): ?>
                                            <option value="<?= $m['id'] ?>" <?= ($veiculo && $veiculo['marca_id'] == $m['id']) ? 'selected' : '' ?>>
                                                <?= esc($m['nome']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Modelo</label>
                                    <input type="text" name="modelo" class="form-control" value="<?= $veiculo ? esc($veiculo['modelo']) : '' ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Ano</label>
                                    <input type="number" name="ano" class="form-control" value="<?= $veiculo ? $veiculo['ano'] : '' ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Preço (R$)</label>
                                    <input type="number" step="0.01" name="preco" class="form-control" value="<?= $veiculo ? $veiculo['preco'] : '' ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Quilometragem</label>
                                    <input type="number" name="quilometragem" class="form-control" value="<?= $veiculo ? $veiculo['quilometragem'] : '' ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Câmbio</label>
                                    <select name="cambio" class="form-select">
                                        <option value="Manual" <?= ($veiculo && $veiculo['cambio'] == 'Manual') ? 'selected' : '' ?>>Manual</option>
                                        <option value="Automático" <?= ($veiculo && $veiculo['cambio'] == 'Automático') ? 'selected' : '' ?>>Automático</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Combustível</label>
                                    <select name="combustivel" class="form-select">
                                        <option value="Flex" <?= ($veiculo && $veiculo['combustivel'] == 'Flex') ? 'selected' : '' ?>>Flex</option>
                                        <option value="Gasolina" <?= ($veiculo && $veiculo['combustivel'] == 'Gasolina') ? 'selected' : '' ?>>Gasolina</option>
                                        <option value="Diesel" <?= ($veiculo && $veiculo['combustivel'] == 'Diesel') ? 'selected' : '' ?>>Diesel</option>
                                        <option value="Elétrico" <?= ($veiculo && $veiculo['combustivel'] == 'Elétrico') ? 'selected' : '' ?>>Elétrico</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="disponivel" <?= ($veiculo && $veiculo['status'] == 'disponivel') ? 'selected' : '' ?>>Disponível</option>
                                        <option value="vendido" <?= ($veiculo && $veiculo['status'] == 'vendido') ? 'selected' : '' ?>>Vendido</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">URL da Imagem</label>
                                <input type="text" name="imagem" class="form-control" value="<?= $veiculo ? esc($veiculo['imagem']) : '' ?>" placeholder="https://...">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Descrição</label>
                                <textarea name="descricao" class="form-control" rows="3"><?= $veiculo ? esc($veiculo['descricao']) : '' ?></textarea>
                            </div>

                            <button type="submit" class="btn btn-dark">Salvar</button>
                            <a href="<?= base_url('admin/veiculos') ?>" class="btn btn-secondary">Cancelar</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Catálogo de Veículos</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   </head>
   <body class="bg-light">
    <div class="container mt-5" style="max-width: 420px;">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-3 text-center">Cadastro de Vendedor</h4>

                <?php if (session()->getFlashdata('erro')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('erro') ?></div>
                <?php endif; ?>

                <form action="<?= base_url('cadastro') ?>" method="post">
                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" name="nome" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Senha</label>
                        <input type="password" name="senha" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Cadastrar</button>
                </form>

                <div class="mt-3 text-center">
                    <a href="<?= base_url('login') ?>">Já tenho conta</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

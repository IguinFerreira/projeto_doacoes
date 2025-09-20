<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?= isset($instituicao['id']) ? 'Editar Instituição' : 'Nova Instituição' ?></title>
    <link rel="stylesheet" href="/projeto_doacoes/css/style.css">
</head>
<body>

    <h2><?= isset($instituicao['id']) ? 'Editar Instituição' : 'Nova Instituição' ?></h2>

    <form method="POST">
        <label>Nome:</label>
        <input type="text" name="nome" value="<?= $instituicao['nome'] ?? '' ?>" required><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?= $instituicao['email'] ?? '' ?>" required><br>

        <button type="submit" class="btn">Salvar</button>
    </form>

    <?php if (!empty($erro)): ?>
        <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <p>
        <a class="btn" href="/projeto_doacoes/index.php?controller=Instituicao&action=listar">Voltar à lista</a> | 
        <a class="btn" href="/projeto_doacoes/index.php">🏠 Início</a>
    </p>

</body>
</html>

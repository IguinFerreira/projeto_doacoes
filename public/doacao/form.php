<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?= isset($doacao['id']) ? 'Editar Doação' : 'Nova Doação' ?></title>
    <link rel="stylesheet" href="/projeto_doacoes/css/style.css">
</head>
<body>

    <h2><?= isset($doacao['id']) ? 'Editar Doação' : 'Nova Doação' ?></h2>

    <form method="POST">
        <label>Descrição:</label>
        <input type="text" name="descricao" value="<?= $doacao['descricao'] ?? '' ?>" required><br>

        <label>Quantidade:</label>
        <input type="number" name="quantidade" value="<?= $doacao['quantidade'] ?? '' ?>" required><br>

        <label>Data da Doação:</label>
        <input type="date" name="data_doacao" value="<?= $doacao['data_doacao'] ?? '' ?>" required><br>

        <label>Doador:</label>
        <select name="doador_id" required>
            <?php foreach ($doadores as $d): ?>
                <option value="<?= $d['id'] ?>" <?= isset($doacao['doador_id']) && $doacao['doador_id'] == $d['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($d['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select><br>

        <label>Instituição:</label>
        <select name="instituicao_id" required>
            <?php foreach ($instituicoes as $i): ?>
                <option value="<?= $i['id'] ?>" <?= isset($doacao['instituicao_id']) && $doacao['instituicao_id'] == $i['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($i['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select><br>

        <button type="submit" class="btn">Salvar</button>
    </form>

    <?php if (!empty($erro)): ?>
        <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <p>
        <a class="btn" href="/projeto_doacoes/index.php?controller=Doacao&action=listar">Voltar à lista</a> | 
        <a class="btn" href="/projeto_doacoes/index.php">🏠 Início</a>
    </p>

</body>
</html>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Doações</title>
    <link rel="stylesheet" href="/projeto_doacoes/css/style.css">
</head>
<body>

    <h2>Lista de Doações</h2>

    <p>
        <a class="btn" href="/projeto_doacoes/index.php?controller=Doacao&action=criar">➕ Nova Doação</a> | 
        <a class="btn" href="/projeto_doacoes/index.php">🏠 Voltar ao Início</a>
    </p>

    <table>
        <tr>
            <th>ID</th>
            <th>Descrição</th>
            <th>Quantidade</th>
            <th>Data</th>
            <th>Doador</th>
            <th>Instituição</th>
            <th>Ações</th>
        </tr>
        <?php if (!empty($doacoes)): ?>
            <?php foreach ($doacoes as $doacao): ?>
                <tr>
                    <td><?= htmlspecialchars($doacao['id']) ?></td>
                    <td><?= htmlspecialchars($doacao['descricao']) ?></td>
                    <td><?= htmlspecialchars($doacao['quantidade']) ?></td>
                    <td><?= htmlspecialchars($doacao['data_doacao']) ?></td>
                    <td><?= htmlspecialchars($doacao['doador']) ?></td>
                    <td><?= htmlspecialchars($doacao['instituicao']) ?></td>
                    <td>
                        <a class="btn" href="/projeto_doacoes/index.php?controller=Doacao&action=editar&id=<?= $doacao['id'] ?>">✏️ Editar</a>
                        <a class="btn" href="/projeto_doacoes/index.php?controller=Doacao&action=deletar&id=<?= $doacao['id'] ?>" onclick="return confirm('Excluir esta doação?')">🗑️ Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="7">Nenhuma doação cadastrada.</td></tr>
        <?php endif; ?>
    </table>

</body>
</html>

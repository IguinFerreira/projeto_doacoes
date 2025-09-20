<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Instituições</title>
    <link rel="stylesheet" href="/projeto_doacoes/css/style.css">
</head>
<body>

    <h2>Lista de Instituições</h2>

    <p>
        <a class="btn" href="/projeto_doacoes/index.php?controller=Instituicao&action=criar">➕ Nova Instituição</a> | 
        <a class="btn" href="/projeto_doacoes/index.php">🏠 Voltar ao Início</a>
    </p>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Ações</th>
        </tr>
        <?php if (!empty($instituicoes)): ?>
            <?php foreach ($instituicoes as $i): ?>
                <tr>
                    <td><?= htmlspecialchars($i['id']) ?></td>
                    <td><?= htmlspecialchars($i['nome']) ?></td>
                    <td><?= htmlspecialchars($i['email']) ?></td>
                    <td>
                        <a class="btn" href="/projeto_doacoes/index.php?controller=Instituicao&action=editar&id=<?= $i['id'] ?>">✏️ Editar</a>
                        <a class="btn" href="/projeto_doacoes/index.php?controller=Instituicao&action=deletar&id=<?= $i['id'] ?>" onclick="return confirm('Excluir esta instituição?')">🗑️ Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">Nenhuma instituição cadastrada.</td></tr>
        <?php endif; ?>
    </table>

</body>
</html>

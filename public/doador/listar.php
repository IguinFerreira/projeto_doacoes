<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Doadores</title>
    <link rel="stylesheet" href="/projeto_doacoes/css/style.css">
</head>
<body>

    <h2>Lista de Doadores</h2>

    <p>
        <a class="btn" href="/projeto_doacoes/index.php?controller=Doador&action=criar">➕ Novo Doador</a> | 
        <a class="btn" href="/projeto_doacoes/index.php">🏠 Voltar ao Início</a>
    </p>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Ações</th>
        </tr>
        <?php if (!empty($doadores)): ?>
            <?php foreach ($doadores as $doador): ?>
                <tr>
                    <td><?= htmlspecialchars($doador['id']) ?></td>
                    <td><?= htmlspecialchars($doador['nome']) ?></td>
                    <td><?= htmlspecialchars($doador['email']) ?></td>
                    <td>
                        <a class="btn" href="/projeto_doacoes/index.php?controller=Doador&action=editar&id=<?= $doador['id'] ?>">✏️ Editar</a>
                        <a class="btn" href="/projeto_doacoes/index.php?controller=Doador&action=deletar&id=<?= $doador['id'] ?>" onclick="return confirm('Excluir este doador?')">🗑️ Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">Nenhum doador cadastrado.</td></tr>
        <?php endif; ?>
    </table>

</body>
</html>

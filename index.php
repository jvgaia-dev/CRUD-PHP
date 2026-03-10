<?php
$usuarios = json_decode(file_get_contents('data.json'), true) ?? [];
?>
<!DOCTYPE html>
<html>
<body>
    <h1>Usuários</h1>
    <a href="create.php">Novo usuário</a>
    <table border="1">
        <tr><th>ID</th><th>Nome</th><th>Email</th><th>Ações</th></tr>
        <?php foreach ($usuarios as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['nome']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td>
                <a href="edit.php?id=<?= $user['id'] ?>">Editar</a>
                <a href="delete.php?id=<?= $user['id'] ?>"
                   onclick="return confirm('Deletar?')">Deletar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
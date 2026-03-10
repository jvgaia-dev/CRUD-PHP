<?php
$usuarios = json_decode(file_get_contents('data.json'), true) ?? [];
$id = (int) $_GET['id'];
$index = array_search($id, array_column($usuarios, 'id'));

if ($index === false) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarios[$index]['nome']  = $_POST['nome'];
    $usuarios[$index]['email'] = $_POST['email'];
    file_put_contents('data.json', json_encode($usuarios, JSON_PRETTY_PRINT));
    header('Location: index.php');
    exit;
}

$user = $usuarios[$index];
?>
<form method="POST">
    Nome:  <input type="text" name="nome" value="<?= htmlspecialchars($user['nome']) ?>" required><br>
    Email: <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br>
    <button type="submit">Atualizar</button>
    <a href="index.php">Cancelar</a>
</form>
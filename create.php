<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarios = json_decode(file_get_contents('data.json'), true) ?? [];

    $novo = [
        'id'    => count($usuarios) ? max(array_column($usuarios, 'id')) + 1 : 1,
        'nome'  => $_POST['nome'],
        'email' => $_POST['email']
    ];

    $usuarios[] = $novo;
    file_put_contents('data.json', json_encode($usuarios, JSON_PRETTY_PRINT));
    header('Location: index.php');
    exit;
}
?>
<form method="POST">
    Nome:  <input type="text" name="nome" required><br>
    Email: <input type="email" name="email" required><br>
    <button type="submit">Salvar</button>
    <a href="index.php">Cancelar</a>
</form>
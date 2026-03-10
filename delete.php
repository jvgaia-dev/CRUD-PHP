<?php
$usuarios = json_decode(file_get_contents('data.json'), true) ?? [];
$id = (int) $_GET['id'];

$usuarios = array_values(array_filter($usuarios, fn($u) => $u['id'] !== $id));
file_put_contents('data.json', json_encode($usuarios, JSON_PRETTY_PRINT));
header('Location: index.php');
exit;
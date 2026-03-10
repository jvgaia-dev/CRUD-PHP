<?php
define('DB_FILE', __DIR__ . '/data.json');

function lerDados(): array {
    if (!file_exists(DB_FILE)) {
        file_put_contents(DB_FILE, '[]');
    }
    return json_decode(file_get_contents(DB_FILE), true) ?? [];
}

function salvarDados(array $dados): void {
    file_put_contents(DB_FILE, json_encode($dados, JSON_PRETTY_PRINT));
}

function proximoId(array $dados): int {
    return count($dados) ? max(array_column($dados, 'id')) + 1 : 1;
}

function buscarPorId(array $dados, int $id): int|false {
    return array_search($id, array_column($dados, 'id'));
}
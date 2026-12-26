<?php
// API REST de tarefas — PHP puro, persistência em tarefas.json
$arquivo = __DIR__ . '/tarefas.json';
header('Content-Type: application/json; charset=utf-8');

function ler(string $f): array {
    return file_exists($f) ? (json_decode(file_get_contents($f), true) ?? []) : [];
}
function salvar(string $f, array $dados): void {
    file_put_contents($f, json_encode($dados, JSON_PRETTY_PRINT), LOCK_EX);
}
function responder($dados, int $codigo = 200): void {
    http_response_code($codigo);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

$metodo = $_SERVER['REQUEST_METHOD'];
$caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$tarefas = ler($arquivo);

if ($caminho === '/tarefas' && $metodo === 'GET') responder($tarefas);

if ($caminho === '/tarefas' && $metodo === 'POST') {
    $corpo = json_decode(file_get_contents('php://input'), true);
    if (empty($corpo['titulo'])) responder(['erro' => 'titulo obrigatorio'], 422);
    $nova = ['id' => time(), 'titulo' => $corpo['titulo'], 'concluida' => false];
    $tarefas[] = $nova; salvar($arquivo, $tarefas);
    responder($nova, 201);
}

if (preg_match('#^/tarefas/(\d+)$#', $caminho, $m)) {
    $id = (int) $m[1];
    foreach ($tarefas as $i => $t) {
        if ($t['id'] === $id) {
            if ($metodo === 'PATCH') { $tarefas[$i]['concluida'] = true; salvar($arquivo, $tarefas); responder($tarefas[$i]); }
            if ($metodo === 'DELETE') { array_splice($tarefas, $i, 1); salvar($arquivo, $tarefas); responder(['ok' => true]); }
        }
    }
    responder(['erro' => 'tarefa nao encontrada'], 404);
}
responder(['erro' => 'rota nao encontrada'], 404);

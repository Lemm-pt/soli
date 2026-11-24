<?php
// API de ranking para o minijogo Bobinas. Compatível com PHP 7.0+.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('X-Content-Type-Options: nosniff');

function bobinas_responder($dados, $estado = 200) {
    http_response_code($estado);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}
function bobinas_ordenar($a, $b) {
    $pa = isset($a['pontos']) ? (int)$a['pontos'] : 0;
    $pb = isset($b['pontos']) ? (int)$b['pontos'] : 0;
    if ($pa === $pb) return 0;
    return ($pa > $pb) ? -1 : 1;
}

$metodo = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET';
$acao = isset($_GET['action']) ? $_GET['action'] : '';
if ($metodo !== 'POST' && !($metodo === 'GET' && $acao === 'ranking')) {
    bobinas_responder(array('error' => 'Método não permitido.'), 405);
}

// O ficheiro precisa de ser gravável pelo PHP. Nunca o publiques como download.
$caminho = __DIR__ . '/.bobinas_ranking.json';
$fp = @fopen($caminho, 'c+');
if ($fp === false) {
    bobinas_responder(array('error' => 'Não foi possível abrir o ficheiro de ranking. Verifica as permissões da pasta.'), 500);
}
if (!@flock($fp, LOCK_EX)) {
    fclose($fp);
    bobinas_responder(array('error' => 'Ranking temporariamente indisponível.'), 503);
}
rewind($fp);
$conteudo = stream_get_contents($fp);
$entradas = json_decode($conteudo === '' ? '[]' : $conteudo, true);
if (!is_array($entradas)) $entradas = array();

if ($metodo === 'GET') {
    usort($entradas, 'bobinas_ordenar');
    $ranking = array();
    foreach (array_slice($entradas, 0, 10) as $entrada) {
        if (isset($entrada['nome'], $entrada['pontos'])) {
            $ranking[] = array('nome' => $entrada['nome'], 'pontos' => (int)$entrada['pontos']);
        }
    }
    flock($fp, LOCK_UN);
    fclose($fp);
    bobinas_responder(array('ranking' => $ranking));
}

$corpo = file_get_contents('php://input');
if ($corpo === false || strlen($corpo) > 1024) {
    bobinas_responder(array('error' => 'Pedido inválido ou demasiado grande.'), 413);
}
$dados = json_decode($corpo, true);
if (!is_array($dados)) bobinas_responder(array('error' => 'Dados inválidos.'), 400);
$nome = isset($dados['nome']) ? trim((string)$dados['nome']) : '';
$pontos = isset($dados['pontos']) ? $dados['pontos'] : null;
if (!preg_match('/^[\p{L}\p{N} _.-]{2,20}$/u', $nome) || !is_int($pontos) || $pontos < 1 || $pontos > 60) {
    bobinas_responder(array('error' => 'Nome ou pontuação inválidos.'), 422);
}
$ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'unknown';
$chave = hash('sha256', $ip);
$agora = time();
foreach ($entradas as $entrada) {
    if (isset($entrada['ip'], $entrada['ts']) && $entrada['ip'] === $chave && $agora - (int)$entrada['ts'] < 20) {
        bobinas_responder(array('error' => 'Aguarda 20 segundos antes de guardar outra pontuação.'), 429);
    }
}
$entradas[] = array('nome' => $nome, 'pontos' => $pontos, 'ts' => $agora, 'ip' => $chave);
usort($entradas, 'bobinas_ordenar');
$entradas = array_slice($entradas, 0, 100);
$json = json_encode($entradas, JSON_UNESCAPED_UNICODE);
if ($json === false) bobinas_responder(array('error' => 'Erro ao preparar ranking.'), 500);
rewind($fp);
// Só truncar após preparar o JSON, para não apagar o ranking por erro de codificação.
if (!ftruncate($fp, 0) || fwrite($fp, $json) !== strlen($json) || !fflush($fp)) {
    flock($fp, LOCK_UN);
    fclose($fp);
    bobinas_responder(array('error' => 'Não foi possível guardar a pontuação.'), 500);
}
flock($fp, LOCK_UN);
fclose($fp);
bobinas_responder(array('ok' => true));

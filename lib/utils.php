
<?php
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function write_audit($type, $payload = []) {
    $row = [
        'ts' => date('c'),
        'type' => $type,
        'data' => $payload,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        'ua' => $_SERVER['HTTP_USER_AGENT'] ?? null,
    ];
    $dir = __DIR__ . '/../storage/logs';
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    $f = fopen($dir . '/audit.jsonl', 'a');
    if ($f) {
        fwrite($f, json_encode($row, JSON_UNESCAPED_UNICODE) . "\n");
        fclose($f);
    }
}

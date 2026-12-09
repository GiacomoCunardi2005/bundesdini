<?php

$path = rawurldecode(explode('?', $_SERVER['REQUEST_URI'], 2)[0]);
$method = $_SERVER['REQUEST_METHOD'];
$public = __DIR__ . '/public';

if (!str_starts_with($path, '/') || str_contains($path, "\\")
    || str_contains($path, "\0") || preg_match('~(?:^|/)\.~', $path)) {
    http_response_code(404);
    return;
}

if ($path === '/' || is_file($public . $path)) {
    return false;
}

if (!in_array($method, ['GET', 'HEAD'], true) || pathinfo($path, PATHINFO_EXTENSION) !== ''
    || str_starts_with($path, '/assets/') || str_starts_with($path, '/img/')) {
    http_response_code(404);
    return;
}

header('Content-Type: text/html; charset=UTF-8');
if ($method === 'GET') {
    readfile($public . '/index.html');
}

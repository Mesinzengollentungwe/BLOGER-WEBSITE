<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($uri === '/' || $uri === '') {
    chdir(__DIR__ . '/frontend');
    require __DIR__ . '/frontend/index.php';
    return true;
}
$path = __DIR__ . $uri;
if (is_file($path)) {
    return false;
}
return false;

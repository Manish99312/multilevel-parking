<?php
// Vercel ka single entry point: URL ke hisaab se sahi PHP file chalata hai
$appRoot = realpath(__DIR__ . '/..');
$uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if (substr($uri, -1) === '/') $uri .= 'index.php';
$target = realpath($appRoot . $uri);
if (!$target || strpos($target, $appRoot . DIRECTORY_SEPARATOR) !== 0 || substr($target, -4) !== '.php' || $target === __FILE__) {
    http_response_code(404); exit('Page not found');
}
$_SERVER['DOCUMENT_ROOT'] = $appRoot;
$_SERVER['SCRIPT_FILENAME'] = $target;
$_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = $uri;
ini_set('display_errors', '0');
require_once $appRoot . '/config.php';
require_once $appRoot . '/session.php';
chdir(dirname($target));
require $target;

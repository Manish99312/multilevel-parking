<?php
// Vercel par ye values Environment Variables se aati hain
define('DB_PORT', (int)(getenv('DB_PORT') ?: 3306));
define('DB_SSL', getenv('DB_SSL') === '1');
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'multilevel_parking');
// Project ka URL path apne aap nikalta hai (localhost folder ya live domain dono)
$root = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
$dir  = str_replace('\\', '/', __DIR__);
if (!defined('BASE')) define('BASE', ($root && stripos($dir, $root) === 0) ? rtrim(substr($dir, strlen($root)), '/') : '');

function db_connect() {
    mysqli_report(MYSQLI_REPORT_OFF);
    $c = mysqli_init();
    if (!@mysqli_real_connect($c, DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT, null, DB_SSL ? MYSQLI_CLIENT_SSL : 0)) die('Database Connection Failed');
    return $c;
}
require_once __DIR__ . '/theme.php';

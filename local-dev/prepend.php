<?php
/**
 * LOCAL DEVELOPMENT ONLY.
 * Loaded before every page by PHP's built-in server (see local-dev/start.sh).
 * Defines local DB settings BEFORE config.php runs, so config.php itself needs no change:
 * its own define() calls are ignored (constants can't be redefined) and its error_reporting(0) hides the notice.
 * Does nothing on the real server (only runs under `php -S`).
 */
if (PHP_SAPI !== 'cli-server') {
    return;
}

// config.php redirects to https when HTTPS is empty; '1' skips that redirect
// while header.php / Paginator.php (which check == "on") still build http:// links.
$_SERVER['HTTPS'] = '1';

$__port = isset($_SERVER['SERVER_PORT']) ? $_SERVER['SERVER_PORT'] : '8090';
define('WEB_URL', 'http://localhost:' . $__port . '/');
define('ROOT_PATH', dirname(__DIR__) . '/');

define('DB_HOSTNAME', '127.0.0.1:3307');
define('DB_USERNAME', 'bridge');
define('DB_PASSWORD', 'bridge');
define('DB_DATABASE', 'bridgekhco_Rented_db');

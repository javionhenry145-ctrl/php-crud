
<?php

define('DB_SERVER', getenv('DB_HOST'));
define('DB_USERNAME', getenv('DB_USER'));
define('DB_PASSWORD', getenv('DB_PASSWORD'));
define('DB_NAME', getenv('DB_NAME'));
define('DB_PORT', (int) getenv('DB_PORT'));

$ssl = getenv('DB_SSL') === '1';

$link = mysqli_init();

if ($ssl) {
    $caFile = __DIR__ . '/ca.pem';

    if (!is_file($caFile) || !is_readable($caFile)) {
        die("CA certificate is missing or unreadable at: " . $caFile);
    }

    $link->ssl_set(NULL, NULL, $caFile, NULL, NULL);
}

if (!$link->real_connect(
    DB_SERVER,
    DB_USERNAME,
    DB_PASSWORD,
    DB_NAME,
    DB_PORT,
    NULL,
    $ssl ? MYSQLI_CLIENT_SSL : 0
)) {
    die("Database connection failed: " . $link->connect_error);
}

?>

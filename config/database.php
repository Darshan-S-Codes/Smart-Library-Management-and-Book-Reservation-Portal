<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$DB_HOST = getenv('SMARTLIB_DB_HOST') ?: '127.0.0.1';
$DB_PORT = (int)(getenv('SMARTLIB_DB_PORT') ?: 3307);
$DB_USER = getenv('SMARTLIB_DB_USER') ?: 'root';
$DB_PASS = getenv('SMARTLIB_DB_PASS') ?: '';
$DB_NAME = getenv('SMARTLIB_DB_NAME') ?: 'smart_library';

try {
    $mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);
    $mysqli->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    http_response_code(500);
    $detail = 'Database error [' . $exception->getCode() . ']: ' . $exception->getMessage();
    exit($detail);
}

<?php

require_once __DIR__ . '/env.php';

loadEnv(dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env');

$hostname = env('DB_HOST', 'localhost');
$username = env('DB_USER', 'root');
$password = env('DB_PASSWORD', '');
$dbname = env('DB_NAME', 'starcertificatio_star');

mysqli_report(MYSQLI_REPORT_OFF);

$con = mysqli_connect($hostname, $username, $password, $dbname);

if (!$con) {
    error_log('MySQL connection failed: ' . mysqli_connect_error());
    http_response_code(503);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Database connection failed. Check that .env exists on the server with correct MySQL credentials (Hostinger hPanel → Databases).';
    exit();
}
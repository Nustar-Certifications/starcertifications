<?php

require_once __DIR__ . '/env.php';

loadEnv(dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env');

$hostname = env('DB_HOST', 'localhost');
$username = env('DB_USER', 'root');
$password = env('DB_PASSWORD', '');
$dbname = env('DB_NAME', 'starcertificatio_star');

$con = mysqli_connect($hostname, $username, $password, $dbname);

if (mysqli_connect_errno()) {
    echo 'Failed to connect to MySQL: ' . mysqli_connect_error();
    exit();
}
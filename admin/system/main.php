<?php

 

session_start();

date_default_timezone_set("Asia/Kolkata");



//set cookies

function verifyAdminPassword($password, $storedHash)
{
    if (password_verify($password, $storedHash)) {
        return true;
    }

    if (preg_match('/^[a-f0-9]{40}$/i', $storedHash)) {
        return hash_equals(strtolower($storedHash), sha1($password));
    }

    return false;
}

function adminPasswordNeedsUpgrade($password, $storedHash)
{
    if (!password_verify($password, $storedHash)) {
        return true;
    }

    return password_needs_rehash($storedHash, PASSWORD_DEFAULT);
}

function createToken($length = 12) {

    $characters = 'qwertyuioplkjhgfdsazxcvbnmMNBVCXZASDFGHJKLPOIUYTREWQ0987654321';

    $charactersLength = strlen($characters);

    $randomString = '';

    for ($i = 0; $i < $length; $i++) {

        $randomString .= $characters[rand(0, $charactersLength - 1)];

    }

    return $randomString;

}



//include files

 
require_once __DIR__ . '/env.php';
require_once 'db.php';

$appUrl = env('APP_URL', 'http://localhost/starcertification/');
$appUrl = rtrim($appUrl, '/') . '/';
define('base_url', $appUrl);



$current_url = @$_SERVER['PHP_SELF'];

$current_page = basename($current_url);

if ($current_page != 'login.php') {

    require_once 'session_check.php';

}












<?php

require_once '../admin/system/main.php';

if (!empty($_POST['username']) && !empty($_POST['password'])) {

    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM r_control 
              WHERE username='$username' 
              LIMIT 1";

    $result = mysqli_query($con, $query);

        $row = mysqli_fetch_assoc($result);
        // echo json_encode($row);
        // die;
    if ($result && mysqli_num_rows($result) == 1) {


 
        if (verifyAdminPassword($password, $row['password'])) {

            if (adminPasswordNeedsUpgrade($password, $row['password'])) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $id = (int) $row['id'];
                mysqli_query(
                    $con,
                    "UPDATE r_control SET password='" . mysqli_real_escape_string($con, $newHash) . "' WHERE id=$id"
                );
            }

            $cookiesToken = bin2hex(random_bytes(16));
            setcookie('adminLogin', $cookiesToken, time() + 86400, "/");

            $currentTime = date('Y-m-d H:i:s');

            mysqli_query(
                $con,
                "UPDATE r_control 
                 SET lastLogin='$currentTime', cookiesToken='$cookiesToken' 
                 WHERE id='{$row['id']}'"
            );

            $_SESSION['username'] = $username;
            $_SESSION['admin_id'] = $row['id'];

            $json = [
                'status' => true,
                'message' => 'logged in',
                'dialogMsg' => 'Welcome admin please wait for dashboard',
                'redirect' => base_url . 'admin'
            ];

        } else {
            $json = ['status' => false, 'message' => 'Invalid username or password'];
        }

    } else {
        $json = ['status' => false, 'message' => 'Invalid username or password'];
    }

} else {
    $json = ['status' => false, 'message' => 'Username and password required'];
}

echo json_encode($json);

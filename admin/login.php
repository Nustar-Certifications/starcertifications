<?php
require_once './system/main.php';


if (isset($_SESSION['username'])) {
    echo "<script>window.location='dashboard.php'</script>";
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!empty($_POST['username']) && !empty($_POST['password'])) {

        $username = trim($_POST['username']);
        $password = $_POST['password'];

        
        $stmt = $con->prepare("SELECT id, username, password FROM r_control WHERE username=? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

           
            if (verifyAdminPassword($password, $user['password'])) {

               
                if (adminPasswordNeedsUpgrade($password, $user['password'])) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $updateHash = $con->prepare("UPDATE r_control SET password=? WHERE id=?");
                    $updateHash->bind_param("si", $newHash, $user['id']);
                    $updateHash->execute();
                }

               
                $cookiesToken = bin2hex(random_bytes(32));
                setcookie("adminLogin", $cookiesToken, time() + 86400, "/", "", false, true);

                $currentTime = date('Y-m-d H:i:s');

                
                $updateStmt = $con->prepare("UPDATE r_control SET lastLogin=?, cookiesToken=? WHERE id=?");
                $updateStmt->bind_param("ssi", $currentTime, $cookiesToken, $user['id']);
                $updateStmt->execute();

                
                session_regenerate_id(true);

                $_SESSION['username'] = $user['username'];
                $_SESSION['admin_id'] = $user['id'];

                // Redirect
                echo "<script>window.location='dashboard.php'</script>";
                exit;

            } else {
                $error = "Invalid username or password.";
            }

        } else {
            $error = "Invalid username or password.";
        }

    } else {
        $error = "Username and password are required.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Control Login</title>
    <?php include './parts/head.php'; ?>
</head>

<body class="hold-transition login-page">

<div class="login-box">

    <div class="login-logo">
        <a href="#"><b>Star</b>ISO</a>
    </div>

    <div class="login-box-body">
        <p class="login-box-msg">Sign in to start your session</p>

        <?php if (!empty($error)) { ?>
            <div class="alert alert-danger">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form action="" method="post">

            <div class="form-group">
                <input type="email"
                       name="username"
                       class="form-control"
                       placeholder="Enter your email"
                       required>
            </div>

            <div class="form-group">
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Enter your password"
                       required>
            </div>

            <div class="row">
                <div class="col-xs-4">
                    <button type="submit"
                            class="btn btn-primary btn-block btn-flat">
                        Sign In
                    </button>
                </div>
            </div>

        </form>

    </div>

</div>

<?php require_once './parts/footer_script.php'; ?>

</body>
</html>
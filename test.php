<?php
session_start();

if (!empty($_SESSION['userData'])) {
    header('location: home.php');
    
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $error_arr      = [];
    $inputUserName  = $_POST['username'];
    $inputpassword  = $_POST['password'];

    if (empty($inputUserName)) {
        $error_arr['username'] = "UserName Is Requerid";
    }
    if (empty($inputpassword)) {
        $error_arr['password'] = "Password Is Requerid";
    }

    // Data from DataBase
    $username = "Mahmmoud";
    $password = "0599925621";

    if (empty($error_arr)) {
        if (strtolower($username) == strtolower($inputUserName) && $password == $inputpassword) {
            header('location: home.php');
            $_SESSION['userData'] = $inputUserName;
            exit;
        } else {
            $error_arr['login'] = "أسم المستخدم أو كلمة المرور غير صحيحة!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>تسجيل الدخول</title>
</head>

<body style="background: linear-gradient(to right, #845bae, #1562c87d);">
    <div class="login-container">
        <h2>تسجيل الدخول</h2>

        <?php if (isset($error_arr['login'])): ?>
            <div class="error"><?= $error_arr['login'] ?></div>
        <?php endif; ?>

        <form action="test.php" method="post">
            <input type="text" name="username" placeholder="اسم المستخدم">
            <?php if (isset($error_arr['username'])): ?>
                <div class="error"><?= $error_arr['username'] ?></div>
            <?php endif; ?>

            <input type="password" name="password" placeholder="كلمة المرور">
            <?php if (isset($error_arr['password'])): ?>
                <div class="error"><?= $error_arr['password'] ?></div>
            <?php endif; ?>

            <input type="submit" value="دخول">
        </form>
    </div>
</body>

</html>
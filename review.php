<?php
session_start();

// if (!empty($_SESSION['userData'])) {
//     header('location: home.php');
// }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];
    $inputUserName = $_POST['username'];
    $inputPassword = $_POST['password'];

    if (empty($inputUserName)) {
        $errors["username"] = "Requerid";
    }

    if (empty($inputPassword)) {
        $errors["password"] = "Requerid";
    }
    //From DB.
    $user_name = "Abed";
    $user_password = "123456";

    if (empty($errors)) {
        if (strtolower($user_name) == strtolower($inputUserName) && $user_password == $inputPassword) {
            header('LOCATION: home.php');
            $_SESSION['userData'] = $inputUserName;
            exit;
        } else {
            $errors['login'] = "اسم المستخدم أو كلمة المرور غير صحيحة";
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

<body>
    <div class="login-container">
        <h2>تسجيل الدخول</h2>
        <?php if (isset($errors['login'])): ?>
            <div class="error"><?= $errors['login'] ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['loginFaild'])): ?>
            <div class="error"><?= $_SESSION['loginFaild'] ?></div>
            <?php unset($_SESSION['loginFaild']);
            ?>
        <?php endif; ?>

        <form action="review.php" method="post">
            <input type="text" name="username" placeholder="اسم المستخدم" value="<?= isset($_POST['username']) ?  $_POST['username'] : '' ?>">
            <?php if (isset($errors['username'])): ?>
                <div class="error"><?= $errors['username']  ?></div>
            <?php endif; ?>
            <input type="password" name="password" placeholder="كلمة المرور">
            <?php if (isset($errors['password'])): ?>
                <div class="error"><?= $errors['password']   ?></div>
            <?php endif; ?>
            <input type="submit" value="دخول">
        </form>
    </div>
</body>

</html>
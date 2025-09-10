<?php
session_start();
include('DataBase/dbConnection.php');
$user_name = $_POST['username'] ?? "";
$user_age = $_POST['age'] ?? "";
$user_password = $_POST['password'] ?? "";

function uploadFile($user_name)
{
    if (isset($_FILES['user_image']) && !empty($_FILES['user_image']['name'])) {
        $tmp = $_FILES['user_image']['tmp_name'];
        $fileName = $_FILES['user_image']['name'];
        $ext = pathinfo($fileName, PATHINFO_EXTENSION);
        $newName = uniqid($user_name, true) . "." . $ext;
        move_uploaded_file($tmp, "imagesUploads/" . $newName);
        return $newName;
    } else {
        return false;
    }
}

// if (isset($_POST['username'])) {
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // if (isset($_POST['submit'])) {
    $error = [];

    $newName  = uploadFile($user_name);
    if (!$newName) {
        $error['user_image'] = "User Image Is Required ";
    }

    if (empty($user_name)) {
        $error['username'] = "UserName Is Required ";
    }


    if (empty($user_age)) {
        $error['age'] = "UserAge Is Required ";
    }

    if (empty($user_password)) {
        $error['password'] = "UserPassword Is Required ";
    } elseif (strlen($user_password) < 8) {
        $error['password'] = "Password must be at least 8 characters";
    }

    if (empty($error)) {
        mysqli_begin_transaction($con);
        try {
            $hashed_password = sha1($user_password);
            $query = "INSERT INTO `users` (`username`,`age`,`password`,`user_image`) VALUES ('$user_name','$user_age','$hashed_password','$newName')";
            $result = mysqli_query($con, $query);
            if ($result) {
                // $error['success'] = "User Added Successfully";
                $_SESSION['success'] = "User Added Successfully";
                header('LOCATION: home.php');

                $last_id = mysqli_insert_id($con);
                $userQuery = "SELECT id, username, age, user_image FROM users WHERE id = $last_id";
                $userResult = mysqli_query($con, $userQuery);
                $userData = mysqli_fetch_assoc($userResult);
                $_SESSION['user_data'] = $userData;
                mysqli_commit($con);
            } else {
                throw new Exception("Insert query failed");
            }
        } catch (\Throwable $th) {
            mysqli_rollback($con);
            $error['error'] = "Transaction failed! Rolled back. Error: " . $th->getMessage();
        }
            mysqli_close($con);
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Insert Data</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php if (isset($error['success'])): ?>
        <div class="success-msg"><?= $error['success'] ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="success-msg"><?= $_SESSION['success'] ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($error['error'])): ?>
        <div class="error"><?= $error['error'] ?></div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <input type="text" name="username" placeholder="username" value="<?= $user_name ?>">
        <?php if (isset($error['username'])): ?>
            <div class="error"><?= $error['username'] ?></div>
        <?php endif ?>
        <input type="password" name="password" placeholder="Password">
        <?php if (isset($error['password'])): ?>
            <div class="error"><?= $error['password'] ?></div>
        <?php endif ?>

        <input type="file" name="user_image" placeholder="user_image">
        <?php if (isset($error['user_image'])): ?>
            <div class="error"><?= $error['user_image'] ?></div>
        <?php endif ?>


        <input type="text" name="age" placeholder="age" value="<?= $user_age ?>">
        <?php if (isset($error['age'])): ?>
            <div class="error"><?= $error['age'] ?></div>
        <?php endif ?>


        <input type="submit" name="submit" value="Insert">
    </form>
</body>

</html>
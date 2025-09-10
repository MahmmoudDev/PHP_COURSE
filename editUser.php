<?php
include("DataBase/dbConnection.php");
session_start();
if (isset($_POST['user_id'])) {
    $user_id = (int)$_POST['user_id'];
    // $query = "SELECT * FROM `users` WHERE id = $user_id";
    // $result  = mysqli_query($con, $query);
    // $row = mysqli_fetch_assoc($result);

    $stmt = $con->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Update <?= $row['username'] ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <form action="updateUser.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="user_id" value="<?= $row['id'] ?>">

        <input type="text" name="username" placeholder="username" value="<?= $row['username'] ?>">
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

        <?php if (!empty($row['user_image'])): ?>
            <img src="imagesUploads/<?= $row['user_image'] ?>" width="150px">
        <?php else: ?>
            <img src="" width="150px" alt="NO Image HERE">
        <?php endif; ?>

        <input type="text" name="age" placeholder="age" value="<?= $row['age'] ?>">
        <?php if (isset($error['age'])): ?>
            <div class="error"><?= $error['age'] ?></div>
        <?php endif ?>

        <input type="submit" name="update" value="Update">
    </form>
</body>

</html>
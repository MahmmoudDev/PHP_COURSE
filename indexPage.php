<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $age = $password = "";
    $errors = [];

    if (empty($_POST['username'])) {
        // $errors += ['Username is required'];
        $errors['username'] = "Username is required";
    }

    if (empty($_POST['age'])) {
        // $errors += ['age is required'];
        $errors['age'] = "age is required";
    }

    if (empty($errors)) {

        echo "<h3 style='color:green;'>Form submitted successfully</h3>";

        $_SESSION['userName'] = $_POST['username'];
        // session_destroy();
        echo $_SESSION['userName'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Html Form</title>
    <style>
        .error {
            color: red;
            font-size: 14px;
            margin: 5px 0;

        }
    </style>

</head>

<body>

    <h1>Inputs</h1>
    <form action="indexPage.php" method="post">
        <input type="text" name="username" placeholder="eg.Example">
        <?php
        if (isset($errors['username'])): ?>
            <div class="error"><?= $errors['username'] ?></div>
        <?php endif ?>

        <input type="text" name="age" placeholder="eg.25">
        <?php
        if (isset($errors['age'])) {
            echo "<div class='error'>" . $errors['age'] . "</div>";
        }
        ?>
        <input type="password" name="password">
        <?php
        if (isset($errors['age'])) {
            echo "<div class='error'>" . $errors['age'] . "</div>";
        }
        ?>
        <button type="submit">Send</button>
    </form>
</body>

</html>
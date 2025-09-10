<?php
include("DataBase/dbConnection.php");
session_start();
// if (isset($_GET['user_id'])) {
//     $user_id = (int)$_GET['user_id'];
//     $deleteQuery = "DELETE FROM `users` WHERE `id` = $user_id";
//     unset($_SESSION['user_name']);
//     $result = mysqli_query($con, $deleteQuery);
//     if ($result) {
//         $_SESSION['success'] = "User Deleted Successfully";
//         header("location: home.php");
//         exit;
//     } else {
//         $_SESSION['error'] = "Error";
//         header("Location: home.php");
//         exit;
//     }
// }


if (isset($_POST['user_id'])) {
    $user_id = (int)$_POST['user_id'];

    $res = mysqli_query($con, "SELECT user_image FROM users WHERE id=$user_id");
    $row = mysqli_fetch_assoc($res);
    if ($row && !empty($row['user_image'])) {
        unlink("imagesUploads/" . $row['user_image']);
    }

    $deleteQuery = "DELETE FROM `users` WHERE `id` = $user_id";
    $result = mysqli_query($con, $deleteQuery);
    if ($result) {
        $_SESSION['success'] = "User Deleted Successfully";
        if (isset($_SESSION['user_data']) && $_SESSION['user_data']['id'] == $user_id) {
            unset($_SESSION['user_data']);
        }
        header("location: phpWithDB.php");
        exit;
    } else {
        $_SESSION['error'] = "Error";
        header("Location: phpWithDB.php");
        exit;
    }
}

    <?php
    include("DataBase/dbConnection.php");
    session_start();
    if (isset($_POST['update'])) {
        $user_id = intval($_POST['user_id']); // integer
        $username = $_POST['username'];
        $age = $_POST['age'];
        $password = $_POST['password'] ?? null;

        $image_name = null;
        if (isset($_FILES['user_image']) && !empty($_FILES['user_image']['name'])) {
            $tmp = $_FILES['user_image']['tmp_name'];
            $ext = pathinfo($_FILES['user_image']['name'], PATHINFO_EXTENSION);
            $image_name = uniqid($username, true) . "." . $ext;
            move_uploaded_file($tmp, "imagesUploads/" . $image_name);
        }

        $fields = [];
        if (!empty($username)) {
            $fields[] = "username='$username'";
        }

        if (!empty($age)) {
            $fields[] = "age=" . intval($age);
        }

        if (!empty($password)) {
            $hashedPassword = md5($password);
            $fields[] = "password='$hashedPassword'";
        }

        if (!empty($imageName)) {
            $fields[] = "user_image='$imageName'";
        }

        if (!empty($fields)) {
            $query = "UPDATE users SET " . implode(", ", $fields) . " WHERE id=$user_id";
            $res = mysqli_query($con, $query);
            if ($res) {
                $_SESSION['success'] = "User updated successfully!";
                header("location: home.php");
            } else {
                $_SESSION['error'] = "Update failed: " . mysqli_error($con);
            }
        } else {
            $_SESSION['error'] = "No fields to update!";
        }
    }
    ?>
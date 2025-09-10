<?php
session_start();

// if (!empty($_SESSION['userData'])) {
//     echo 'Welcome ' . '<h1>' . $_SESSION['userData'] . '</h1>' . '<br>';
//     echo '<a href="logout.php">LOGOUT</a>';
// } else {
//     $_SESSION['loginFaild'] = "Please Login First";
//     header('LOCATION: review.php');
// }

if (!empty($_SESSION['user_data']['username'])) {
    echo 'Welcome ' . '<h1>' . $_SESSION['user_data']['username'] . '</h1>' . '<br>';
    echo '<a href="logout.php">LOGOUT</a>';
} else {
    header('LOCATION: phpWithDB.php');
}

// to get the data from datbase
include('DataBase/dbConnection.php');
$query = "SELECT * FROM `users`";
// $query = "SELECT * FROM `users` where age < 25";
$result = mysqli_query($con, $query);

$rows = [];
while ($data = mysqli_fetch_assoc($result)) {
    $rows[] = $data;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Show Data</title>
</head>

<body>
    <h2>Simple Table Example</h2>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="success-msg"><?= $_SESSION['success'] ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="error"><?= $_SESSION['error'] ?></div>
        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>

            <?php
            foreach ($rows as $key => $item): ?>
                <!-- // echo "
                //  <tr>
                //   <td>$item[id]</td>
                //   <td>$item[username]</td>
                //   <td>$item[age]</td>
                //   <td><img src='imagesUploads/{$item['user_image']}' width='100px' alt='User Image'></td>
                //   <td><a href ='' value='$item[id]'>Delete</td>
                //  </tr>
                // ";
                 -->
                <tr>
                    <td><?= $item['id'] ?></td>
                    <td><?= $item['username'] ?></td>
                    <td><?= $item['age'] ?></td>
                    <td><img src="imagesUploads/<?= $item['user_image'] ?>" alt="User Image" width="60"></td>
                    <td><a href="deleteUser.php?user_id=<?= $item['id'] ?>">Deleteeeee</a></td>
                    <!-- <td><a href="updateUser.php?user_id=">Edit</a></td> -->
                    <td>
                        <form method="POST" action="deleteUser.php" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?= $item['id'] ?>">
                            <button type="submit">Delete</button>
                        </form>

                        <form method="POST" action="editUser.php" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?= $item['id'] ?>">
                            <button type="submit">Edit</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>
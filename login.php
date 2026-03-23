<!-- Made by Austin Phasukyued -->
<?php
include 'db.php';
$username = mysqli_real_escape_string($db, $_POST['username']);
$password = $_POST['password'];

$query = "SELECT user_id, password FROM UserCredentials WHERE username='$username'";
$result = mysqli_query($db, $query);
if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    if ($password === $row['password']) {
        session_start();
        $_SESSION['user_id'] = $row['user_id'];
        header('Location: index.php');
    } else {
        echo "Invalid password";
    }
} else {
    echo "User not found";
}
mysqli_close($db);
?>
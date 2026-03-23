<!-- Made by Mehak Ahuja -->
<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT full_name, email, dietary_info, favorite_recipe FROM UserProfile WHERE user_id = '$user_id'";
$result = mysqli_query($db, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="recipesearch.html">Discover Recipes</a></li>
            <li><a href="submit.php">Submit Recipes</a></li>
            <li><a href="profile.php">Update Profile</a></li>
            <li><a href="logout.php">Log Out</a></li>
        </ul>
    </nav>
    <div class="profile-container">
        <?php
        if ($row = mysqli_fetch_assoc($result)) {
            echo "<h1>Profile Information</h1>";
            echo "<p><strong>Full Name:</strong> " . htmlspecialchars($row['full_name']) . "</p>";
            echo "<p><strong>Email:</strong> " . htmlspecialchars($row['email']) . "</p>";
            echo "<p><strong>Dietary Information:</strong> " . htmlspecialchars($row['dietary_info']) . "</p>";
            echo "<p><strong>Favorite Recipe:</strong> " . htmlspecialchars($row['favorite_recipe']) . "</p>";
        } else {
            echo "<p>No profile information found.</p>";
        }
        ?>
    </div>
    <?php mysqli_close($db); ?>
</body>
</html>
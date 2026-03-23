<!-- Made by Mehak Ahuja -->
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit();
}

include 'db.php';
$user_id = $_SESSION['user_id'];

$query = "SELECT full_name, email, dietary_info, favorite_recipe FROM UserProfile WHERE user_id = '$user_id'";
$result = mysqli_query($db, $query);
$userData = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="styles.css">
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/prototype/1.7.3.0/prototype.js"></script>
<script src = "favRecipieSuggest.js"></script>
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="recipesearch.html">Discover Recipes</a></li>
            <li><a href="submit.php">Submit Recipes</a></li>
            <li><a href="profile_view.php">View Profile</a></li>
<li><a href="logout.php">Log Out</a></li>
        </ul>
    </nav>
    <div class="container profile-container">
        <h2>User Profile</h2>
        <form id="profileForm" action="update_profile.php" method="post">
            <div class="form-group">
                <label for="fullName">Full Name:</label>
                <input type="text" id="fullName" name="fullName" placeholder="Your full name" value="<?php echo htmlspecialchars($userData['full_name']); ?>">
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Your email address" value="<?php echo htmlspecialchars($userData['email']); ?>">
            </div>
            <div class="form-group">
                <label for="dietaryInfo">Dietary Information:</label>
                <textarea id="dietaryInfo" name="dietaryInfo" placeholder="Any dietary preferences or restrictions"><?php echo htmlspecialchars($userData['dietary_info']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="favoriteRecipe">Favorite Recipe:</label>
                <input type="text" id="favoriteRecipe" name="favoriteRecipe" placeholder="Your favorite recipe" value="<?php echo htmlspecialchars($userData['favorite_recipe']); ?>">
            </div>
<div class="form-group">
                <label for="favoriteRecipe">Favorite Recipe Suggestions:</label>
                <input type="text" id="favoriteRecipeSuggestions" name="favoriteRecipeSuggestions">
            </div>
            <input style = "background-color: pink;" id = "submitBut" type="submit" value="Update Profile">
        </form>
    </div>
</body>
</html>
<!-- Made by everyone -->
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Finder</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="recipesearch.html">Discover Recipes</a></li>
            <li><a href="submit.php">Submit Recipes</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="profile.php">Profile</a></li>
            <?php else: ?>
                <li><a href="login.html">Log In/Sign Up</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <section class="featured-recipes">
        <?php
        include 'db.php';
        $query = "SELECT recipe_id, title, image_url, description FROM RecipeSubmissions";
        $result = mysqli_query($db, $query);

        while ($row = mysqli_fetch_assoc($result)) {
            echo '<div class="recipe-card">';
            echo '<img src="' . htmlspecialchars($row['image_url']) . '" alt="Recipe Image">';
            echo '<h3>' . htmlspecialchars($row['title']) . '</h3>';
            echo '<p>' . substr(htmlspecialchars($row['description']), 0, 100) . '...</p>';
            echo '<a href="recipe.php?id=' . $row['recipe_id'] . '">View Recipe</a>';
            echo '</div>';
        }
        mysqli_close($db);
        ?>
    </section>
</body>
</html>
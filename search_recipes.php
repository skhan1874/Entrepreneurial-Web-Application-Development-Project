<!-- Made by Saif Khan -->
<?php
include 'db.php';
session_start();

$search_text = mysqli_real_escape_string($db, $_POST['q']);
$ingredients = mysqli_real_escape_string($db, $_POST['ingredients']);
$description = mysqli_real_escape_string($db, $_POST['description']); 
$cooking_steps = mysqli_real_escape_string($db, $_POST['cooking_steps']);

$query = "SELECT * FROM RecipeSubmissions WHERE 1=1";

if (!empty($search_text)) {
    $query .= " AND (title LIKE '%$search_text%' OR description LIKE '%$search_text%')";
}
if (!empty($ingredients)) {
    $query .= " AND ingredients LIKE '%$ingredients%'";
}
if (!empty($description)) {
    $query .= " AND description LIKE '%$description%'";
}
if (!empty($cooking_steps)) {
    $query .= " AND cooking_steps LIKE '%$cooking_steps%'";
}

$result = mysqli_query($db, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Search Results</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="recipesearch.html">Discover Recipes</a></li>
        <li><a href="submit.php">Submit Recipes</a></li>
    </ul>
</nav>
<div class="search-results">
    <?php
    if (!$result) {
        echo "<p>Error in query: " . mysqli_error($db) . "</p>";
    } elseif (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div class='recipe-card'>";
            echo "<a href='recipe.php?id=" . $row['recipe_id'] . "'>";
            echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
            echo "</a>";
            echo "<p>" . htmlspecialchars($row['description']) . "</p>";
            echo "<p>" . htmlspecialchars($row['cooking_steps']) . "</p>";
            echo "<img src='" . htmlspecialchars($row['image_url']) . "' alt='Recipe Image' style='max-width: 100%; height: auto;'>";
            echo "</div>";
        }
    } else {
        echo "<p>No recipes found.</p>";
    }
    ?>
</div>
<?php mysqli_close($db); ?>
</body>
</html>
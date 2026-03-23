<!-- Made by Janet Morakinyo -->
<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header('Location: login.html');
    exit();
}

$recipe_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Feedback</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Recipe Feedback</h2>
        <form action="submit_feedback.php" method="POST">
            <input type="hidden" name="recipe_id" value="<?php echo $recipe_id; ?>">
            <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
            <div>
                <label for="rating">Rate this recipe:</label>
                <select name="rating" id="rating">
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                </select>
            </div>
            <div>
                <label for="comment">Comment:</label>
                <textarea id="comment" name="comment"></textarea>
            </div>
            <input type="submit" value="Submit Feedback">
        </form>
    </div>
</body>
</html>
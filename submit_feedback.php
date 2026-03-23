<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo 'You must be logged in to submit feedback.';
    exit();
}

include 'db.php';

if (isset($_POST['recipe_id'], $_POST['user_id'], $_POST['rating'], $_POST['comment']) && !empty($_POST['recipe_id']) && !empty($_POST['user_id']) && !empty($_POST['rating']) && $_POST['comment'] !== '') {
    $recipe_id = intval($_POST['recipe_id']);
    $user_id = intval($_POST['user_id']);
    $rating = intval($_POST['rating']);
    $comment = mysqli_real_escape_string($db, $_POST['comment']);

    $query = "INSERT INTO RecipeFeedback (user_id, recipe_id, rating, comment) VALUES ($user_id, $recipe_id, $rating, '$comment')";
    $result = mysqli_query($db, $query);

    if ($result) {
        echo "success";
    } else {
        echo "Error submitting feedback: " . mysqli_error($db);
    }
} else {
    echo "Please fill in all required fields.";
}

mysqli_close($db);
?>
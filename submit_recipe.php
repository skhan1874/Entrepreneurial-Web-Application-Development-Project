<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

$user_id = $_SESSION['user_id'];
$title = mysqli_real_escape_string($db, $_POST['title']);
$description = mysqli_real_escape_string($db, $_POST['description']);
$ingredients = mysqli_real_escape_string($db, $_POST['ingredients']);
$cooking_steps = mysqli_real_escape_string($db, $_POST['cooking_steps']);
$image_url = mysqli_real_escape_string($db, $_POST['image_url']);

if (empty($title) || empty($description) || empty($ingredients) || empty($cooking_steps)) {
    header('Location: submit.php');
    exit;
}

if (!preg_match("/\b(?:https?):\/\/\S+(?:png|jpg|jpeg|gif)\b/i", $image_url)) {
    header('Location: submit.php');
    exit;
}

$query = "INSERT INTO RecipeSubmissions (user_id, title, description, ingredients, cooking_steps, image_url) VALUES ('$user_id', '$title', '$description', '$ingredients', '$cooking_steps', '$image_url')";

if (mysqli_query($db, $query)) {
    header('Location: index.php');
    exit;
} else {
    echo "Error: " . mysqli_error($db);
}

mysqli_close($db);
?>
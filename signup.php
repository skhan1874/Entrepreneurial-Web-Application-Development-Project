<?php
include 'db.php';
session_start();

// Check if form fields are set and not empty
if (isset($_POST['username'], $_POST['email'], $_POST['password']) && 
    !empty($_POST['username']) && !empty($_POST['email']) && !empty($_POST['password'])) {

    // Escape user inputs to prevent SQL injection
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = mysqli_real_escape_string($db, $_POST['password']);
    $email = mysqli_real_escape_string($db, $_POST['email']);

    // Insert user credentials into UserCredentials table
    $query = "INSERT INTO UserCredentials (username, password, email) VALUES ('$username', '$password', '$email')";
    if (mysqli_query($db, $query)) {
        // Get the user ID of the inserted record
        $user_id = mysqli_insert_id($db);

        // Insert default user profile values into UserProfile table
        $profileQuery = "INSERT INTO UserProfile (user_id, email, full_name, dietary_info, favorite_recipe) VALUES ($user_id, '$email', '', '', '')";
        if (mysqli_query($db, $profileQuery)) {
            // Set user session and redirect to index.php
            $_SESSION['user_id'] = $user_id;
            header('Location: index.php');
        } else {
            echo "Error initializing user profile: " . mysqli_error($db);
        }
    } else {
        echo "Error signing up: " . mysqli_error($db);
    }
} else {
    echo "All fields are required.";
}

mysqli_close($db);
?>
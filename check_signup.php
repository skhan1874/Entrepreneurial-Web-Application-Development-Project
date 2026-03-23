<?php
include 'db.php';
session_start();

// Get the username parameter from the POST request
$username = mysqli_real_escape_string($db, preg_replace('/[^a-zA-Z0-9]/', '', $_POST['username']));

// Lookup username in the UserCredentials table
$query = "SELECT * FROM UserCredentials WHERE username='$username'";
$result = mysqli_query($db, $query);

// Check if the username exists and set the response accordingly
if (mysqli_num_rows($result) > 0) {
    $response = "taken";
} else {
    $response = "available";
}

// Output the response
echo $response;

mysqli_close($db);
?>
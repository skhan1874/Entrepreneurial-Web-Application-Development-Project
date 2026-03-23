<?php
include 'db.php';

if(isset($_POST['title'])){
    $title = mysqli_real_escape_string($db, $_POST['title']);
    $query = "SELECT * FROM RecipeSubmissions WHERE title='$title'";
    $result = mysqli_query($db, $query);

    if(mysqli_num_rows($result) > 0){
        echo "exists";
    } else {
        echo "available";
    }
}

mysqli_close($db);
?>
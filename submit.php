<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Recipe</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://ajax.googleapis.com/ajax/libs/prototype/1.7.3.0/prototype.js"></script>
    <script>
        var titleAvailable = false;

        function validateForm() {
            var title = document.forms["recipeForm"]["title"].value;
            var description = document.forms["recipeForm"]["description"].value;
            var ingredients = document.forms["recipeForm"]["ingredients"].value;
            var cooking_steps = document.forms["recipeForm"]["cooking_steps"].value;
            var image_url = document.forms["recipeForm"]["image_url"].value;

            if (title == "" || description == "" || ingredients == "" || cooking_steps == "" || image_url == "") {
                alert("All fields must be filled out");
                return false;
            }

            if (!titleAvailable) {
                alert("Recipe name already exists");
                return false;
            }

            return true;
        }

        function checkRecipeName() {
            var title = $('title').value;
            new Ajax.Request('check_recipe_name.php', {
                method: 'post',
                parameters: { title: title },
                onSuccess: function(response) {
                    var titleErrorElement = $('titleError');
                    if (response.responseText.trim() == "exists") {
                        titleErrorElement.innerHTML = "Recipe name already exists";
                        titleErrorElement.style.color = "red";
                        titleAvailable = false;
                    } else if (response.responseText.trim() == "available") {
                        titleErrorElement.innerHTML = "";
                        titleAvailable = true;
                    } else {
                        titleErrorElement.innerHTML = "Unexpected response";
                        titleErrorElement.style.color = "red";
                        titleAvailable = false;
                    }
                },
                onFailure: function() {
                    $('titleError').innerHTML = "Error checking recipe name";
                    $('titleError').style.color = "red";
                    titleAvailable = false;
                }
            });
        }
    </script>
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="recipesearch.html">Discover Recipes</a></li>
        </ul>
    </nav>
    <div class="container">
        <h2>Submit Recipe</h2>
        <form name="recipeForm" action="submit_recipe.php" method="post" class="recipe-form" onsubmit="return validateForm()">
            <input type="text" id="title" name="title" placeholder="Recipe Name" onblur="checkRecipeName()">
            <span id="titleError"></span>
            <textarea name="description" placeholder="Description"></textarea>
            <textarea name="ingredients" placeholder="Ingredients"></textarea>
            <textarea name="cooking_steps" placeholder="Cooking Steps"></textarea>
            <input type="url" name="image_url" placeholder="Image URL">
            <input type="submit" value="Submit Recipe">
        </form>
    </div>
</body>
</html>
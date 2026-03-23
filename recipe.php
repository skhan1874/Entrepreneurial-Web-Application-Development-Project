<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header('Location: login.html');
    exit();
}

$recipe_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

include 'db.php';

$query = "SELECT * FROM RecipeSubmissions WHERE recipe_id = $recipe_id";
$result = mysqli_query($db, $query);
if (!$result) {
    die('Error fetching recipe details: ' . mysqli_error($db));
}
$row = mysqli_fetch_assoc($result);
if (!$row) {
    echo "<p>Recipe not found.</p>";
    exit();
}

$feedback_query = "SELECT f.comment, u.username, f.rating
                   FROM RecipeFeedback f
                   JOIN UserCredentials u ON f.user_id = u.user_id
                   WHERE f.recipe_id = $recipe_id
                   ORDER BY f.feedback_id DESC";
$feedback_result = mysqli_query($db, $feedback_query);
if (!$feedback_result) {
    die('Error fetching feedback: ' . mysqli_error($db));
}

$feedbacks = [];
while ($feedback = mysqli_fetch_assoc($feedback_result)) {
    $feedbacks[] = $feedback;
}

mysqli_close($db);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($row['title']); ?></title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://ajax.googleapis.com/ajax/libs/prototype/1.7.3.0/prototype.js"></script>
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
    <div class="container">
        <h1><?php echo htmlspecialchars($row['title']); ?></h1>
        <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="Recipe Image" style="max-width:100%;">
        <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
        <h2>Ingredients</h2>
        <p><?php echo nl2br(htmlspecialchars($row['ingredients'])); ?></p>
        <h2>Cooking Steps</h2>
        <p><?php echo nl2br(htmlspecialchars($row['cooking_steps'])); ?></p>

        <h2>Recipe Feedback</h2>
        <div class="existing-feedback">
            <h3>Existing Feedback</h3>
            <?php if (count($feedbacks) > 0) { ?>
                <ul>
                    <?php foreach ($feedbacks as $feedback) { ?>
                        <li>
                            <div class="feedback-rating" data-rating="<?= $feedback['rating']; ?>">
                                <?php for ($i = 0; $i < $feedback['rating']; $i++) { ?>
                                    <span class="star">&#9733;</span>
                                <?php } ?>
                            </div>
                            <div class="feedback-comment"><?= htmlspecialchars($feedback['comment']); ?></div>
                            <div class="feedback-author">By: <?= htmlspecialchars($feedback['username']); ?></div>
                        </li>
                    <?php } ?>
                </ul>
            <?php } else { ?>
                <p>No feedback submitted yet.</p>
            <?php } ?>
        </div>
        <form id="feedback-form" method="POST">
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
            <input type="submit" id="submit-feedback" value="Submit Feedback" style="background-color: gray;">
        </form>
        <div id="feedback" style="margin-top: 20px;"></div>
    </div>
    <script>
        document.observe('dom:loaded', function() {
            var feedbackRatings = $$('.feedback-rating');
            feedbackRatings.forEach(function(ratingElement) {
                var rating = parseInt(ratingElement.getAttribute('data-rating'));
                let color;
                switch (rating) {
                    case 1:
                        color = 'red';
                        break;
                    case 2:
                        color = 'orange';
                        break;
                    case 3:
                        color = 'yellow';
                        break;
                    case 4:
                        color = 'lightgreen';
                        break;
                    case 5:
                        color = 'gold';
                        break;
                    default:
                        color = 'black';
                }
                ratingElement.querySelectorAll('.star').forEach(function(star) {
                    star.style.color = color;
                });
            });

            var commentField = $('comment');
            var submitButton = $('submit-feedback');

            commentField.observe('input', function() {
                if (commentField.value.trim() === '') {
                    submitButton.style.backgroundColor = 'red';
                } else {
                    submitButton.style.backgroundColor = 'green';
                }
            });

            $('feedback-form').observe('submit', function(event) {
                event.preventDefault(); // Prevent default form submission
                submitFeedbackViaAjax(this);
            });
        });

        function submitFeedbackViaAjax(form) {
            var feedbackDiv = $('feedback');
            var formData = form.serialize(true);

            new Ajax.Request('submit_feedback.php', {
                method: 'post',
                parameters: formData,
                onSuccess: function(response) {
                    if (response.responseText.trim() === 'success') {
                        feedbackDiv.textContent = 'Your feedback has been submitted successfully!';
                        feedbackDiv.style.color = 'green';
                        form.reset();
                    } else {
                        feedbackDiv.textContent = response.responseText;
                        feedbackDiv.style.color = 'red';
                    }
                },
                onFailure: function() {
                    feedbackDiv.textContent = 'An error occurred while submitting feedback.';
                    feedbackDiv.style.color = 'red';
                }
            });
        }
    </script>
</body>
</html>
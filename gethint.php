<?php
// Set HTTP headers to prevent caching
header("Cache-Control: no-cache, must-revalidate");
// Set expiration date in the past to ensure no caching
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");

// Fill up array with recipe names
$recipes[] = "Spaghetti Carbonara";
$recipes[] = "Brownies";
$recipes[] = "Chocolate Chip Cookies";
$recipes[] = "Caesar Salad"; 
$recipes[] = "Pizza";
$recipes[] = "Shrimp Fried Rice";
$recipes[] = "Cake"; 

// Get the search parameter from URL
$q = $_GET["q"];

if (strlen($q) > 0)
{
    $hint=""; // Initialize hint variable

    // Loop through each recipe name
    for($i=0; $i<count($recipes); $i++)
    {
        // Check if the search query matches the beginning of any recipe name (case-insensitive)
        if(strtolower($q) == strtolower(substr($recipes[$i], 0, strlen($q))))
        {
            // If a match is found, append the recipe name to the hint
            if ($hint=="") {
                $hint = $recipes[$i];
            } else {
                $hint = $hint . " , " . $recipes[$i];
            }
        }
    }
}

// If no suggestions were found, set response accordingly
if ($hint == "")
{
    $response = "no suggestion";
}
else {
    // Otherwise, set response to the list of suggestions
    $response = $hint;
}

// Output the response
echo $response;
?>

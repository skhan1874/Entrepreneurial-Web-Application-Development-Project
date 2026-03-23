"use strict";

// When the window loads, add event listeners to the submit button for mouseover and mouseout
window.onload = function() {
    var submitButton = document.getElementById("submit");
    
    // Darken button color on hover
    submitButton.addEventListener("mouseover", function() {
        submitButton.style.backgroundColor = "#6c757d"; // Darken the color of the submit button
    });
    
    // Restore original button color on mouseout
    submitButton.addEventListener("mouseout", function() {
        submitButton.style.backgroundColor = ""; // Restore original color of the submit button
    });

    // Call pageLoad function to set up event listeners
    pageLoad();
};

// Function to validate form inputs
function formValidation() {
    // Get the values of search inputs and trim whitespace
    var searchInput = document.getElementById("search").value.trim();
    var ingredientsInput = document.getElementById("ingredients").value.trim();
    var descriptionInput = document.getElementById("description").value.trim();
    var cookingStepsInput = document.getElementById("cooking_steps").value.trim();
    
    // Check if at least one search option is used
    if (searchInput === "" && ingredientsInput === "" && descriptionInput === "" && cookingStepsInput === "") {
        alert("To search for recipes, you must use at least one of the search fields.");
        return false;
    }
    
    // Regular expression pattern for validation
    var pattern = /^[a-zA-Z0-9\s,\.]*$/;

    // Validate each input
    if (searchInput !== "" && !pattern.test(searchInput)) {
        alert("Search bar should only contain letters, numbers, spaces, commas, and periods.");
        return false;
    }

    if (ingredientsInput !== "" && !pattern.test(ingredientsInput)) {
        alert("Ingredients should only contain letters, numbers, spaces, commas, and periods.");
        return false;
    }

    if (descriptionInput !== "" && !pattern.test(descriptionInput)) {
        alert("Description should only contain letters, numbers, spaces, commas, and periods.");
        return false;
    }

    if (cookingStepsInput !== "" && !pattern.test(cookingStepsInput)) {
        alert("Cooking steps should only contain letters, numbers, spaces, commas, and periods.");
        return false;
    }

    // If all validations pass, allow the form to be submitted
    return true;
}

// Function to make an Ajax request to search for recipes
function pageLoad() {
    // Get search input
    var searchInput = document.getElementById("search");
    // Add event listener for keyup event
    searchInput.addEventListener("keyup", showhint);
}

function showhint() {
    var searchText = this.value;
    if (searchText.length === 0) {
        $("txtHint").innerHTML = "";
        return;
    }
    
    // Make an Ajax request
    new Ajax.Request("gethint.php", {
        method: "get",
        parameters: {
            q: searchText,
        },
        onSuccess: ajaxSuccess, // Callback function on success
        onFailure: ajaxFailure // Callback function on failure
    });
}

// Function to update search results
function ajaxSuccess(ajax) {
    $("txtHint").innerHTML = ajax.responseText;
}

// Function to handle Ajax failure
function ajaxFailure() {
    alert("Ajax request failed");
}
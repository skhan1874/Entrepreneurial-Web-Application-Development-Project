"use strict";
// Made by Mehak Ahuja

window.onload=pageLoad;
function pageLoad(){
   document.getElementById("favoriteRecipe").onkeyup=showHint;
   document.getElementById("profileForm").onsubmit = validatorFunc;
   
   document.getElementById("submitBut").onmouseover = changeColor;
   document.getElementById("submitBut").onmouseout = changeColor;
}

function showHint() {
  var inputString = document.getElementById("favoriteRecipe").value;
  if (inputString.length==0)
  { 
     $("favoriteRecipeSuggestions").innerHTML="";
     return;
  }
  
  new Ajax.Request( "favRecipieSuggest.php", 
  { 
    method: "post", 
    parameters: {uname:inputString},
    onSuccess: ajaxSuccess
  } );
}

//function to execute when ajax request is successful
function ajaxSuccess(ajax) {
  document.getElementById("favoriteRecipeSuggestions").value=ajax.responseText;
}

//function to execute when ajax request is unsuccessful
function ajaxFailure() {
	alert("Ajax request failed");
}

function validatorFunc() {
	
	var myEmail = document.getElementById("email").value;
	
	var pattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+.[a-zA-Z]{3}$/;
	var result = pattern.test(myEmail);
	
	if (result == false){
		alert("The email you entered is in incorrect format. Please re-enter");
		document.getElementById("email").select();
		
		return false;
	}
	else {
		return true;
	}
}

function changeColor() {
	
	var mySubmit = document.getElementById("submitBut");

	if (event.type === "mouseover") {
		mySubmit.style.backgroundColor = 'blue';
    } 
	else if (event.type === "mouseout") {
        mySubmit.style.backgroundColor = 'pink';
    }

}

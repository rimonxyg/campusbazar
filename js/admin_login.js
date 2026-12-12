// CampusBazar — Admin login client-side validation
// Runs before the form is sent; PHP checks everything again on the server.
function myVal() {
  var loginId = document.getElementById("loginId").value.trim();
  var password = document.getElementById("password").value;
  var isValid = true;

  document.getElementById("loginIdError").innerHTML = "";
  document.getElementById("passwordError").innerHTML = "";

  if (loginId === "") {
    document.getElementById("loginIdError").innerHTML = "Please enter your Admin ID or email.";
    isValid = false;
  }

  if (password === "") {
    document.getElementById("passwordError").innerHTML = "Please enter your password.";
    isValid = false;
  } else if (password.length < 8) {
    document.getElementById("passwordError").innerHTML = "Password must be at least 8 characters long!";
    isValid = false;
  }

  return isValid;
}

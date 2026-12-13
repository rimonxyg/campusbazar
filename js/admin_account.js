// CampusBazar — My Account client-side validation
// PHP checks everything again on the server.
function myVal() {
  var name = document.getElementById("name").value.trim();
  var email = document.getElementById("email").value.trim();
  var phone = document.getElementById("phone").value.trim();
  var isValid = true;

  document.getElementById("nameError").innerHTML = "";
  document.getElementById("emailError").innerHTML = "";
  document.getElementById("phoneError").innerHTML = "";

  if (name.length < 3) {
    document.getElementById("nameError").innerHTML = "Name must be at least 3 characters long.";
    isValid = false;
  }
  if (email === "" || email.indexOf("@") === -1 || email.indexOf(".") === -1) {
    document.getElementById("emailError").innerHTML = "Please enter a valid email address.";
    isValid = false;
  }
  if (!/^01[0-9]{9}$/.test(phone)) {
    document.getElementById("phoneError").innerHTML = "Phone must be 11 digits and start with 01.";
    isValid = false;
  }

  return isValid;
}

// CampusBazar — Add Admin client-side validation
// PHP checks everything again on the server.
function myVal() {
  var name = document.getElementById("name").value.trim();
  var email = document.getElementById("email").value.trim();
  var adminId = document.getElementById("adminId").value.trim().toUpperCase();
  var phone = document.getElementById("phone").value.trim();
  var role = document.getElementById("role").value;
  var password = document.getElementById("password").value;
  var confirm = document.getElementById("confirm").value;
  var isValid = true;

  var ids = ["nameError", "emailError", "adminIdError", "phoneError", "roleError", "passwordError", "confirmError"];
  for (var i = 0; i < ids.length; i++) {
    document.getElementById(ids[i]).innerHTML = "";
  }

  if (name.length < 3) {
    document.getElementById("nameError").innerHTML = "Name must be at least 3 characters long.";
    isValid = false;
  }
  if (email === "" || email.indexOf("@") === -1 || email.indexOf(".") === -1) {
    document.getElementById("emailError").innerHTML = "Please enter a valid email address.";
    isValid = false;
  }
  if (!/^ADM-[0-9]{4}-[0-9]{2}$/.test(adminId)) {
    document.getElementById("adminIdError").innerHTML = "Admin ID must look like ADM-2026-04.";
    isValid = false;
  }
  if (!/^01[0-9]{9}$/.test(phone)) {
    document.getElementById("phoneError").innerHTML = "Phone must be 11 digits and start with 01.";
    isValid = false;
  }
  if (role === "") {
    document.getElementById("roleError").innerHTML = "Please select an admin role.";
    isValid = false;
  }
  if (password.length < 8) {
    document.getElementById("passwordError").innerHTML = "Password must be at least 8 characters long!";
    isValid = false;
  }
  if (password !== confirm) {
    document.getElementById("confirmError").innerHTML = "Passwords do not match!";
    isValid = false;
  }

  return isValid;
}

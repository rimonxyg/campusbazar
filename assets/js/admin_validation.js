// ============================================================
// CampusBazar Admin — client-side (JavaScript) form validation
// Every form calls one of these from onsubmit="return ...()".
// PHP checks everything again on the server.
// ============================================================

// Small helpers
function getValue(id) {
  return document.getElementById(id).value.trim();
}

function showError(id, message) {
  document.getElementById(id).innerHTML = message;
}

function clearErrors(ids) {
  for (var i = 0; i < ids.length; i++) {
    document.getElementById(ids[i]).innerHTML = "";
  }
}

function isValidEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function isValidPhone(phone) {
  return /^01[0-9]{9}$/.test(phone);
}

function isValidName(name) {
  return /^[a-zA-Z .\-]{3,100}$/.test(name);
}

// ---------- Login ----------
function validateLoginForm() {
  var loginId = getValue("loginId");
  var password = document.getElementById("password").value;
  var isValid = true;
  clearErrors(["loginIdError", "passwordError"]);

  if (loginId === "") {
    showError("loginIdError", "Please enter your Admin ID or email.");
    isValid = false;
  }
  if (password === "") {
    showError("passwordError", "Please enter your password.");
    isValid = false;
  } else if (password.length < 8) {
    showError("passwordError", "Password must be at least 8 characters long!");
    isValid = false;
  }
  return isValid;
}

// ---------- Student (Add / Edit) ----------
function validateStudentForm() {
  var isValid = true;
  clearErrors(["studentIdError", "nameError", "emailError", "phoneError", "genderError", "departmentError", "cgpaError"]);

  if (!/^[0-9]{2}-[0-9]{5}-[0-9]$/.test(getValue("studentId"))) {
    showError("studentIdError", "Student ID must look like 22-47811-1.");
    isValid = false;
  }
  if (!isValidName(getValue("name"))) {
    showError("nameError", "Name must be at least 3 letters (letters, spaces, dot, dash).");
    isValid = false;
  }
  if (!isValidEmail(getValue("email"))) {
    showError("emailError", "Please enter a valid email address.");
    isValid = false;
  }
  if (!isValidPhone(getValue("phone"))) {
    showError("phoneError", "Phone must be 11 digits and start with 01.");
    isValid = false;
  }
  if (document.querySelector('input[name="gender"]:checked') === null) {
    showError("genderError", "Please select a gender.");
    isValid = false;
  }
  if (getValue("department") === "") {
    showError("departmentError", "Please select a department.");
    isValid = false;
  }
  var cgpa = getValue("cgpa");
  if (cgpa === "" || isNaN(cgpa) || Number(cgpa) < 0 || Number(cgpa) > 4) {
    showError("cgpaError", "CGPA must be a number from 0.00 to 4.00.");
    isValid = false;
  }
  return isValid;
}

// ---------- Faculty (Add / Edit) ----------
function validateFacultyForm() {
  var isValid = true;
  clearErrors(["facultyIdError", "nameError", "emailError", "phoneError", "departmentError", "designationError"]);

  if (!/^T-[0-9]{4}$/.test(getValue("facultyId").toUpperCase())) {
    showError("facultyIdError", "Faculty ID must look like T-1042.");
    isValid = false;
  }
  if (!isValidName(getValue("name"))) {
    showError("nameError", "Name must be at least 3 letters (letters, spaces, dot, dash).");
    isValid = false;
  }
  if (!isValidEmail(getValue("email"))) {
    showError("emailError", "Please enter a valid email address.");
    isValid = false;
  }
  if (!isValidPhone(getValue("phone"))) {
    showError("phoneError", "Phone must be 11 digits and start with 01.");
    isValid = false;
  }
  if (getValue("department") === "") {
    showError("departmentError", "Please select a department.");
    isValid = false;
  }
  if (getValue("designation") === "") {
    showError("designationError", "Please select a designation.");
    isValid = false;
  }
  return isValid;
}

// ---------- Course (Add / Edit) ----------
function validateCourseForm() {
  var isValid = true;
  clearErrors(["courseCodeError", "titleError", "creditError", "departmentError", "facultyIdError"]);

  if (!/^[A-Z]{3} [0-9]{4}$/.test(getValue("courseCode").toUpperCase())) {
    showError("courseCodeError", "Course code must look like CSE 2103.");
    isValid = false;
  }
  if (getValue("title").length < 3) {
    showError("titleError", "Title must be at least 3 characters long.");
    isValid = false;
  }
  if (getValue("credit") === "") {
    showError("creditError", "Credit must be 1, 2, 3 or 4.");
    isValid = false;
  }
  if (getValue("department") === "") {
    showError("departmentError", "Please select a department.");
    isValid = false;
  }
  // Faculty is optional, so there is nothing to check here
  return isValid;
}

// ---------- My Account ----------
function validateAccountForm() {
  var isValid = true;
  clearErrors(["nameError", "emailError", "phoneError"]);

  if (getValue("name").length < 3) {
    showError("nameError", "Name must be at least 3 characters long.");
    isValid = false;
  }
  if (!isValidEmail(getValue("email"))) {
    showError("emailError", "Please enter a valid email address.");
    isValid = false;
  }
  if (!isValidPhone(getValue("phone"))) {
    showError("phoneError", "Phone must be 11 digits and start with 01.");
    isValid = false;
  }
  return isValid;
}

// ---------- Add Admin ----------
function validateRegisterForm() {
  var password = document.getElementById("password").value;
  var confirm = document.getElementById("confirm").value;
  var isValid = true;
  clearErrors(["nameError", "emailError", "adminIdError", "phoneError", "roleError", "passwordError", "confirmError"]);

  if (getValue("name").length < 3) {
    showError("nameError", "Name must be at least 3 characters long.");
    isValid = false;
  }
  if (!isValidEmail(getValue("email"))) {
    showError("emailError", "Please enter a valid email address.");
    isValid = false;
  }
  if (!/^ADM-[0-9]{4}-[0-9]{2}$/.test(getValue("adminId").toUpperCase())) {
    showError("adminIdError", "Admin ID must look like ADM-2026-04.");
    isValid = false;
  }
  if (!isValidPhone(getValue("phone"))) {
    showError("phoneError", "Phone must be 11 digits and start with 01.");
    isValid = false;
  }
  if (getValue("role") === "") {
    showError("roleError", "Please select an admin role.");
    isValid = false;
  }
  if (password.length < 8) {
    showError("passwordError", "Password must be at least 8 characters long!");
    isValid = false;
  }
  if (password !== confirm) {
    showError("confirmError", "Passwords do not match!");
    isValid = false;
  }
  return isValid;
}

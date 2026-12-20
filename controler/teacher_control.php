<?php

// Start session before any HTML output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "../model/db.php";

// Default values
$fname = "";
$lname = "";
$gender = "";
$dob = "";
$email = "";
$phone = "";
$dept = "";
$experience = "";
$agree = false;

$errors = [];
$success_msg = "";

// Get success message from session
if (isset($_SESSION["teacher_success"])) {
    $success_msg = $_SESSION["teacher_success"];
    unset($_SESSION["teacher_success"]);
}

// Generate CSRF token
if (empty($_SESSION["teacher_csrf_token"])) {
    $_SESSION["teacher_csrf_token"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"])) {

    // Collect data
    $fname = trim($_POST["fname"] ?? "");
    $lname = trim($_POST["lname"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $dob = $_POST["dob"] ?? "";
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";
    $phone = trim($_POST["phone"] ?? "");
    $dept = $_POST["dept"] ?? "";
    $experience = $_POST["experience"] ?? "";
    $agree = isset($_POST["agree"]);

    // SESSION: CSRF validation
    $submittedToken = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["teacher_csrf_token"],$submittedToken)) {
        $errors["csrf"] = "Invalid form request. Please refresh and try again.";
    }

    // First name
    if (empty($fname)) {
        $errors["fname"] = "First name is required.";
    } elseif (strlen($fname) < 3) {
        $errors["fname"] = "First name must contain at least 3 characters.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $fname)) {
        $errors["fname"] = "Only letters and spaces are allowed.";
    }

    // Last name
    if (empty($lname)) {
        $errors["lname"] = "Last name is required.";
    } elseif (strlen($lname) < 2) {
        $errors["lname"] = "Last name must contain at least 2 characters.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $lname)) {
        $errors["lname"] = "Only letters and spaces are allowed.";
    }

    // Gender
    if (!in_array($gender, ["male", "female"], true)) {
        $errors["gender"] = "Please select a valid gender.";
    }

    // Date of birth
    $date = DateTime::createFromFormat("Y-m-d", $dob);

    if (!$date || $date->format("Y-m-d") !== $dob) {
        $errors["dob"] = "Please enter a valid date of birth.";
    } elseif ($dob >= date("Y-m-d")) {
        $errors["dob"] = "Date of birth must be in the past.";
    }

    // Email
    if (empty($email)) {$errors["email"] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format.";
    }

    // Phone
    if (empty($phone)) {
        $errors["phone"] = "Phone number is required.";
    } elseif (!preg_match("/^(01[3-9][0-9]{8}|\+8801[3-9][0-9]{8})$/", $phone)
    ) {
        $errors["phone"] = "Enter a valid Bangladesh phone number.";
    }

    // Department
    if (!in_array($dept, ["FST", "FBA", "FE", "FASS"], true)) {
        $errors["dept"] = "Please select a valid department.";
    }

    // Experience
    if ($experience === "" || filter_var($experience, 
    FILTER_VALIDATE_INT) === false || (int)$experience < 0) {
        $errors["experience"] = "Enter valid experience in years.";
    }

    // Password
    if (empty($password)) {
        $errors["password"] = "Password is required.";
    } elseif (strlen($password) < 8) {
        $errors["password"] = "Password must contain at least 8 characters.";
    }

    // Confirm password
    if (empty($confirm)) {
        $errors["confirm"] = "Please confirm your password.";
    } elseif ($password !== $confirm) {
        $errors["confirm"] = "Passwords do not match.";
    }

    // Agreement
    if (!$agree) {
        $errors["agree"] = "You must accept the terms and conditions.";
    }

    // Database operation
    if (empty($errors)) {

        $mydb = new mydb();
        $connobj = $mydb->openConn();

        // Check duplicate email
        $existing = $mydb->getTeacherByEmail($connobj, $email);

        if ($existing && $existing->num_rows > 0) {

            $errors["email"] = "This email is already registered.";

        } else {

            $hashedPassword = password_hash($password,PASSWORD_DEFAULT);

            $result = $mydb->insertTeacher(
                $connobj, $fname, $lname, $gender, $dob, $email, 
                $hashedPassword, $phone, $dept, (int)$experience, $agree
            );

            if ($result) {

                // SESSION: Store registration success message
                $_SESSION["teacher_success"] =
                    "Faculty Account Created Successfully! Welcome, $fname " .
                    htmlspecialchars($lname, ENT_QUOTES, "UTF-8");

                $mydb->closeConn($connobj);

                // Redirect to prevent duplicate form submission
                header("Location: " . $_SERVER["PHP_SELF"]);
                exit();

            } else {
                $errors["database"] = "Registration failed. Please try again.";
            }
        }
        $mydb->closeConn($connobj);
    }
}

?>

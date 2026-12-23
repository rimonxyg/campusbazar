<?php
// Start session before any HTML output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include __DIR__ . "/../model/db.php";

// Default values
$student_name    = "";
$student_email   = "";
$aiub_id         = "";
$department      = "";
$current_semester = "";
$phone           = "";
$intent          = "buyer";
$terms           = false;

$errors      = [];
$success_msg = "";

// Get success message from session
if (isset($_SESSION["student_success"])) {
    $success_msg = $_SESSION["student_success"];
    unset($_SESSION["student_success"]);
}

// Generate CSRF token
if (empty($_SESSION["student_csrf_token"])) {
    $_SESSION["student_csrf_token"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"])) {

    // Collect data
    $student_name     = trim($_POST["student_name"] ?? "");
    $student_email    = trim($_POST["student_email"] ?? "");
    $student_password = $_POST["student_password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $aiub_id          = trim($_POST["aiub_id"] ?? "");
    $department       = trim($_POST["department"] ?? "");
    $current_semester = trim($_POST["current_semester"] ?? "");
    $phone            = trim($_POST["phone"] ?? "");
    $intent           = trim($_POST["intent"] ?? "buyer");
    $terms            = isset($_POST["terms"]);

    // SESSION: CSRF validation
    $submittedToken = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["student_csrf_token"], $submittedToken)) {
        $errors["csrf"] = "Invalid form request. Please refresh and try again.";
    }

    // Full name
    if (empty($student_name)) {
        $errors["student_name"] = "Please enter your full name.";
    } elseif (strlen($student_name) < 3) {
        $errors["student_name"] = "Full name must be at least 3 characters long.";
    } elseif (!preg_match("/^[a-zA-Z .]+$/", $student_name)) {
        $errors["student_name"] = "Only letters, spaces and dots are allowed.";
    }

    // Email
    if (empty($student_email)) {
        $errors["student_email"] = "Please enter your student email.";
    } elseif (!filter_var($student_email, FILTER_VALIDATE_EMAIL)) {
        $errors["student_email"] = "Please enter a valid email address.";
    }

    // AIUB Student ID  (format XX-XXXXX-X)
    if (empty($aiub_id)) {
        $errors["aiub_id"] = "Please enter your AIUB Student ID.";
    } elseif (!preg_match("/^[0-9]{2}-[0-9]{5}-[0-9]$/", $aiub_id)) {
        $errors["aiub_id"] = "Student ID must be in format XX-XXXXX-X (e.g. 21-12345-1).";
    }

    // Department
    if (!in_array($department, ["CSE", "EEE", "BBA", "IPE", "English", "Law"], true)) {
        $errors["department"] = "Please select a valid department.";
    }

    // Semester
    if (!in_array($current_semester, ["1","2","3","4","5","6","7","8","9"], true)) {
        $errors["current_semester"] = "Please select a valid semester.";
    }

    // Phone
    if (empty($phone)) {
        $errors["phone"] = "Phone number is required.";
    } elseif (!preg_match("/^(01[3-9][0-9]{8}|\+8801[3-9][0-9]{8})$/", $phone)) {
        $errors["phone"] = "Enter a valid Bangladesh phone number (e.g. 017xxxxxxxx).";
    }

    // Intent
    if (!in_array($intent, ["buyer", "seller", "both"], true)) {
        $errors["intent"] = "Please select a valid marketplace role.";
    }

    // Password
    if (empty($student_password)) {
        $errors["student_password"] = "Password is required.";
    } elseif (strlen($student_password) < 8) {
        $errors["student_password"] = "Password must contain at least 8 characters.";
    }

    // Confirm password
    if (empty($confirm_password)) {
        $errors["confirm_password"] = "Please confirm your password.";
    } elseif ($student_password !== $confirm_password) {
        $errors["confirm_password"] = "Passwords do not match.";
    }

    // Terms
    if (!$terms) {
        $errors["terms"] = "You must agree to the Campus Code of Conduct.";
    }
    // Database operation
    if (empty($errors)) {

        $mydb    = new mydb();
        $connobj = $mydb->openConn();

        // Duplicate check on users table (covers all roles)
        $existing = $connobj->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $existing->bind_param("s", $student_email);
        $existing->execute();
        $dupRes = $existing->get_result();
        $existing->close();

        if ($dupRes && $dupRes->num_rows > 0) {

            $errors["student_email"] = "This email is already registered.";

        } else {

            // Resolve FK ids
            $universityId = $mydb->getUniversityByShortName($connobj, "AIUB");
            $departmentId = $universityId
                ? $mydb->getDepartmentByName($connobj, $universityId, $department)
                : null;

            if (!$universityId) {
                $errors["database"] = "University (AIUB) not found in database.";
            } elseif (!$departmentId) {
                $errors["department"] = "Selected department is not configured for AIUB.";
            } else {

                // Derive batch from AIUB ID prefix, e.g. 21-12345-1 → 2021
                $batchPrefix = substr($aiub_id, 0, 2);
                $batch = (ctype_digit($batchPrefix)) ? ("20" . $batchPrefix) : null;

                $hashedPassword = password_hash($student_password, PASSWORD_DEFAULT);

                $result = $mydb->insertStudent(
                    $connobj,
                    $student_name,
                    $student_email,
                    $hashedPassword,
                    $phone,
                    $aiub_id,
                    $universityId,
                    $departmentId,
                    $batch,
                    (string)$current_semester
                );

                if ($result) {

                    $_SESSION["student_success"] =
                        "Registration Successful! Welcome to CampusBazar, " .
                        htmlspecialchars($student_name, ENT_QUOTES, "UTF-8") .
                        ". Your account is pending verification.";

                    $mydb->closeConn($connobj);
                    header("Location: " . $_SERVER["PHP_SELF"]);
                    exit();

                } else {
                    $errors["database"] = "Registration failed. Please try again.";
                }
            }
        }
        $mydb->closeConn($connobj);
    }

    
}

include __DIR__ . "/../view/student_registration.php";

?>

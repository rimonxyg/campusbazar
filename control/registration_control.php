<?php
include "../model/db.php";

$nameError = $emailError = $passwordError = $confirmError =
$aiubError = $deptError = $semError = $phoneError =
$intentError = $termsError = $fileError = "";

$name = $email = $aiub_id = $department = $semester = $phone = $intent = "";
$hasError = 0;

if (isset($_POST["submit"])) {

    $name       = trim($_POST["student_name"]      ?? "");
    $email      = trim($_POST["student_email"]     ?? "");
    $password   = $_POST["student_password"]       ?? "";
    $confirm    = $_POST["confirm_password"]       ?? "";
    $aiub_id    = trim($_POST["aiub_id"]           ?? "");
    $department = trim($_POST["department"]        ?? "");
    $semester   = trim($_POST["current_semester"]  ?? "");
    $phone      = trim($_POST["phone"]             ?? "");
    $intent     = trim($_POST["intent"]            ?? "");

    /* ----- Validation (mirrors original) ----- */
    if (empty($name)) {
        $nameError = "Please enter your full name.";               $hasError = 1;
    } elseif (strlen($name) < 3) {
        $nameError = "Full name must be at least 3 characters long."; $hasError = 1;
    } elseif (!preg_match("/^[a-zA-Z .]+$/", $name)) {
        $nameError = "Name may contain only letters, spaces and dots."; $hasError = 1;
    }

    if (empty($email)) {
        $emailError = "Please enter your student email.";          $hasError = 1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Please enter a valid email address.";       $hasError = 1;
    }

    if (empty($aiub_id)) {
        $aiubError = "Please enter your AIUB Student ID.";         $hasError = 1;
    }

    if (empty($password)) {
        $passwordError = "Password is required.";                  $hasError = 1;
    } elseif (strlen($password) < 8) {
        $passwordError = "Password must be at least 8 characters long!"; $hasError = 1;
    }

    if ($password !== $confirm) {
        $confirmError = "Passwords do not match! Please check and re-enter."; $hasError = 1;
    }

    if (empty($department)) {
        $deptError = "Please select your academic Department.";    $hasError = 1;
    } elseif (!in_array($department, ["CSE","EEE","BBA","IPE","English","Law"], true)) {
        $deptError = "Invalid department selection.";              $hasError = 1;
    }

    if (empty($semester)) {
        $semError = "Please select your Current Semester.";        $hasError = 1;
    } elseif (!in_array($semester, ["1","2","3","4","5","6","7","8","9"], true)) {
        $semError = "Invalid semester selection.";                 $hasError = 1;
    }

    if (empty($phone)) {
        $phoneError = "Please enter a valid 11-digit phone number."; $hasError = 1;
    } elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
        $phoneError = "Phone must be exactly 11 numeric digits.";  $hasError = 1;
    }

    if (empty($intent)) {
        $intentError = "Please choose your marketplace role.";     $hasError = 1;
    } elseif (!in_array($intent, ["buyer","seller","both"], true)) {
        $intentError = "Invalid marketplace role.";                $hasError = 1;
    }

    if (!isset($_POST["terms"])) {
        $termsError = "You must agree to the Campus Code of Conduct."; $hasError = 1;
    }

    /* ----- File upload ----- */
    $filename = "";
    if (empty($_FILES["myfile"]["name"])) {
        $fileError = "Please upload a profile photo (JPG/PNG).";   $hasError = 1;
    } else {
        $allowed = ["jpg","jpeg","png","gif"];
        $ext     = strtolower(pathinfo($_FILES["myfile"]["name"], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) {
            $fileError = "Only JPG, PNG or GIF images are allowed."; $hasError = 1;
        } elseif ($_FILES["myfile"]["size"] > 2 * 1024 * 1024) {
            $fileError = "Image size must be under 2 MB.";          $hasError = 1;
        } else {
            if (!is_dir("../uploads")) { @mkdir("../uploads", 0775, true); }
            $filename = "../uploads/" . time() . "_" . basename($_FILES["myfile"]["name"]);
            if (!move_uploaded_file($_FILES["myfile"]["tmp_name"], $filename)) {
                $fileError = "File upload failed.";                 $hasError = 1;
            }
        }
    }

    /* ----- Save ----- */
    if ($hasError === 0) {
        $mydb    = new mydb();
        $connobj = $mydb->openConn();

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $ok = $mydb->insertStudent(
            $connobj, "student",
            $name, $email, $hashed, $aiub_id,
            $department, $semester, $phone, $intent, $filename
        );

        $mydb->closeConn($connobj);

        if ($ok) {
            header("Location: ../view/submit.php");
            exit();
        } else {
            $emailError = "Email or AIUB ID already registered.";
        }
    }
}
?>

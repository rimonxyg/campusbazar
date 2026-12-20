<?php
// ============================================================
// CampusBazar — Admin Registration controller (for admin.php)
// Form handling + PHP validation, then saves the new admin
// in the database through AdminModel (password is hashed).
// ============================================================
require_once __DIR__ . "/admin_auth.php";
require_once __DIR__ . "/../models/AdminModel.php";

// Form variables
$name = "";
$email = "";
$adminid = "";
$phone = "";
$role = "";
$password = "";
$confirm = "";

// Errors and success message
$errors = [];
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Retrieve & sanitize inputs
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $adminid = strtoupper(trim($_POST["adminid"] ?? ""));
    $phone = trim($_POST["phone"] ?? "");
    $role = trim($_POST["role"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";

    // 2. Validate Name
    if (empty($name)) {
        $errors["name"] = "Please enter administrator full name (minimum 3 characters).";
    } elseif (strlen($name) < 3) {
        $errors["name"] = "Administrator full name must be at least 3 characters long.";
    }

    // 3. Validate Email
    if (empty($email)) {
        $errors["email"] = "Please enter an admin email address.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid admin email address.";
    }

    // 4. Validate Admin ID
    if (empty($adminid)) {
        $errors["adminid"] = "Please enter the Admin ID.";
    } elseif (!preg_match("/^ADM-[0-9]{4}-[0-9]{2}$/", $adminid)) {
        $errors["adminid"] = "Admin ID must look like ADM-2026-04.";
    }

    // 5. Validate Phone Number
    if (!preg_match("/^01[0-9]{9}$/", $phone)) {
        $errors["phone"] = "Please enter a valid 11-digit phone number starting with 01.";
    }

    // 6. Validate Role
    if (!in_array($role, $ADMIN_ROLES)) {
        $errors["role"] = "Please select an administrative role.";
    }

    // 7. Validate Password
    if (strlen($password) < 8) {
        $errors["password"] = "Password must be at least 8 characters long!";
    }

    // 8. Validate Confirm Password
    if ($password !== $confirm) {
        $errors["confirm"] = "Passwords do not match!";
    }

    // 9. No errors: check duplicates and save in the database
    if (empty($errors)) {
        $db = new Database();
        $conn = $db->openConn();
        $model = new AdminModel();

        if ($model->isTaken($conn, "admin_id", $adminid, 0)) {
            $errors["adminid"] = "This Admin ID is already registered.";
        }
        if ($model->isTaken($conn, "email", $email, 0)) {
            $errors["email"] = "This email is already registered.";
        }

        if (empty($errors)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            if ($model->insert($conn, $adminid, $name, $email, $phone, $role, $hashed)) {
                $success_msg = "Admin Registered Successfully! Account created for " . htmlspecialchars($name)
                    . " (" . htmlspecialchars($role) . "). You can now log in.";
                // Clear the form after saving
                $name = $email = $adminid = $phone = $role = "";
            } else {
                $errors["db"] = "Could not save the admin: " . $db->lastError($conn);
            }
        }
        $db->closeConn($conn);
    }
}

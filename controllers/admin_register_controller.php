<?php
// ============================================================
// CampusBazar — Add Admin control (Super Admin only)
// Included at the top of views/admin_register.php
// Saves a new admin in the database with a hashed password.
// ============================================================
require_once __DIR__ . "/admin_auth.php";
require_once __DIR__ . "/../models/AdminModel.php";
requireAdmin();

// Only a Super Admin may create new admin accounts
if (!isSuperAdmin()) {
    header("Location: ../views/admin_dashboard.php?denied=1");
    exit;
}

$roles = $ADMIN_ROLES;

$name = $email = $adminId = $phone = $role = "";
$nameError = $emailError = $adminIdError = $phoneError = $roleError = $passwordError = $confirmError = "";
$successMsg = $dbError = "";
$hasError = false;

if (isset($_POST["submit"])) {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $adminId = strtoupper(trim($_POST["adminId"] ?? ""));
    $phone = trim($_POST["phone"] ?? "");
    $role = trim($_POST["role"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";

    if (empty($name)) {
        $nameError = "Please enter the admin's full name.";
        $hasError = true;
    } elseif (strlen($name) < 3) {
        $nameError = "Name must be at least 3 characters long.";
        $hasError = true;
    }

    if (empty($email)) {
        $emailError = "Please enter an email address.";
        $hasError = true;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Please enter a valid email address.";
        $hasError = true;
    }

    if (empty($adminId)) {
        $adminIdError = "Please enter the Admin ID.";
        $hasError = true;
    } elseif (!preg_match("/^ADM-[0-9]{4}-[0-9]{2}$/", $adminId)) {
        $adminIdError = "Admin ID must look like ADM-2026-04.";
        $hasError = true;
    }

    if (empty($phone)) {
        $phoneError = "Please enter a phone number.";
        $hasError = true;
    } elseif (!preg_match("/^01[0-9]{9}$/", $phone)) {
        $phoneError = "Phone must be 11 digits and start with 01.";
        $hasError = true;
    }

    if (!in_array($role, $roles)) {
        $roleError = "Please select an admin role.";
        $hasError = true;
    }

    if (strlen($password) < 8) {
        $passwordError = "Password must be at least 8 characters long!";
        $hasError = true;
    }

    if ($password !== $confirm) {
        $confirmError = "Passwords do not match!";
        $hasError = true;
    }

    if (!$hasError) {
        $db = new Database();
        $model = new AdminModel();
        $conn = $db->openConn();

        if ($model->isTaken($conn, "admin_id", $adminId, 0)) {
            $adminIdError = "This Admin ID is already used.";
            $hasError = true;
        }
        if ($model->isTaken($conn, "email", $email, 0)) {
            $emailError = "This email is already used.";
            $hasError = true;
        }

        if (!$hasError) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            if ($model->insert($conn, $adminId, $name, $email, $phone, $role, $hashed)) {
                $successMsg = "Admin " . $name . " (" . $adminId . ") was added. They can log in now.";
                $name = $email = $adminId = $phone = $role = "";
            } else {
                $dbError = "Could not save the admin: " . $db->lastError($conn);
            }
        }
        $db->closeConn($conn);
    }
}

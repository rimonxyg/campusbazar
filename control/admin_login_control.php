<?php
// ============================================================
// CampusBazar — Admin login control
// Included at the top of view/admin_login.php
// ============================================================
require_once __DIR__ . "/admin_auth.php";

// Already logged in? Go straight to the dashboard
if (isAdminLoggedIn()) {
    header("Location: ../view/admin_dashboard.php");
    exit;
}

$loginId = "";
$loginIdError = "";
$passwordError = "";
$loginError = "";
$infoMsg = "";
$hasError = false;

if (isset($_GET["logout"])) {
    $infoMsg = "You have been logged out successfully.";
} elseif (isset($_GET["required"])) {
    $infoMsg = "Please log in as an administrator to open the dashboard.";
}

if (isset($_POST["submit"])) {
    $loginId = trim($_POST["loginId"] ?? "");
    $password = trim($_POST["password"] ?? "");

    // Admin ID / Email
    if (empty($loginId)) {
        $loginIdError = "Please enter your Admin ID or email.";
        $hasError = true;
    }

    // Password
    if (empty($password)) {
        $passwordError = "Please enter your password.";
        $hasError = true;
    } elseif (strlen($password) < 8) {
        $passwordError = "Password must be at least 8 characters long!";
        $hasError = true;
    }

    // Check credentials in the database
    if (!$hasError) {
        $mydb = new AdminDB();
        $conobj = $mydb->openConn();
        $result = $mydb->getAdminByLogin($conobj, "admin", $loginId);
        $row = ($result->num_rows == 1) ? $result->fetch_assoc() : null;
        $mydb->closeConn($conobj);

        if ($row === null || !password_verify($password, $row["password"])) {
            $loginError = "Invalid Admin ID/email or password.";
            $hasError = true;
        } else {
            session_regenerate_id(true);
            $_SESSION["admin_db_id"] = $row["id"];
            $_SESSION["admin_id"] = $row["admin_id"];
            $_SESSION["admin_name"] = $row["name"];
            $_SESSION["admin_role"] = $row["role"];
            header("Location: ../view/admin_dashboard.php");
            exit;
        }
    }
}

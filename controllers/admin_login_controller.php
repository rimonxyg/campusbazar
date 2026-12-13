<?php
// ============================================================
// CampusBazar — Admin login controller
// Session login + "Remember my email" cookie.
// Included at the top of views/admin_login.php
// ============================================================
require_once __DIR__ . "/admin_auth.php";
require_once __DIR__ . "/../models/AdminModel.php";

// Already logged in? Go straight to the dashboard
if (isAdminLoggedIn()) {
    header("Location: ../views/admin_dashboard.php");
    exit;
}

// Cookie: fill in the remembered email / Admin ID
$loginId = $_COOKIE["admin_remember_email"] ?? "";
$remember = isset($_COOKIE["admin_remember_email"]);

$loginIdError = $passwordError = $loginError = $infoMsg = "";
$hasError = false;

if (isset($_GET["logout"])) {
    $infoMsg = "You have been logged out successfully.";
} elseif (isset($_GET["required"])) {
    $infoMsg = "Please log in as an administrator to continue.";
}

if (isset($_POST["submit"])) {
    $loginId = trim($_POST["loginId"] ?? "");
    $password = $_POST["password"] ?? "";
    $remember = isset($_POST["remember"]);

    if (empty($loginId)) {
        $loginIdError = "Please enter your Admin ID or email.";
        $hasError = true;
    }

    if (empty($password)) {
        $passwordError = "Please enter your password.";
        $hasError = true;
    } elseif (strlen($password) < 8) {
        $passwordError = "Password must be at least 8 characters long!";
        $hasError = true;
    }

    if (!$hasError) {
        $db = new Database();
        $conn = $db->openConn();
        $model = new AdminModel();
        $result = $model->getByLogin($conn, $loginId);
        $row = ($result->num_rows == 1) ? $result->fetch_assoc() : null;
        $db->closeConn($conn);

        if ($row === null || !password_verify($password, $row["password"])) {
            $loginError = "Invalid Admin ID/email or password.";
            $hasError = true;
        } else {
            // Cookie: remember the email for 30 days, or forget it
            if ($remember) {
                setcookie("admin_remember_email", $loginId, time() + (30 * 24 * 60 * 60), "/");
            } else {
                setcookie("admin_remember_email", "", time() - 3600, "/");
            }

            // Session: the admin is now logged in
            session_regenerate_id(true);
            $_SESSION["admin_db_id"] = $row["id"];
            $_SESSION["admin_id"] = $row["admin_id"];
            $_SESSION["admin_name"] = $row["name"];
            $_SESSION["admin_role"] = $row["role"];
            header("Location: ../views/admin_dashboard.php");
            exit;
        }
    }
}

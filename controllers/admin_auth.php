<?php
// ============================================================
// CampusBazar — Admin authentication (controller helper)
// Session-based authentication + unauthorized access restriction.
// Included at the top of every admin controller.
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Lists used by the forms and their validation
$DEPARTMENTS  = ["CSE", "EEE", "BBA", "English", "Architecture"];
$GENDERS      = ["Male", "Female", "Other"];
$DESIGNATIONS = ["Lecturer", "Assistant Professor", "Associate Professor", "Professor"];
$ADMIN_ROLES  = ["Super Admin", "Product Manager", "Order Manager"];

function isAdminLoggedIn()
{
    return isset($_SESSION["admin_db_id"]);
}

// For pages: send visitors who are not logged in to the login page
function requireAdmin()
{
    if (!isAdminLoggedIn()) {
        header("Location: ../views/admin_login.php?required=1");
        exit;
    }
}

// For AJAX: answer with a JSON error instead of a page
function requireAdminJson()
{
    if (!isAdminLoggedIn()) {
        http_response_code(401);
        header("Content-Type: application/json");
        echo json_encode(["success" => false, "message" => "Please log in as an administrator."]);
        exit;
    }
}

function isSuperAdmin()
{
    return isset($_SESSION["admin_role"]) && $_SESSION["admin_role"] === "Super Admin";
}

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

// For pages: send visitors who are not logged in to the login page.
// For logged-in admins, get the data the shared header needs
// ($adminName, $adminRole, $adminMenu), so the view does not read the session.
function requireAdmin()
{
    global $adminName, $adminRole, $adminMenu;

    if (!isAdminLoggedIn()) {
        header("Location: ../views/admin_login.php?required=1");
        exit;
    }

    $adminName = $_SESSION["admin_name"];
    $adminRole = $_SESSION["admin_role"];
    $adminMenu = [
        "dashboard" => ["admin_dashboard.php", "Dashboard"],
        "students"  => ["admin_students.php", "Students"],
        "faculty"   => ["admin_faculty.php", "Faculty"],
        "courses"   => ["admin_courses.php", "Courses"],
        "account"   => ["admin_account.php", "My Account"],
    ];
    if (isSuperAdmin()) {
        $adminMenu["register"] = ["admin_register.php", "Add Admin"];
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

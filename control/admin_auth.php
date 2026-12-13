<?php
// ============================================================
// CampusBazar — Admin session helper (control)
// Included at the top of every admin control file.
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../model/admin_db.php";
require_once __DIR__ . "/../model/admin_demo_data.php";

// Which dashboard sections each admin role may open
$ROLE_TABS = [
    "Super Admin"     => ["overview", "users", "listings", "reports"],
    "Product Manager" => ["overview", "listings"],
    "Order Manager"   => ["overview", "reports"],
];

function isAdminLoggedIn()
{
    return isset($_SESSION["admin_db_id"]);
}

// Send visitors who are not logged in to the admin login page
function requireAdmin()
{
    if (!isAdminLoggedIn()) {
        header("Location: ../view/admin_login.php?required=1");
        exit;
    }
}

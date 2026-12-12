<?php
// ============================================================
// CampusBazar — Admin authentication helper
// Included by every admin page. Uses PHP sessions.
// Demo admin accounts live here until the team adds a database.
// Demo password for all accounts: Admin@123
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Demo admin accounts (password stored as a hash, never plain text)
$DEMO_ADMINS = [
    "ADM-2026-01" => ["name" => "M. Hasibul Khan",   "email" => "admin@campusbazar.test",    "role" => "Super Admin"],
    "ADM-2026-02" => ["name" => "Listing Moderator", "email" => "listings@campusbazar.test", "role" => "Product Manager"],
    "ADM-2026-03" => ["name" => "Dispute Manager",   "email" => "orders@campusbazar.test",   "role" => "Order Manager"],
];
$DEMO_PASSWORD_HASH = '$2y$10$.wkYTBUU9h/b0qhcZFlo8eAdqoZ3puWiDKMJccLNMA7QvvbosFLvW';

// Which dashboard sections each admin role may open
$ROLE_TABS = [
    "Super Admin"     => ["overview", "users", "listings", "reports"],
    "Product Manager" => ["overview", "listings"],
    "Order Manager"   => ["overview", "reports"],
];

// Find an admin by Admin ID or email. Returns [id, data] or null.
function cb_find_admin($login_id)
{
    global $DEMO_ADMINS;
    foreach ($DEMO_ADMINS as $id => $admin) {
        if (strcasecmp($id, $login_id) === 0 || strcasecmp($admin["email"], $login_id) === 0) {
            return [$id, $admin];
        }
    }
    return null;
}

function cb_is_admin_logged_in()
{
    return isset($_SESSION["admin_id"]);
}

// Call at the top of any admin-only page
function cb_require_admin()
{
    if (!cb_is_admin_logged_in()) {
        header("Location: admin_login.php?required=1");
        exit;
    }
}

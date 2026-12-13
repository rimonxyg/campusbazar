<?php
// ============================================================
// CampusBazar — Admin dashboard control
// Included at the top of view/admin_dashboard.php
// Handles: login check, role-based sections, admin actions,
// search/filter and the numbers shown on the Overview.
// ============================================================
require_once __DIR__ . "/admin_auth.php";
requireAdmin(); // only logged-in admins may open the dashboard

// ---------- 1. Demo data (session) ----------
seedDemoData(isset($_GET["reset"]));
$users    = $_SESSION["cb_users"];
$listings = $_SESSION["cb_listings"];
$reports  = $_SESSION["cb_reports"];

// Logged-in admin (set by admin_login_control.php)
$admin_name = $_SESSION["admin_name"];
$admin_role = $_SESSION["admin_role"];

// ---------- 2. Current tab (limited by admin role) ----------
$all_tabs = ["overview" => "Overview", "users" => "User Management", "listings" => "Listing Moderation", "reports" => "Reports & Disputes"];
$allowed_tabs = isset($ROLE_TABS[$admin_role]) ? $ROLE_TABS[$admin_role] : ["overview"];
$tabs = [];
foreach ($all_tabs as $key => $label) {
    if (in_array($key, $allowed_tabs)) {
        $tabs[$key] = $label;
    }
}
$tab = isset($_GET["tab"]) ? trim($_GET["tab"]) : "overview";
$access_denied = false;
if (!array_key_exists($tab, $all_tabs)) {
    $tab = "overview";
} elseif (!array_key_exists($tab, $tabs)) {
    $access_denied = true;
    $tab = "overview";
}

// ---------- 3. Handle actions (server-side validation) ----------
$errors = [];
$success_msg = "";
if (isset($_GET["denied"])) {
    $errors[] = "Only a Super Admin can add new admins.";
}
if ($access_denied) {
    $errors[] = "Your role (" . $admin_role . ") cannot open that section.";
}

if (isset($_POST["submit"])) {
    $entity = trim($_POST["entity"] ?? "");
    $action = trim($_POST["action"] ?? "");
    $id     = trim($_POST["id"] ?? "");

    $allowed = [
        "user"    => ["approve" => "Active", "reject" => "Rejected", "suspend" => "Suspended", "activate" => "Active"],
        "listing" => ["approve" => "Approved", "remove" => "Removed", "flag" => "Flagged"],
        "report"  => ["resolve" => "Resolved", "dismiss" => "Dismissed", "reopen" => "Open"],
    ];
    $entity_table = ["user" => "cb_users", "listing" => "cb_listings", "report" => "cb_reports"];
    $entity_tab   = ["user" => "users", "listing" => "listings", "report" => "reports"];

    if (!array_key_exists($entity, $allowed)) {
        $errors[] = "Invalid item type.";
    } elseif (!in_array($entity_tab[$entity], $allowed_tabs)) {
        $errors[] = "Your role (" . $admin_role . ") is not allowed to do this.";
    } elseif (!array_key_exists($action, $allowed[$entity])) {
        $errors[] = "Invalid action selected.";
    } elseif (!preg_match("/^[0-9]+$/", $id)) {
        $errors[] = "Invalid item ID.";
    } else {
        $new_status = $allowed[$entity][$action];
        $label = updateStatus($entity_table[$entity], $id, $new_status);
        if ($label === null) {
            $errors[] = "Item #" . $id . " was not found.";
        } else {
            $success_msg = ucfirst($entity) . " \"" . $label . "\" is now " . $new_status . ".";
            // reload the changed data
            $users    = $_SESSION["cb_users"];
            $listings = $_SESSION["cb_listings"];
            $reports  = $_SESSION["cb_reports"];
        }
    }
}

// ---------- 4. Filters for tables (GET search) ----------
$search = isset($_GET["q"]) ? trim($_GET["q"]) : "";
$status_filter = isset($_GET["status"]) ? trim($_GET["status"]) : "";

function cb_filter($rows, $search, $status, $fields)
{
    $out = [];
    foreach ($rows as $r) {
        if ($status !== "" && $r["status"] !== $status) {
            continue;
        }
        if ($search !== "") {
            $hit = false;
            foreach ($fields as $f) {
                if (stripos((string) $r[$f], $search) !== false) {
                    $hit = true;
                    break;
                }
            }
            if (!$hit) {
                continue;
            }
        }
        $out[] = $r;
    }
    return $out;
}

function cb_count($rows, $key, $value)
{
    $n = 0;
    foreach ($rows as $r) {
        if ($r[$key] === $value) {
            $n++;
        }
    }
    return $n;
}

function cb_badge($status)
{
    $cls = strtolower(str_replace(" ", "-", $status));
    return '<span class="status-badge status-' . htmlspecialchars($cls) . '">' . htmlspecialchars($status) . '</span>';
}

// Small reusable action button (POST form)
function cb_action($entity, $id, $action, $label, $class, $tab)
{
    return '<form method="post" action="admin_dashboard.php?tab=' . htmlspecialchars($tab) . '" class="inline-form">'
        . '<input type="hidden" name="entity" value="' . htmlspecialchars($entity) . '">'
        . '<input type="hidden" name="id" value="' . htmlspecialchars($id) . '">'
        . '<input type="hidden" name="action" value="' . htmlspecialchars($action) . '">'
        . '<input type="submit" name="submit" value="' . htmlspecialchars($label) . '" class="btn-mini ' . htmlspecialchars($class) . '">'
        . '</form>';
}

// ---------- 5. Stats ----------
$total_users      = count($users);
$pending_users    = cb_count($users, "status", "Pending");
$active_listings  = cb_count($listings, "status", "Approved");
$pending_listings = cb_count($listings, "status", "Pending") + cb_count($listings, "status", "Flagged");
$open_reports     = cb_count($reports, "status", "Open");

$role_counts = [
    "Student" => cb_count($users, "role", "Student"),
    "Teacher" => cb_count($users, "role", "Teacher"),
    "Alumni"  => cb_count($users, "role", "Alumni"),
];
$max_role = max(1, max($role_counts));

<?php
// ============================================================
// CampusBazar — Admin Dashboard
// Pure PHP (no database yet). Demo data lives in $_SESSION so
// that approve / reject / suspend actions persist while testing.
// Replace the seed arrays with MySQL queries once the DB exists.
// ============================================================
require "admin_auth.php";
cb_require_admin(); // only logged-in admins may open this page

// ---------- 1. Seed demo data (only once per session) ----------
if (!isset($_SESSION["cb_admin_seeded"]) || isset($_GET["reset"])) {
    $_SESSION["cb_users"] = [
        ["id" => 1, "name" => "Tanvir Ahmed",     "role" => "Student", "uid" => "22-47811-1", "email" => "tanvir@student.aiub.edu", "joined" => "2026-11-02", "status" => "Active"],
        ["id" => 2, "name" => "Nusrat Jahan",     "role" => "Alumni",  "uid" => "18-36120-2", "email" => "nusrat.j@gmail.com",      "joined" => "2026-11-20", "status" => "Pending"],
        ["id" => 3, "name" => "Dr. Kamal Hossain","role" => "Teacher", "uid" => "T-1042",     "email" => "kamal@aiub.edu",          "joined" => "2026-10-28", "status" => "Active"],
        ["id" => 4, "name" => "Rafiul Islam",     "role" => "Student", "uid" => "23-51234-3", "email" => "rafiul@student.aiub.edu", "joined" => "2026-12-01", "status" => "Pending"],
        ["id" => 5, "name" => "Sadia Rahman",     "role" => "Alumni",  "uid" => "17-33456-1", "email" => "sadia.r@yahoo.com",       "joined" => "2026-12-05", "status" => "Pending"],
        ["id" => 6, "name" => "Mahin Chowdhury",  "role" => "Student", "uid" => "21-44012-2", "email" => "mahin@student.aiub.edu",  "joined" => "2026-09-14", "status" => "Suspended"],
        ["id" => 7, "name" => "Farhana Akter",    "role" => "Teacher", "uid" => "T-1107",     "email" => "farhana@aiub.edu",        "joined" => "2026-11-11", "status" => "Active"],
    ];
    $_SESSION["cb_listings"] = [
        ["id" => 101, "title" => "Data Structures (Cormen) 3rd Ed.",  "course" => "CSE 2103", "seller" => "Tanvir Ahmed",    "price" => 650,  "type" => "Textbook",        "status" => "Pending"],
        ["id" => 102, "title" => "EEE Semester 5 Full Bundle",        "course" => "EEE 3101", "seller" => "Sadia Rahman",    "price" => 2400, "type" => "Semester Bundle", "status" => "Pending"],
        ["id" => 103, "title" => "Scientific Calculator fx-991ES",    "course" => "MAT 1102", "seller" => "Rafiul Islam",    "price" => 900,  "type" => "Lab Instrument",  "status" => "Approved"],
        ["id" => 104, "title" => "Compiler Design Handwritten Notes", "course" => "CSE 4105", "seller" => "Mahin Chowdhury", "price" => 150,  "type" => "Lecture Notes",   "status" => "Flagged"],
        ["id" => 105, "title" => "Physics Lab Kit (used)",            "course" => "PHY 1101", "seller" => "Nusrat Jahan",    "price" => 1200, "type" => "Lab Instrument",  "status" => "Approved"],
    ];
    $_SESSION["cb_reports"] = [
        ["id" => 501, "subject" => "Seller did not show up at meetup", "reporter" => "Rafiul Islam", "against" => "Mahin Chowdhury", "date" => "2026-12-08", "priority" => "High",   "status" => "Open"],
        ["id" => 502, "subject" => "Notes are photocopied, not original", "reporter" => "Tanvir Ahmed", "against" => "Mahin Chowdhury", "date" => "2026-12-09", "priority" => "Medium", "status" => "Open"],
        ["id" => 503, "subject" => "Wrong edition delivered",          "reporter" => "Farhana Akter","against" => "Tanvir Ahmed",    "date" => "2026-11-30", "priority" => "Low",    "status" => "Resolved"],
    ];
    $_SESSION["cb_admin_seeded"] = true;
}

$users    = &$_SESSION["cb_users"];
$listings = &$_SESSION["cb_listings"];
$reports  = &$_SESSION["cb_reports"];

// Logged-in admin (set by admin_login.php)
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
if ($access_denied) {
    $errors[] = "Your role (" . $admin_role . ") cannot open that section.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $entity = isset($_POST["entity"]) ? trim($_POST["entity"]) : "";
    $action = isset($_POST["action"]) ? trim($_POST["action"]) : "";
    $id     = isset($_POST["id"]) ? trim($_POST["id"]) : "";

    $allowed = [
        "user"    => ["approve" => "Active", "reject" => "Rejected", "suspend" => "Suspended", "activate" => "Active"],
        "listing" => ["approve" => "Approved", "remove" => "Removed", "flag" => "Flagged"],
        "report"  => ["resolve" => "Resolved", "dismiss" => "Dismissed", "reopen" => "Open"],
    ];

    $entity_tab = ["user" => "users", "listing" => "listings", "report" => "reports"];

    if (!isset($allowed[$entity])) {
        $errors[] = "Invalid item type.";
    } elseif (!in_array($entity_tab[$entity], $allowed_tabs)) {
        $errors[] = "Your role (" . $admin_role . ") is not allowed to do this.";
    } elseif (!isset($allowed[$entity][$action])) {
        $errors[] = "Invalid action selected.";
    } elseif ($id === "" || !is_numeric($id)) {
        $errors[] = "Invalid item ID.";
    } else {
        $new_status = $allowed[$entity][$action];
        $list_name = ["user" => "users", "listing" => "listings", "report" => "reports"][$entity];
        $found = false;
        foreach ($$list_name as $i => $row) {
            if ($row["id"] == $id) {
                $found = true;
                ${$list_name}[$i]["status"] = $new_status;
                $label = isset($row["name"]) ? $row["name"] : (isset($row["title"]) ? $row["title"] : $row["subject"]);
                $success_msg = ucfirst($entity) . " \"" . $label . "\" is now " . $new_status . ".";
                break;
            }
        }
        if (!$found) {
            $errors[] = "Item #" . $id . " was not found.";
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
        . '<input type="submit" value="' . htmlspecialchars($label) . '" class="btn-mini ' . htmlspecialchars($class) . '">'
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar — Admin Dashboard</title>
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/navbar.css">
  <link rel="stylesheet" href="css/forms.css">
  <link rel="stylesheet" href="css/admin/admin.css">
  <link rel="stylesheet" href="css/admin/dashboard.css">
</head>
<body>

  <!-- Navigation Header -->
  <header class="main-header">
    <div class="navbar-container">
      <a href="index.php" class="brand-logo">
        <div class="brand-icon">CB</div>
        <div class="brand-text">
          <div class="brand-title">Campus<span>Bazar</span></div>
          <div class="brand-subtitle">AIUB Student Exchange</div>
        </div>
      </a>

      <nav>
        <ul class="nav-menu">
          <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
          <li class="nav-item"><a href="admin_dashboard.php" class="nav-link active">Admin Dashboard</a></li>
        </ul>
      </nav>

      <div class="nav-actions">
        <span class="admin-who"><?php echo htmlspecialchars($admin_name); ?> <span class="admin-badge"><?php echo htmlspecialchars($admin_role); ?></span></span>
        <a href="admin_logout.php" class="btn btn-outline">Logout</a>
      </div>
    </div>
  </header>

  <div class="dash-layout">

    <!-- Sidebar -->
    <aside class="dash-sidebar">
      <div class="dash-sidebar-title">Admin Panel</div>
      <ul class="dash-menu">
        <?php foreach ($tabs as $key => $label): ?>
          <li>
            <a href="admin_dashboard.php?tab=<?php echo $key; ?>" class="<?php echo ($tab === $key) ? "active" : ""; ?>">
              <?php echo htmlspecialchars($label); ?>
              <?php if ($key === "users" && $pending_users > 0): ?><span class="menu-count"><?php echo $pending_users; ?></span><?php endif; ?>
              <?php if ($key === "listings" && $pending_listings > 0): ?><span class="menu-count"><?php echo $pending_listings; ?></span><?php endif; ?>
              <?php if ($key === "reports" && $open_reports > 0): ?><span class="menu-count"><?php echo $open_reports; ?></span><?php endif; ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
      <a href="admin_dashboard.php?reset=1&amp;tab=<?php echo $tab; ?>" class="dash-reset">Reset demo data</a>
    </aside>

    <!-- Main Content -->
    <main class="dash-main">
      <div class="dash-page-head">
        <h2><?php echo htmlspecialchars($tabs[$tab]); ?></h2>
        <p>Manage users, verify credentials, moderate listings and handle disputes.</p>
      </div>

      <!-- Server-side PHP Alert Messages -->
      <?php if (!empty($success_msg)): ?>
        <div class="form-alert form-alert-success">
          <strong>✓ Success!</strong> <?php echo htmlspecialchars($success_msg); ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="form-alert form-alert-error">
          <strong>⚠ Action failed:</strong>
          <ul>
            <?php foreach ($errors as $err): ?>
              <li><?php echo htmlspecialchars($err); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if ($tab === "overview"): ?>
        <!-- ================= OVERVIEW ================= -->
        <div class="stat-grid">
          <div class="stat-card"><div class="stat-label">Total Users</div><div class="stat-value"><?php echo $total_users; ?></div></div>
          <div class="stat-card stat-warn"><div class="stat-label">Pending Verifications</div><div class="stat-value"><?php echo $pending_users; ?></div></div>
          <div class="stat-card"><div class="stat-label">Active Listings</div><div class="stat-value"><?php echo $active_listings; ?></div></div>
          <div class="stat-card stat-warn"><div class="stat-label">Listings to Review</div><div class="stat-value"><?php echo $pending_listings; ?></div></div>
          <div class="stat-card stat-danger"><div class="stat-label">Open Reports</div><div class="stat-value"><?php echo $open_reports; ?></div></div>
        </div>

        <div class="dash-two-col">
          <section class="dash-panel">
            <h3>Users by Role</h3>
            <?php foreach ($role_counts as $r => $n): ?>
              <div class="bar-row">
                <span class="bar-label"><?php echo $r; ?></span>
                <span class="bar-track"><span class="bar-fill" style="width: <?php echo round($n / $max_role * 100); ?>%"></span></span>
                <span class="bar-num"><?php echo $n; ?></span>
              </div>
            <?php endforeach; ?>
          </section>

          <section class="dash-panel">
            <h3>Needs Your Attention</h3>
            <ul class="todo-list">
              <?php if (isset($tabs["users"])): ?>
              <li><a href="admin_dashboard.php?tab=users&amp;status=Pending"><?php echo $pending_users; ?> account(s) waiting for verification</a></li>
              <?php endif; ?>
              <?php if (isset($tabs["listings"])): ?>
              <li><a href="admin_dashboard.php?tab=listings&amp;status=Pending"><?php echo cb_count($listings, "status", "Pending"); ?> listing(s) waiting for approval</a></li>
              <li><a href="admin_dashboard.php?tab=listings&amp;status=Flagged"><?php echo cb_count($listings, "status", "Flagged"); ?> flagged listing(s)</a></li>
              <?php endif; ?>
              <?php if (isset($tabs["reports"])): ?>
              <li><a href="admin_dashboard.php?tab=reports&amp;status=Open"><?php echo $open_reports; ?> open report(s) / dispute(s)</a></li>
              <?php endif; ?>
            </ul>
          </section>
        </div>

      <?php else: ?>
        <?php
          if ($tab === "users") {
              $rows = cb_filter($users, $search, $status_filter, ["name", "email", "uid", "role"]);
              $status_options = ["Active", "Pending", "Suspended", "Rejected"];
          } elseif ($tab === "listings") {
              $rows = cb_filter($listings, $search, $status_filter, ["title", "course", "seller", "type"]);
              $status_options = ["Pending", "Approved", "Flagged", "Removed"];
          } else {
              $rows = cb_filter($reports, $search, $status_filter, ["subject", "reporter", "against"]);
              $status_options = ["Open", "Resolved", "Dismissed"];
          }
        ?>

        <!-- Search & Filter (GET) -->
        <form method="get" action="admin_dashboard.php" class="dash-filter">
          <input type="hidden" name="tab" value="<?php echo $tab; ?>">
          <input type="text" name="q" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
          <select name="status">
            <option value="">All statuses</option>
            <?php foreach ($status_options as $opt): ?>
              <option value="<?php echo $opt; ?>" <?php echo ($status_filter === $opt) ? "selected" : ""; ?>><?php echo $opt; ?></option>
            <?php endforeach; ?>
          </select>
          <input type="submit" value="Filter" class="btn btn-primary">
          <a href="admin_dashboard.php?tab=<?php echo $tab; ?>" class="btn btn-outline">Clear</a>
        </form>

        <div class="dash-panel table-wrap">
          <table class="dash-table">
            <?php if ($tab === "users"): ?>
              <thead><tr><th>Name</th><th>Role</th><th>ID</th><th>Email</th><th>Joined</th><th>Status</th><th>Actions</th></tr></thead>
              <tbody>
                <?php foreach ($rows as $u): ?>
                  <tr>
                    <td><?php echo htmlspecialchars($u["name"]); ?></td>
                    <td><?php echo htmlspecialchars($u["role"]); ?></td>
                    <td><?php echo htmlspecialchars($u["uid"]); ?></td>
                    <td><?php echo htmlspecialchars($u["email"]); ?></td>
                    <td><?php echo htmlspecialchars($u["joined"]); ?></td>
                    <td><?php echo cb_badge($u["status"]); ?></td>
                    <td class="actions">
                      <?php if ($u["status"] === "Pending"): ?>
                        <?php echo cb_action("user", $u["id"], "approve", "Verify", "btn-ok", $tab); ?>
                        <?php echo cb_action("user", $u["id"], "reject", "Reject", "btn-bad", $tab); ?>
                      <?php elseif ($u["status"] === "Active"): ?>
                        <?php echo cb_action("user", $u["id"], "suspend", "Suspend", "btn-bad", $tab); ?>
                      <?php else: ?>
                        <?php echo cb_action("user", $u["id"], "activate", "Activate", "btn-ok", $tab); ?>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>

            <?php elseif ($tab === "listings"): ?>
              <thead><tr><th>Title</th><th>Course</th><th>Type</th><th>Seller</th><th>Price (৳)</th><th>Status</th><th>Actions</th></tr></thead>
              <tbody>
                <?php foreach ($rows as $l): ?>
                  <tr>
                    <td><?php echo htmlspecialchars($l["title"]); ?></td>
                    <td class="nowrap"><?php echo htmlspecialchars($l["course"]); ?></td>
                    <td><?php echo htmlspecialchars($l["type"]); ?></td>
                    <td><?php echo htmlspecialchars($l["seller"]); ?></td>
                    <td><?php echo number_format($l["price"]); ?></td>
                    <td><?php echo cb_badge($l["status"]); ?></td>
                    <td class="actions">
                      <?php if ($l["status"] !== "Approved"): ?>
                        <?php echo cb_action("listing", $l["id"], "approve", "Approve", "btn-ok", $tab); ?>
                      <?php endif; ?>
                      <?php if ($l["status"] === "Approved"): ?>
                        <?php echo cb_action("listing", $l["id"], "flag", "Flag", "btn-warn", $tab); ?>
                      <?php endif; ?>
                      <?php if ($l["status"] !== "Removed"): ?>
                        <?php echo cb_action("listing", $l["id"], "remove", "Remove", "btn-bad", $tab); ?>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>

            <?php else: ?>
              <thead><tr><th>#</th><th>Subject</th><th>Reported By</th><th>Against</th><th>Date</th><th>Priority</th><th>Status</th><th>Actions</th></tr></thead>
              <tbody>
                <?php foreach ($rows as $r): ?>
                  <tr>
                    <td><?php echo $r["id"]; ?></td>
                    <td><?php echo htmlspecialchars($r["subject"]); ?></td>
                    <td><?php echo htmlspecialchars($r["reporter"]); ?></td>
                    <td><?php echo htmlspecialchars($r["against"]); ?></td>
                    <td><?php echo htmlspecialchars($r["date"]); ?></td>
                    <td><?php echo cb_badge($r["priority"]); ?></td>
                    <td><?php echo cb_badge($r["status"]); ?></td>
                    <td class="actions">
                      <?php if ($r["status"] === "Open"): ?>
                        <?php echo cb_action("report", $r["id"], "resolve", "Resolve", "btn-ok", $tab); ?>
                        <?php echo cb_action("report", $r["id"], "dismiss", "Dismiss", "btn-bad", $tab); ?>
                      <?php else: ?>
                        <?php echo cb_action("report", $r["id"], "reopen", "Reopen", "btn-warn", $tab); ?>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            <?php endif; ?>
          </table>

          <?php if (empty($rows)): ?>
            <p class="empty-note">No records match your search.</p>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </main>
  </div>

</body>
</html>

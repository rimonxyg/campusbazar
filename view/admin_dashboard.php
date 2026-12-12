<?php include "../control/admin_dashboard_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar — Admin Dashboard</title>
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/forms.css">
  <link rel="stylesheet" href="../css/admin/admin.css">
  <link rel="stylesheet" href="../css/admin/dashboard.css">
</head>
<body>

  <!-- Navigation Header -->
  <header class="main-header">
    <div class="navbar-container">
      <a href="../index.php" class="brand-logo">
        <div class="brand-icon">CB</div>
        <div class="brand-text">
          <div class="brand-title">Campus<span>Bazar</span></div>
          <div class="brand-subtitle">AIUB Student Exchange</div>
        </div>
      </a>

      <nav>
        <ul class="nav-menu">
          <li class="nav-item"><a href="../index.php" class="nav-link">Home</a></li>
          <li class="nav-item"><a href="admin_dashboard.php" class="nav-link active">Admin Dashboard</a></li>
        </ul>
      </nav>

      <div class="nav-actions">
        <span class="admin-who"><?php echo htmlspecialchars($admin_name); ?> <span class="admin-badge"><?php echo htmlspecialchars($admin_role); ?></span></span>
        <a href="../control/admin_logout_control.php" class="btn btn-outline">Logout</a>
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

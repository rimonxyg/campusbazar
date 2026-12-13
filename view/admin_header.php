<?php
// Shared header for logged-in admin pages.
// Set $activePage ("dashboard", "account" or "register") before including.
?>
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
          <li class="nav-item"><a href="admin_dashboard.php" class="nav-link <?php echo ($activePage === "dashboard") ? "active" : ""; ?>">Dashboard</a></li>
          <li class="nav-item"><a href="admin_account.php" class="nav-link <?php echo ($activePage === "account") ? "active" : ""; ?>">My Account</a></li>
          <?php if ($_SESSION["admin_role"] === "Super Admin"): ?>
            <li class="nav-item"><a href="admin_register.php" class="nav-link <?php echo ($activePage === "register") ? "active" : ""; ?>">Add Admin</a></li>
          <?php endif; ?>
        </ul>
      </nav>

      <div class="nav-actions">
        <span class="admin-who"><?php echo htmlspecialchars($_SESSION["admin_name"]); ?> <span class="admin-badge"><?php echo htmlspecialchars($_SESSION["admin_role"]); ?></span></span>
        <a href="../control/admin_logout_control.php" class="btn btn-outline">Logout</a>
      </div>
    </div>
  </header>

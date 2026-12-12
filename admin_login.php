<?php
// ============================================================
// CampusBazar — Admin Login
// Separate login for administrators (shared login.php is not touched).
// Checks the demo admin accounts in admin_auth.php and starts a session.
// ============================================================
require "admin_auth.php";

// Already logged in? Go straight to the dashboard.
if (cb_is_admin_logged_in()) {
    header("Location: admin_dashboard.php");
    exit;
}

// Initialize form variables
$login_id = "";
$password = "";

// Errors and info message
$errors = [];
$info_msg = "";

if (isset($_GET["logout"])) {
    $info_msg = "You have been logged out successfully.";
} elseif (isset($_GET["required"])) {
    $info_msg = "Please log in as an administrator to open the dashboard.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Retrieve & sanitize inputs
    $login_id = isset($_POST["login_id"]) ? trim($_POST["login_id"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";

    // 2. Validate Admin ID / Email
    if (empty($login_id)) {
        $errors["login_id"] = "Please enter your Admin ID or email.";
    }

    // 3. Validate Password
    if (strlen($password) < 8) {
        $errors["password"] = "Password must be at least 8 characters long!";
    }

    // 4. Check credentials
    if (empty($errors)) {
        $found = cb_find_admin($login_id);
        if ($found === null || !password_verify($password, $DEMO_PASSWORD_HASH)) {
            $errors["login"] = "Invalid Admin ID/email or password.";
        } else {
            session_regenerate_id(true);
            $_SESSION["admin_id"]   = $found[0];
            $_SESSION["admin_name"] = $found[1]["name"];
            $_SESSION["admin_role"] = $found[1]["role"];
            header("Location: admin_dashboard.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar — Admin Login</title>
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/navbar.css">
  <link rel="stylesheet" href="css/forms.css">
  <link rel="stylesheet" href="css/admin/admin.css">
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
          <li class="nav-item"><a href="admin.php" class="nav-link">Admin Registration</a></li>
          <li class="nav-item"><a href="admin_login.php" class="nav-link active">Admin Login</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="auth-page">
    <div class="form-container form-container-narrow">
      <div class="admin-header-banner">
        <span class="admin-badge">System Administration</span>
        <h2>Admin Login</h2>
        <p>Sign in to manage users, listings and disputes.</p>
      </div>

      <!-- Server-side PHP Alert Messages -->
      <?php if (!empty($info_msg) && empty($errors)): ?>
        <div class="form-alert form-alert-success">
          <?php echo htmlspecialchars($info_msg); ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="form-alert form-alert-error">
          <strong>⚠ Please fix the following errors:</strong>
          <ul>
            <?php foreach ($errors as $err): ?>
              <li><?php echo htmlspecialchars($err); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form action="" method="post" id="adminLoginForm" novalidate>
        <fieldset>
          <legend>Administrator Credentials</legend>
          <table class="form-table">
            <tr>
              <td><label for="login_id">Admin ID / Email:</label></td>
              <td>
                <input type="text" id="login_id" name="login_id" placeholder="e.g. ADM-2026-01" value="<?php echo htmlspecialchars($login_id); ?>" required>
                <?php if (isset($errors["login_id"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["login_id"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>

            <tr>
              <td><label for="password">Password:</label></td>
              <td>
                <input type="password" id="password" name="password" placeholder="Enter password (min 8 chars)" required>
                <?php if (isset($errors["password"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["password"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>
          </table>
        </fieldset>

        <div class="form-actions">
          <input type="submit" value="Login to Dashboard" class="btn-submit">
          <input type="reset" value="Clear" class="btn-reset">
        </div>

        <div class="form-footer-nav">
          <p>Demo accounts: ADM-2026-01 (Super Admin), ADM-2026-02 (Product Manager), ADM-2026-03 (Order Manager). Password: Admin@123</p>
          <p>Not registered? <a href="admin.php">Admin Registration</a></p>
        </div>
      </form>
    </div>
  </main>

</body>
</html>

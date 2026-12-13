<?php include "../controllers/admin_login_controller.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar Admin — Login</title>
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/forms.css">
  <link rel="stylesheet" href="../css/admin/admin.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

  <!-- Navigation Header -->
  <header class="main-header">
    <div class="navbar-container">
      <a href="../index.php" class="brand-logo">
        <div class="brand-icon">CB</div>
        <div class="brand-text">
          <div class="brand-title">Campus<span>Bazar</span></div>
          <div class="brand-subtitle">Admin Panel</div>
        </div>
      </a>

      <nav>
        <ul class="nav-menu">
          <li class="nav-item"><a href="../index.php" class="nav-link">Home</a></li>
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
        <p>Sign in to manage students, faculty and courses.</p>
      </div>

      <?php if ($infoMsg !== "" && !$hasError): ?>
        <div class="form-alert form-alert-success"><?php echo htmlspecialchars($infoMsg); ?></div>
      <?php endif; ?>

      <?php if ($loginError !== ""): ?>
        <div class="form-alert form-alert-error"><strong>⚠ <?php echo htmlspecialchars($loginError); ?></strong></div>
      <?php endif; ?>

      <form action="" method="post" id="adminLoginForm" onsubmit="return validateLoginForm()" novalidate>
        <fieldset>
          <legend>Administrator Credentials</legend>
          <table class="form-table">
            <tr>
              <td><label for="loginId">Admin ID / Email:</label></td>
              <td>
                <input type="text" id="loginId" name="loginId" placeholder="e.g. admin@campusbazar.test" value="<?php echo htmlspecialchars($loginId); ?>">
                <span class="field-error" id="loginIdError"><?php echo htmlspecialchars($loginIdError); ?></span>
              </td>
            </tr>
            <tr>
              <td><label for="password">Password:</label></td>
              <td>
                <input type="password" id="password" name="password" placeholder="Enter password">
                <span class="field-error" id="passwordError"><?php echo htmlspecialchars($passwordError); ?></span>
              </td>
            </tr>
            <tr>
              <td></td>
              <td>
                <label class="checkbox-inline">
                  <input type="checkbox" id="remember" name="remember" <?php echo $remember ? "checked" : ""; ?>>
                  Remember my email (cookie, 30 days)
                </label>
              </td>
            </tr>
          </table>
        </fieldset>

        <div class="form-actions">
          <input type="submit" name="submit" value="Login to Dashboard" class="btn-submit">
          <input type="reset" value="Clear" class="btn-reset">
        </div>

        <div class="form-footer-nav">
          <p>Demo accounts: ADM-2026-01 (Super Admin), ADM-2026-02 (Product Manager), ADM-2026-03 (Order Manager). Password: Admin@123</p>
        </div>
      </form>
    </div>
  </main>

  <script src="../assets/js/admin_validation.js"></script>
</body>
</html>

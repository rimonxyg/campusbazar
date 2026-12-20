<?php
// Initialize form variables
$role = "student";
$login_id = "";
$login_password = "";
$remember = false;

// Errors and success message
$errors = [];
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Retrieve inputs
    $role = isset($_POST["role"]) ? trim($_POST["role"]) : "student";
    $login_id = isset($_POST["login_id"]) ? trim($_POST["login_id"]) : "";
    $login_password = isset($_POST["login_password"]) ? $_POST["login_password"] : "";
    $remember = isset($_POST["remember"]);

    // 2. Validate Email or ID
    if (empty($login_id)) {
        $errors["login_id"] = "Please enter your Email or User ID.";
    }

    // 3. Validate Password (minimum 8 characters)
    if (strlen($login_password) < 8) {
        $errors["login_password"] = "Password must be at least 8 characters long!";
    }

    // Admin role: check the Admin ID / email and password in the database
    // (same check as views/admin_login.php). Wrong details = error, not success.
    if (empty($errors) && $role === "admin") {
        require_once __DIR__ . "/controllers/admin_auth.php";
        require_once __DIR__ . "/models/AdminModel.php";
        $db = new Database();
        $conn = $db->openConn();
        $adminModel = new AdminModel();
        $row = $adminModel->getByLogin($conn, $login_id);
        $db->closeConn($conn);

        if ($row === null || !password_verify($login_password, $row["password"])) {
            $errors["login_password"] = "Invalid Admin ID/email or password.";
        } else {
            session_regenerate_id(true);
            $_SESSION["admin_db_id"] = $row["id"];
            $_SESSION["admin_id"] = $row["admin_id"];
            $_SESSION["admin_name"] = $row["name"];
            $_SESSION["admin_role"] = $row["role"];
            header("Location: views/admin_dashboard.php");
            exit;
        }
    }

    // If no errors, success
    if (empty($errors)) {
        $role_label = ucfirst($role);
        $success_msg = "Login Successful! Welcome back to CampusBazar (" . htmlspecialchars($role_label) . ").";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar — Unified Login</title>
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/navbar.css">
  <link rel="stylesheet" href="css/forms.css">
  <link rel="stylesheet" href="css/auth/login.css">
</head>
<body>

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
          <li class="nav-item"><a href="student_registration.php" class="nav-link">Student Portal</a></li>
          <li class="nav-item"><a href="alumni_registration.php" class="nav-link">Alumni Portal</a></li>
          <li class="nav-item"><a href="teacher.php" class="nav-link">Faculty Portal</a></li>
          <li class="nav-item"><a href="admin.php" class="nav-link">Admin Portal</a></li>
        </ul>
      </nav>

      <div class="nav-actions">
        <a href="index.php" class="btn btn-outline">Back to Home</a>
      </div>
    </div>
  </header>

  <main class="auth-page">
    <div class="form-container form-container-narrow">
      <div class="login-brand-header">
        <h2>Welcome Back</h2>
        <h3>Unified Portal for Students, Teachers, Alumni &amp; Admins</h3>
      </div>

      <!-- Server-side PHP Validation Alert Messages -->
      <?php if (!empty($success_msg)): ?>
        <div class="form-alert form-alert-success">
          <strong>✓ Success!</strong> <?php echo $success_msg; ?>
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

      <form action="" method="post" id="loginForm" novalidate>
        <!-- Role Selection -->
        <div class="role-selector-box">
          <span class="role-selector-title">Select Your Role:</span>
          <div class="role-options">
            <div>
              <input type="radio" name="role" id="role_student" value="student" <?php echo ($role === "student") ? "checked" : ""; ?>>
              <label for="role_student" class="role-radio-label">🎓 Student</label>
            </div>
            <div>
              <input type="radio" name="role" id="role_teacher" value="teacher" <?php echo ($role === "teacher") ? "checked" : ""; ?>>
              <label for="role_teacher" class="role-radio-label">👨‍🏫 Teacher</label>
            </div>
            <div>
              <input type="radio" name="role" id="role_alumni" value="alumni" <?php echo ($role === "alumni") ? "checked" : ""; ?>>
              <label for="role_alumni" class="role-radio-label">🤝 Alumni</label>
            </div>
            <div>
              <input type="radio" name="role" id="role_admin" value="admin" <?php echo ($role === "admin") ? "checked" : ""; ?>>
              <label for="role_admin" class="role-radio-label">🛡️ Admin</label>
            </div>
          </div>
        </div>

        <fieldset>
          <legend>Sign In Credentials</legend>
          <table class="form-table">
            <tr>
              <td><label for="login_id">Email or ID:</label></td>
              <td>
                <input type="text" name="login_id" id="login_id" placeholder="e.g. 21-xxxxx-1 or user@aiub.edu" value="<?php echo htmlspecialchars($login_id); ?>" required>
                <?php if (isset($errors["login_id"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["login_id"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>
            <tr>
              <td><label for="login_password">Password:</label></td>
              <td>
                <input type="password" name="login_password" id="login_password" placeholder="Enter your password" required>
                <?php if (isset($errors["login_password"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["login_password"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>
            <tr>
              <td></td>
              <td>
                <div class="checkbox-item">
                  <input type="checkbox" name="remember" id="remember" <?php echo $remember ? "checked" : ""; ?>>
                  <label for="remember">Remember me on this browser</label>
                </div>
              </td>
            </tr>
          </table>
        </fieldset>

        <div class="form-actions">
          <input type="submit" value="Sign In" class="btn-submit">
          <input type="reset" value="Clear" class="btn-reset">
        </div>

        <!-- Registration Link Cards -->
        <div class="register-links-card">
          <h4>New to CampusBazar? Select your role to register:</h4>
          <div class="register-buttons-grid">
            <a href="student_registration.php" class="register-btn">🎒 Register Student</a>
            <a href="alumni_registration.php" class="register-btn">🎓 Register Alumni</a>
            <a href="teacher.php" class="register-btn">👨‍🏫 Register Faculty</a>
            <a href="admin.php" class="register-btn">🛡️ Register Admin</a>
          </div>
        </div>
      </form>
    </div>
  </main>

  <!-- Client-side JavaScript turned off for PHP server-side validation testing -->
  <!-- <script src="js/login.js"></script> -->
</body>
</html>

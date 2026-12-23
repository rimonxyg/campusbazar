<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar — Unified Login</title>
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/forms.css">
  <link rel="stylesheet" href="../css/auth/login.css">
</head>
<body>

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
          <li class="nav-item"><a href="../controler/student_control.php" class="nav-link">Student Portal</a></li>
          <li class="nav-item"><a href="../controler/alumni_control.php" class="nav-link">Alumni Portal</a></li>
          <li class="nav-item"><a href="teacher.php" class="nav-link">Faculty Portal</a></li>
          <li class="nav-item"><a href="admin.php" class="nav-link">Admin Portal</a></li>
        </ul>
      </nav>

      <div class="nav-actions">
        <a href="../index.php" class="btn btn-outline">Back to Home</a>
      </div>
    </div>
  </header>

  <main class="auth-page">
    <div class="form-container form-container-narrow">
      <div class="login-brand-header">
        <h2>Welcome Back</h2>
        <h3>Unified Portal for Students, Teachers, Alumni &amp; Admins</h3>
      </div>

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

      <form action="../controler/login_control.php" method="post" id="loginForm" novalidate>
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
          <button type="submit" name="login" class="btn-submit">Sign In</button>
          <button type="reset" class="btn-reset">Clear</button>
        </div>

        <div class="register-links-card">
          <h4>New to CampusBazar? Select your role to register:</h4>
          <div class="register-buttons-grid">
            <a href="../controler/student_control.php" class="register-btn">🎒 Register Student</a>
            <a href="../controler/alumni_control.php" class="register-btn">🎓 Register Alumni</a>
            <a href="teacher.php" class="register-btn">👨‍🏫 Register Faculty</a>
            <a href="admin.php" class="register-btn">🛡️ Register Admin</a>
          </div>
        </div>
      </form>
    </div>
  </main>

</body>
</html>
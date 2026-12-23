<?php
$login_id = $errors = "";
if (isset($_COOKIE["remember_email"])) {
    $login_id = $_COOKIE["remember_email"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar - Unified Login</title>
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/forms.css">
  <link rel="stylesheet" href="../css/auth/login.css">
</head>
<body>

  <header class="main-header">
    <div class="navbar-container">
      <a href="home.php" class="brand-logo">
        <div class="brand-icon">CB</div>
        <div class="brand-text">
          <div class="brand-title">Campus<span>Bazar</span></div>
          <div class="brand-subtitle">AIUB Student Exchange</div>
        </div>
      </a>
      <nav>
        <ul class="nav-menu">
          <li class="nav-item"><a href="home.php" class="nav-link">Home</a></li>
          <li class="nav-item"><a href="registration.php" class="nav-link">Student Portal</a></li>
        </ul>
      </nav>
      <div class="nav-actions">
        <a href="home.php" class="btn btn-outline">Back to Home</a>
      </div>
    </div>
  </header>

  <main class="auth-page">
    <div class="form-container form-container-narrow">
      <div class="login-brand-header">
        <h2>Welcome Back</h2>
        <h3>Student Portal Login</h3>
      </div>

      <form action="../control/login_control.php" method="post" id="loginForm">
        <fieldset>
          <legend>Sign In Credentials</legend>
          <table class="form-table">
            <tr>
              <td><label for="login_id">Email:</label></td>
              <td>
                <input type="text" name="login_id" id="login_id"
                       placeholder="user@student.aiub.edu"
                       value="<?php echo htmlspecialchars($login_id); ?>" required>
              </td>
            </tr>
            <tr>
              <td><label for="login_password">Password:</label></td>
              <td>
                <input type="password" name="login_password" id="login_password"
                       placeholder="Enter your password" required>
              </td>
            </tr>
            <tr>
              <td></td>
              <td>
                <div class="checkbox-item">
                  <input type="checkbox" name="remember" id="remember">
                  <label for="remember">Remember me on this browser</label>
                </div>
              </td>
            </tr>
          </table>
        </fieldset>

        <div class="form-actions">
          <input type="submit" name="login" value="Sign In" class="btn-submit">
          <input type="reset" value="Clear" class="btn-reset">
        </div>

        <div class="form-footer-nav">
          <p>New to CampusBazar? <a href="registration.php">Register as Student</a></p>
        </div>
      </form>
    </div>
  </main>
</body>
</html>

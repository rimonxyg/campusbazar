<?php
// Initialize form variables
$name = "";
$email = "";
$adminid = "";
$phone = "";
$role = "";
$password = "";
$confirm = "";

// Errors and success message
$errors = [];
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Retrieve & sanitize inputs
    $name = isset($_POST["name"]) ? trim($_POST["name"]) : "";
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $adminid = isset($_POST["adminid"]) ? trim($_POST["adminid"]) : "";
    $phone = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
    $role = isset($_POST["role"]) ? trim($_POST["role"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";
    $confirm = isset($_POST["confirm"]) ? $_POST["confirm"] : "";

    // 2. Validate Name
    if (empty($name)) {
        $errors["name"] = "Please enter administrator full name (minimum 3 characters).";
    } elseif (strlen($name) < 3) {
        $errors["name"] = "Administrator full name must be at least 3 characters long.";
    }

    // 3. Validate Email
    if (empty($email)) {
        $errors["email"] = "Please enter an admin email address.";
    } elseif (strpos($email, "@") === false || strpos($email, ".") === false) {
        $errors["email"] = "Please enter a valid admin email address.";
    }

    // 4. Validate Admin ID
    if (empty($adminid)) {
        $errors["adminid"] = "Please enter the Admin ID.";
    }

    // 5. Validate Phone Number
    if (empty($phone) || !is_numeric($phone) || strlen($phone) < 11) {
        $errors["phone"] = "Please enter a valid 11-digit phone number.";
    }

    // 6. Validate Role
    if (empty($role)) {
        $errors["role"] = "Please select an administrative role.";
    }

    // 7. Validate Password
    if (strlen($password) < 8) {
        $errors["password"] = "Password must be at least 8 characters long!";
    }

    // 8. Validate Confirm Password
    if ($password !== $confirm) {
        $errors["confirm"] = "Passwords do not match!";
    }

    // If no errors, success
    if (empty($errors)) {
        $success_msg = "Admin Registered Successfully! Account created for " . htmlspecialchars($name) . " (" . htmlspecialchars($role) . ").";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar — Admin Registration</title>
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/forms.css">
  <link rel="stylesheet" href="../css/admin/admin.css">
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
          <li class="nav-item"><a href="student_registration.php" class="nav-link">Student Portal</a></li>
          <li class="nav-item"><a href="alumni_registration.php" class="nav-link">Alumni Portal</a></li>
          <li class="nav-item"><a href="teacher.php" class="nav-link">Faculty Portal</a></li>
          <li class="nav-item"><a href="admin.php" class="nav-link active">Admin Portal</a></li>
        </ul>
      </nav>

      <div class="nav-actions">
        <a href="login.php" class="btn btn-outline">Admin Login</a>
      </div>
    </div>
  </header>

  <main class="auth-page">
    <div class="form-container form-container-narrow">
      <div class="admin-header-banner">
        <span class="admin-badge">System Administration</span>
        <h2>Admin Registration</h2>
        <p>Register internal management credentials for marketplace moderators and managers.</p>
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

      <form action="" method="post" id="adminForm" novalidate>
        <fieldset>
          <legend>Administrator Credentials</legend>
          <table class="form-table">
            <tr>
              <td><label for="name">Full Name:</label></td>
              <td>
                <input type="text" id="name" name="name" placeholder="Enter administrator name" value="<?php echo htmlspecialchars($name); ?>" required>
                <?php if (isset($errors["name"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["name"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>

            <tr>
              <td><label for="email">Admin Email:</label></td>
              <td>
                <input type="email" id="email" name="email" placeholder="admin@campusbazar.test" value="<?php echo htmlspecialchars($email); ?>" required>
                <?php if (isset($errors["email"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["email"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>

            <tr>
              <td><label for="adminid">Admin ID:</label></td>
              <td>
                <input type="text" id="adminid" name="adminid" placeholder="e.g. ADM-2026-01" value="<?php echo htmlspecialchars($adminid); ?>" required>
                <?php if (isset($errors["adminid"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["adminid"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>

            <tr>
              <td><label for="phone">Phone:</label></td>
              <td>
                <input type="tel" id="phone" name="phone" placeholder="017xxxxxxxx" value="<?php echo htmlspecialchars($phone); ?>" required>
                <?php if (isset($errors["phone"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["phone"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>

            <tr>
              <td><label for="role">Admin Role:</label></td>
              <td>
                <select id="role" name="role" required>
                  <option value="">Select Administrative Role</option>
                  <option value="Super Admin" <?php echo ($role === "Super Admin") ? "selected" : ""; ?>>Super Admin (Full Access)</option>
                  <option value="Product Manager" <?php echo ($role === "Product Manager") ? "selected" : ""; ?>>Product &amp; Listing Moderator</option>
                  <option value="Order Manager" <?php echo ($role === "Order Manager") ? "selected" : ""; ?>>Order &amp; Dispute Manager</option>
                </select>
                <?php if (isset($errors["role"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["role"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>

            <tr>
              <td><label for="password">Password:</label></td>
              <td>
                <input type="password" id="password" name="password" placeholder="Enter password (min 8 chars)" minlength="8" required>
                <?php if (isset($errors["password"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["password"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>

            <tr>
              <td><label for="confirm">Confirm Password:</label></td>
              <td>
                <input type="password" id="confirm" name="confirm" placeholder="Confirm password" minlength="8" required>
                <?php if (isset($errors["confirm"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["confirm"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>
          </table>
        </fieldset>

        <div class="form-actions">
          <input type="submit" value="Register Admin" class="btn-submit">
          <input type="reset" value="Clear" class="btn-reset">
        </div>

        <div class="form-footer-nav">
          <p>Already an administrator? <a href="login.php">Sign In to Dashboard</a></p>
        </div>
      </form>
    </div>
  </main>

  <!-- Client-side JavaScript turned off for PHP server-side validation testing -->
  <!-- <script src="js/admin.js"></script> -->
</body>
</html>

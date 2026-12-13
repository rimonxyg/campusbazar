<?php include "../control/admin_register_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar — Add Admin</title>
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/forms.css">
  <link rel="stylesheet" href="../css/admin/admin.css">
  <link rel="stylesheet" href="../css/admin/dashboard.css">
</head>
<body>

<?php $activePage = "register"; include "admin_header.php"; ?>

  <main class="auth-page">
    <div class="form-container form-container-narrow">
      <div class="admin-header-banner">
        <span class="admin-badge">Super Admin only</span>
        <h2>Add New Admin</h2>
        <p>Create a login for a marketplace moderator or manager.</p>
      </div>

      <?php if ($successMsg !== ""): ?>
        <div class="form-alert form-alert-success"><strong>✓ Success!</strong> <?php echo htmlspecialchars($successMsg); ?></div>
      <?php endif; ?>
      <?php if ($dbError !== ""): ?>
        <div class="form-alert form-alert-error"><strong>⚠ <?php echo htmlspecialchars($dbError); ?></strong></div>
      <?php endif; ?>

      <form action="" method="post" id="adminRegisterForm" onsubmit="return myVal()" novalidate>
        <fieldset>
          <legend>Administrator Details</legend>
          <table class="form-table">
            <tr>
              <td><label for="name">Full Name:</label></td>
              <td>
                <input type="text" id="name" name="name" placeholder="Enter full name" value="<?php echo htmlspecialchars($name); ?>">
                <span class="field-error" id="nameError"><?php echo htmlspecialchars($nameError); ?></span>
              </td>
            </tr>
            <tr>
              <td><label for="email">Email:</label></td>
              <td>
                <input type="email" id="email" name="email" placeholder="name@campusbazar.test" value="<?php echo htmlspecialchars($email); ?>">
                <span class="field-error" id="emailError"><?php echo htmlspecialchars($emailError); ?></span>
              </td>
            </tr>
            <tr>
              <td><label for="adminId">Admin ID:</label></td>
              <td>
                <input type="text" id="adminId" name="adminId" placeholder="e.g. ADM-2026-04" value="<?php echo htmlspecialchars($adminId); ?>">
                <span class="field-error" id="adminIdError"><?php echo htmlspecialchars($adminIdError); ?></span>
              </td>
            </tr>
            <tr>
              <td><label for="phone">Phone:</label></td>
              <td>
                <input type="tel" id="phone" name="phone" placeholder="017xxxxxxxx" value="<?php echo htmlspecialchars($phone); ?>">
                <span class="field-error" id="phoneError"><?php echo htmlspecialchars($phoneError); ?></span>
              </td>
            </tr>
            <tr>
              <td><label for="role">Admin Role:</label></td>
              <td>
                <select id="role" name="role">
                  <option value="">Select Administrative Role</option>
                  <?php foreach ($roles as $r): ?>
                    <option value="<?php echo $r; ?>" <?php echo ($role === $r) ? "selected" : ""; ?>><?php echo $r; ?></option>
                  <?php endforeach; ?>
                </select>
                <span class="field-error" id="roleError"><?php echo htmlspecialchars($roleError); ?></span>
              </td>
            </tr>
            <tr>
              <td><label for="password">Password:</label></td>
              <td>
                <input type="password" id="password" name="password" placeholder="Minimum 8 characters">
                <span class="field-error" id="passwordError"><?php echo htmlspecialchars($passwordError); ?></span>
              </td>
            </tr>
            <tr>
              <td><label for="confirm">Confirm Password:</label></td>
              <td>
                <input type="password" id="confirm" name="confirm" placeholder="Confirm password">
                <span class="field-error" id="confirmError"><?php echo htmlspecialchars($confirmError); ?></span>
              </td>
            </tr>
          </table>
        </fieldset>

        <div class="form-actions">
          <input type="submit" name="submit" value="Add Admin" class="btn-submit">
          <input type="reset" value="Clear" class="btn-reset">
        </div>
      </form>
    </div>
  </main>

  <script src="../js/admin_register.js"></script>
</body>
</html>

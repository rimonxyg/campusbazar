<?php include "../control/admin_account_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar — My Account</title>
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/forms.css">
  <link rel="stylesheet" href="../css/admin/admin.css">
  <link rel="stylesheet" href="../css/admin/dashboard.css">
</head>
<body>

<?php $activePage = "account"; include "admin_header.php"; ?>

  <main class="auth-page">
    <div class="form-container form-container-narrow">
      <div class="admin-header-banner">
        <span class="admin-badge"><?php echo htmlspecialchars($role); ?></span>
        <h2>My Account</h2>
        <p>View and update your administrator details.</p>
      </div>

      <?php if ($successMsg !== ""): ?>
        <div class="form-alert form-alert-success"><strong>✓ Success!</strong> <?php echo htmlspecialchars($successMsg); ?></div>
      <?php endif; ?>
      <?php if ($dbError !== ""): ?>
        <div class="form-alert form-alert-error"><strong>⚠ <?php echo htmlspecialchars($dbError); ?></strong></div>
      <?php endif; ?>

      <div class="account-photo">
        <?php if ($filename !== ""): ?>
          <img src="<?php echo htmlspecialchars($filename); ?>" alt="Profile photo">
        <?php else: ?>
          <div class="account-photo-empty"><?php echo htmlspecialchars(strtoupper(substr($name, 0, 1))); ?></div>
        <?php endif; ?>
      </div>

      <form action="" method="post" enctype="multipart/form-data" id="adminAccountForm" onsubmit="return myVal()" novalidate>
        <fieldset>
          <legend>Account Information</legend>
          <table class="form-table">
            <tr>
              <td><label>Admin ID:</label></td>
              <td><strong><?php echo htmlspecialchars($adminId); ?></strong></td>
            </tr>
            <tr>
              <td><label>Role:</label></td>
              <td><strong><?php echo htmlspecialchars($role); ?></strong></td>
            </tr>
            <tr>
              <td><label for="name">Full Name:</label></td>
              <td>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>">
                <span class="field-error" id="nameError"><?php echo htmlspecialchars($nameError); ?></span>
              </td>
            </tr>
            <tr>
              <td><label for="email">Email:</label></td>
              <td>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
                <span class="field-error" id="emailError"><?php echo htmlspecialchars($emailError); ?></span>
              </td>
            </tr>
            <tr>
              <td><label for="phone">Phone:</label></td>
              <td>
                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
                <span class="field-error" id="phoneError"><?php echo htmlspecialchars($phoneError); ?></span>
              </td>
            </tr>
            <tr>
              <td><label for="photo">Profile Photo:</label></td>
              <td>
                <input type="file" id="photo" name="myfile" accept=".jpg,.jpeg,.png,.gif,.webp">
                <span class="field-error" id="photoError"><?php echo htmlspecialchars($photoError); ?></span>
              </td>
            </tr>
          </table>
        </fieldset>

        <div class="form-actions">
          <input type="submit" name="update" value="Update" class="btn-submit">
          <a href="admin_dashboard.php" class="btn-reset">Back to Dashboard</a>
        </div>
      </form>
    </div>
  </main>

  <script src="../js/admin_account.js"></script>
</body>
</html>

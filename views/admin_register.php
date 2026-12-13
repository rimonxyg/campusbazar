<?php
include "../controllers/admin_register_controller.php";
$pageTitle = "Add Admin";
$activePage = "register";
include "admin_header.php";
?>
    <div class="form-container form-container-narrow">
      <div class="admin-header-banner">
        <span class="admin-badge">Super Admin only</span>
        <h2>Add New Admin</h2>
        <p>Create a login for another administrator.</p>
      </div>

      <?php if ($successMsg !== ""): ?>
        <div class="form-alert form-alert-success"><strong>✓ Success!</strong> <?php echo htmlspecialchars($successMsg); ?></div>
      <?php endif; ?>
      <?php if ($dbError !== ""): ?>
        <div class="form-alert form-alert-error"><strong>⚠ <?php echo htmlspecialchars($dbError); ?></strong></div>
      <?php endif; ?>

      <form action="" method="post" id="adminRegisterForm" onsubmit="return validateRegisterForm()" novalidate>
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

<?php include "admin_footer.php"; ?>

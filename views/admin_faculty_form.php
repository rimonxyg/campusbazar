<?php
include "../controllers/admin_faculty_controller.php";
$pageTitle = $isEdit ? "Edit Faculty" : "Add Faculty";
$activePage = "faculty";
include "admin_header.php";
?>
      <div class="form-container form-container-narrow">
        <div class="admin-header-banner">
          <span class="admin-badge">Faculty</span>
          <h2><?php echo $isEdit ? "Edit Faculty Member" : "Add Faculty Member"; ?></h2>
          <p><?php echo $isEdit ? "Change the details and press Update." : "Fill in the form to add a new faculty member."; ?></p>
        </div>

        <?php if ($successMsg !== ""): ?>
          <div class="form-alert form-alert-success"><strong>✓ Success!</strong> <?php echo htmlspecialchars($successMsg); ?> <a href="admin_faculty.php">Back to the list</a></div>
        <?php endif; ?>
        <?php if ($dbError !== ""): ?>
          <div class="form-alert form-alert-error"><strong>⚠ <?php echo htmlspecialchars($dbError); ?></strong></div>
        <?php endif; ?>

        <form action="" method="post" id="facultyForm" onsubmit="return validateFacultyForm()" novalidate>
          <fieldset>
            <legend>Faculty Information</legend>
            <table class="form-table">
              <tr>
                <td><label for="facultyId">Faculty ID:</label></td>
                <td>
                  <input type="text" id="facultyId" name="facultyId" placeholder="e.g. T-1042" value="<?php echo htmlspecialchars($facultyId); ?>">
                  <span class="field-error" id="facultyIdError"><?php echo htmlspecialchars($facultyIdError); ?></span>
                </td>
              </tr>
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
                  <input type="email" id="email" name="email" placeholder="name@aiub.edu" value="<?php echo htmlspecialchars($email); ?>">
                  <span class="field-error" id="emailError"><?php echo htmlspecialchars($emailError); ?></span>
                </td>
              </tr>
              <tr>
                <td><label for="phone">Phone:</label></td>
                <td>
                  <input type="tel" id="phone" name="phone" placeholder="018xxxxxxxx" value="<?php echo htmlspecialchars($phone); ?>">
                  <span class="field-error" id="phoneError"><?php echo htmlspecialchars($phoneError); ?></span>
                </td>
              </tr>
              <tr>
                <td><label for="department">Department:</label></td>
                <td>
                  <select id="department" name="department">
                    <option value="">Select Department</option>
                    <?php foreach ($DEPARTMENTS as $d): ?>
                      <option value="<?php echo $d; ?>" <?php echo ($department === $d) ? "selected" : ""; ?>><?php echo $d; ?></option>
                    <?php endforeach; ?>
                  </select>
                  <span class="field-error" id="departmentError"><?php echo htmlspecialchars($departmentError); ?></span>
                </td>
              </tr>
              <tr>
                <td><label for="designation">Designation:</label></td>
                <td>
                  <select id="designation" name="designation">
                    <option value="">Select Designation</option>
                    <?php foreach ($DESIGNATIONS as $d): ?>
                      <option value="<?php echo $d; ?>" <?php echo ($designation === $d) ? "selected" : ""; ?>><?php echo $d; ?></option>
                    <?php endforeach; ?>
                  </select>
                  <span class="field-error" id="designationError"><?php echo htmlspecialchars($designationError); ?></span>
                </td>
              </tr>
            </table>
          </fieldset>

          <div class="form-actions">
            <input type="submit" name="submit" value="<?php echo $isEdit ? "Update Faculty" : "Add Faculty"; ?>" class="btn-submit">
            <a href="admin_faculty.php" class="btn-reset">Cancel</a>
          </div>
        </form>
      </div>

<?php include "admin_footer.php"; ?>

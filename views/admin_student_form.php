<?php
include "../controllers/admin_student_controller.php";
$pageTitle = $isEdit ? "Edit Student" : "Add Student";
$activePage = "students";
include "admin_header.php";
?>
      <div class="form-container form-container-narrow">
        <div class="admin-header-banner">
          <span class="admin-badge">Students</span>
          <h2><?php echo $isEdit ? "Edit Student" : "Add Student"; ?></h2>
          <p><?php echo $isEdit ? "Change the student's details and press Update." : "Fill in the form to add a new student."; ?></p>
        </div>

        <?php if ($successMsg !== ""): ?>
          <div class="form-alert form-alert-success"><strong>✓ Success!</strong> <?php echo htmlspecialchars($successMsg); ?> <a href="admin_students.php">Back to the list</a></div>
        <?php endif; ?>
        <?php if ($dbError !== ""): ?>
          <div class="form-alert form-alert-error"><strong>⚠ <?php echo htmlspecialchars($dbError); ?></strong></div>
        <?php endif; ?>

        <form action="" method="post" id="studentForm" onsubmit="return validateStudentForm()" novalidate>
          <fieldset>
            <legend>Student Information</legend>
            <table class="form-table">
              <tr>
                <td><label for="studentId">Student ID:</label></td>
                <td>
                  <input type="text" id="studentId" name="studentId" placeholder="e.g. 22-47811-1" value="<?php echo htmlspecialchars($studentId); ?>">
                  <span class="field-error" id="studentIdError"><?php echo htmlspecialchars($studentIdError); ?></span>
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
                  <input type="email" id="email" name="email" placeholder="name@student.aiub.edu" value="<?php echo htmlspecialchars($email); ?>">
                  <span class="field-error" id="emailError"><?php echo htmlspecialchars($emailError); ?></span>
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
                <td><label>Gender:</label></td>
                <td>
                  <?php foreach ($GENDERS as $g): ?>
                    <label class="radio-inline"><input type="radio" name="gender" value="<?php echo $g; ?>" <?php echo ($gender === $g) ? "checked" : ""; ?>> <?php echo $g; ?></label>
                  <?php endforeach; ?>
                  <span class="field-error" id="genderError"><?php echo htmlspecialchars($genderError); ?></span>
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
                <td><label for="cgpa">CGPA:</label></td>
                <td>
                  <input type="text" id="cgpa" name="cgpa" placeholder="e.g. 3.50" value="<?php echo htmlspecialchars($cgpa); ?>">
                  <span class="field-error" id="cgpaError"><?php echo htmlspecialchars($cgpaError); ?></span>
                </td>
              </tr>
            </table>
          </fieldset>

          <div class="form-actions">
            <input type="submit" name="submit" value="<?php echo $isEdit ? "Update Student" : "Add Student"; ?>" class="btn-submit">
            <a href="admin_students.php" class="btn-reset">Cancel</a>
          </div>
        </form>
      </div>

<?php include "admin_footer.php"; ?>

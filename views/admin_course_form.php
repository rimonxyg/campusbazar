<?php
include "../controllers/admin_course_controller.php";
$pageTitle = $isEdit ? "Edit Course" : "Add Course";
$activePage = "courses";
include "admin_header.php";
?>
      <div class="form-container form-container-narrow">
        <div class="admin-header-banner">
          <span class="admin-badge">Courses</span>
          <h2><?php echo $isEdit ? "Edit Course" : "Add Course"; ?></h2>
          <p><?php echo $isEdit ? "Change the course details and press Update." : "Fill in the form to add a new course."; ?></p>
        </div>

        <?php if ($successMsg !== ""): ?>
          <div class="form-alert form-alert-success"><strong>✓ Success!</strong> <?php echo htmlspecialchars($successMsg); ?> <a href="admin_courses.php">Back to the list</a></div>
        <?php endif; ?>
        <?php if ($dbError !== ""): ?>
          <div class="form-alert form-alert-error"><strong>⚠ <?php echo htmlspecialchars($dbError); ?></strong></div>
        <?php endif; ?>

        <form action="" method="post" id="courseForm" onsubmit="return validateCourseForm()" novalidate>
          <fieldset>
            <legend>Course Information</legend>
            <table class="form-table">
              <tr>
                <td><label for="courseCode">Course Code:</label></td>
                <td>
                  <input type="text" id="courseCode" name="courseCode" placeholder="e.g. CSE 2103" value="<?php echo htmlspecialchars($courseCode); ?>">
                  <span class="field-error" id="courseCodeError"><?php echo htmlspecialchars($courseCodeError); ?></span>
                </td>
              </tr>
              <tr>
                <td><label for="title">Course Title:</label></td>
                <td>
                  <input type="text" id="title" name="title" placeholder="e.g. Data Structures" value="<?php echo htmlspecialchars($title); ?>">
                  <span class="field-error" id="titleError"><?php echo htmlspecialchars($titleError); ?></span>
                </td>
              </tr>
              <tr>
                <td><label for="credit">Credit:</label></td>
                <td>
                  <select id="credit" name="credit">
                    <option value="">Select Credit</option>
                    <?php foreach (["1", "2", "3", "4"] as $cr): ?>
                      <option value="<?php echo $cr; ?>" <?php echo ((string) $credit === $cr) ? "selected" : ""; ?>><?php echo $cr; ?></option>
                    <?php endforeach; ?>
                  </select>
                  <span class="field-error" id="creditError"><?php echo htmlspecialchars($creditError); ?></span>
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
                <td><label for="facultyId">Assigned Faculty:</label></td>
                <td>
                  <select id="facultyId" name="facultyId">
                    <option value="">Not assigned</option>
                    <?php foreach ($facultyOptions as $fid => $flabel): ?>
                      <option value="<?php echo $fid; ?>" <?php echo ($facultyId === (string) $fid) ? "selected" : ""; ?>><?php echo htmlspecialchars($flabel); ?></option>
                    <?php endforeach; ?>
                  </select>
                  <span class="field-error" id="facultyIdError"><?php echo htmlspecialchars($facultyIdError); ?></span>
                </td>
              </tr>
            </table>
          </fieldset>

          <div class="form-actions">
            <input type="submit" name="submit" value="<?php echo $isEdit ? "Update Course" : "Add Course"; ?>" class="btn-submit">
            <a href="admin_courses.php" class="btn-reset">Cancel</a>
          </div>
        </form>
      </div>

<?php include "admin_footer.php"; ?>

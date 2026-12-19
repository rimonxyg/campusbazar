<?php
// Initialize form field variables
$student_name = "";
$student_email = "";
$student_password = "";
$confirm_password = "";
$aiub_id = "";
$department = "";
$current_semester = "";
$phone = "";
$intent = "buyer";
$terms = false;

// Error messages and success message
$errors = [];
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Retrieve & sanitize inputs
    $student_name = isset($_POST["student_name"]) ? trim($_POST["student_name"]) : "";
    $student_email = isset($_POST["student_email"]) ? trim($_POST["student_email"]) : "";
    $student_password = isset($_POST["student_password"]) ? $_POST["student_password"] : "";
    $confirm_password = isset($_POST["confirm_password"]) ? $_POST["confirm_password"] : "";
    $aiub_id = isset($_POST["aiub_id"]) ? trim($_POST["aiub_id"]) : "";
    $department = isset($_POST["department"]) ? trim($_POST["department"]) : "";
    $current_semester = isset($_POST["current_semester"]) ? trim($_POST["current_semester"]) : "";
    $phone = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
    $intent = isset($_POST["intent"]) ? trim($_POST["intent"]) : "buyer";
    $terms = isset($_POST["terms"]);

    // 2. Validate Name (cannot be empty, minimum 3 letters)
    if (empty($student_name)) {
        $errors["student_name"] = "Please enter your full name.";
    } elseif (strlen($student_name) < 3) {
        $errors["student_name"] = "Full name must be at least 3 characters long.";
    }

    // 3. Validate Email
    if (empty($student_email)) {
        $errors["student_email"] = "Please enter your student email.";
    } elseif (strpos($student_email, "@") === false || strpos($student_email, ".") === false) {
        $errors["student_email"] = "Please enter a valid email address with '@' and '.'.";
    }

    // 4. Validate Student ID
    if (empty($aiub_id)) {
        $errors["aiub_id"] = "Please enter your AIUB Student ID.";
    }

    // 5. Validate Password (minimum 8 characters)
    if (strlen($student_password) < 8) {
        $errors["student_password"] = "Password must be at least 8 characters long!";
    }

    // 6. Validate Password Confirmation (must match)
    if ($student_password !== $confirm_password) {
        $errors["confirm_password"] = "Passwords do not match! Please check and re-enter.";
    }

    // 7. Validate Department
    if (empty($department)) {
        $errors["department"] = "Please select your academic Department.";
    }

    // 8. Validate Semester
    if (empty($current_semester)) {
        $errors["current_semester"] = "Please select your Current Semester.";
    }

    // 9. Validate Phone Number (must be numeric and at least 11 digits)
    if (empty($phone) || !is_numeric($phone) || strlen($phone) < 11) {
        $errors["phone"] = "Please enter a valid 11-digit phone number (e.g. 017xxxxxxxx).";
    }

    // 10. Validate Terms Checkbox
    if (!$terms) {
        $errors["terms"] = "You must agree to the Campus Code of Conduct.";
    }

    // If no errors, registration is successful
    if (empty($errors)) {
        $success_msg = "Registration Successful! Welcome to CampusBazar, " . htmlspecialchars($student_name) . "!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar — Student Registration</title>
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/forms.css">
  <link rel="stylesheet" href="../css/student/student.css">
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
          <li class="nav-item"><a href="student_registration.php" class="nav-link active">Student Portal</a></li>
          <li class="nav-item"><a href="alumni_registration.php" class="nav-link">Alumni Portal</a></li>
          <li class="nav-item"><a href="teacher.php" class="nav-link">Faculty Portal</a></li>
          <li class="nav-item"><a href="admin.php" class="nav-link">Admin Portal</a></li>
        </ul>
      </nav>

      <div class="nav-actions">
        <a href="../login.php" class="btn btn-outline">Already Registered? Login</a>
      </div>
    </div>
  </header>

  <main class="auth-page">
    <div class="form-container">
      <div class="student-header-banner">
        <span class="student-badge">Student Member Portal</span>
        <h2>Student Registration</h2>
        <p>Buy used textbooks by course code, order semester bundles, or sell your passed courses' gear.</p>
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

      <form action="" method="post" id="studentForm" novalidate>
        <!-- 1. Credentials -->
        <fieldset>
          <legend>1. Account Credentials</legend>
          <table class="form-table">
            <tr>
              <td><label for="student_name">Full Name:</label></td>
              <td>
                <input type="text" id="student_name" name="student_name" placeholder="Enter student name" value="<?php echo htmlspecialchars($student_name); ?>" required>
                <?php if (isset($errors["student_name"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["student_name"]); ?></span>
                <?php endif; ?>
              </td>
              <td><label for="student_email">Student Email:</label></td>
              <td>
                <input type="email" id="student_email" name="student_email" placeholder="e.g. 21-xxxxx-1@student.aiub.edu" value="<?php echo htmlspecialchars($student_email); ?>" required>
                <?php if (isset($errors["student_email"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["student_email"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>
            <tr>
              <td><label for="student_password">Password:</label></td>
              <td>
                <input type="password" id="student_password" name="student_password" placeholder="Minimum 8 characters" minlength="8" required>
                <?php if (isset($errors["student_password"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["student_password"]); ?></span>
                <?php endif; ?>
              </td>
              <td><label for="confirm_password">Confirm Password:</label></td>
              <td>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm password" minlength="8" required>
                <?php if (isset($errors["confirm_password"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["confirm_password"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>
          </table>
        </fieldset>

        <!-- 2. Academic Info -->
        <fieldset>
          <legend>2. Academic Enrollment</legend>
          <table class="form-table">
            <tr>
              <td><label for="aiub_id">AIUB Student ID:</label></td>
              <td>
                <input type="text" id="aiub_id" name="aiub_id" placeholder="XX-XXXXX-X" value="<?php echo htmlspecialchars($aiub_id); ?>" required>
                <?php if (isset($errors["aiub_id"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["aiub_id"]); ?></span>
                <?php endif; ?>
              </td>
              <td><label for="department">Department / Faculty:</label></td>
              <td>
                <select id="department" name="department" required>
                  <option value="">Select Department</option>
                  <option value="CSE" <?php echo ($department === "CSE") ? "selected" : ""; ?>>Computer Science &amp; Engineering (CSE)</option>
                  <option value="EEE" <?php echo ($department === "EEE") ? "selected" : ""; ?>>Electrical &amp; Electronic Engineering (EEE)</option>
                  <option value="BBA" <?php echo ($department === "BBA") ? "selected" : ""; ?>>Bachelor of Business Admin (BBA)</option>
                  <option value="IPE" <?php echo ($department === "IPE") ? "selected" : ""; ?>>Industrial &amp; Production Eng (IPE)</option>
                  <option value="English" <?php echo ($department === "English") ? "selected" : ""; ?>>English</option>
                  <option value="Law" <?php echo ($department === "Law") ? "selected" : ""; ?>>Law</option>
                </select>
                <?php if (isset($errors["department"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["department"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>
            <tr>
              <td><label for="current_semester">Current Semester:</label></td>
              <td>
                <select id="current_semester" name="current_semester" required>
                  <option value="">Select Semester</option>
                  <option value="1" <?php echo ($current_semester === "1") ? "selected" : ""; ?>>1st Semester (Freshman)</option>
                  <option value="2" <?php echo ($current_semester === "2") ? "selected" : ""; ?>>2nd Semester</option>
                  <option value="3" <?php echo ($current_semester === "3") ? "selected" : ""; ?>>3rd Semester</option>
                  <option value="4" <?php echo ($current_semester === "4") ? "selected" : ""; ?>>4th Semester</option>
                  <option value="5" <?php echo ($current_semester === "5") ? "selected" : ""; ?>>5th Semester</option>
                  <option value="6" <?php echo ($current_semester === "6") ? "selected" : ""; ?>>6th Semester</option>
                  <option value="7" <?php echo ($current_semester === "7") ? "selected" : ""; ?>>7th Semester</option>
                  <option value="8" <?php echo ($current_semester === "8") ? "selected" : ""; ?>>8th Semester</option>
                  <option value="9" <?php echo ($current_semester === "9") ? "selected" : ""; ?>>9th+ Semester (Senior)</option>
                </select>
                <?php if (isset($errors["current_semester"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["current_semester"]); ?></span>
                <?php endif; ?>
              </td>
              <td><label for="phone">Phone Number:</label></td>
              <td>
                <input type="tel" id="phone" name="phone" placeholder="017xxxxxxxx" value="<?php echo htmlspecialchars($phone); ?>" required>
                <?php if (isset($errors["phone"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["phone"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>
          </table>
        </fieldset>

        <!-- 3. Primary Intent -->
        <fieldset>
          <legend>3. Marketplace Role</legend>
          <div class="radio-group">
            <div class="radio-item">
              <input type="radio" id="intent_buyer" name="intent" value="buyer" <?php echo ($intent === "buyer") ? "checked" : ""; ?>>
              <label for="intent_buyer">Buyer (Looking for textbooks, notes, calculator &amp; bundles)</label>
            </div>
            <div class="radio-item">
              <input type="radio" id="intent_seller" name="intent" value="seller" <?php echo ($intent === "seller") ? "checked" : ""; ?>>
              <label for="intent_seller">Seller (Graduating senior or student selling course items)</label>
            </div>
            <div class="radio-item">
              <input type="radio" id="intent_both" name="intent" value="both" <?php echo ($intent === "both") ? "checked" : ""; ?>>
              <label for="intent_both">Both (Buy &amp; Sell)</label>
            </div>
          </div>
        </fieldset>

        <!-- 4. Agreement -->
        <fieldset>
          <legend>4. Campus Code of Conduct</legend>
          <div class="checkbox-item">
            <input type="checkbox" id="terms" name="terms" <?php echo $terms ? "checked" : ""; ?> required>
            <label for="terms">I agree to conduct all product exchanges safely at designated AIUB campus meetup spots (Cafeteria, Building D, Main Gate).</label>
          </div>
          <?php if (isset($errors["terms"])): ?>
            <span class="field-error"><?php echo htmlspecialchars($errors["terms"]); ?></span>
          <?php endif; ?>
        </fieldset>

        <div class="form-actions">
          <input type="submit" value="Complete Registration" class="btn-submit">
          <input type="reset" value="Clear" class="btn-reset">
        </div>

        <div class="form-footer-nav">
          <p>Already have an account? <a href="login.php">Sign in here</a></p>
        </div>
      </form>
    </div>
  </main>

  <!-- Client-side JavaScript turned off for PHP server-side validation testing -->
  <!-- <script src="js/student.js"></script> -->
</body>
</html>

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
          <li class="nav-item"><a href="../controler/student_control.php" class="nav-link active">Student Portal</a></li>
          <li class="nav-item"><a href="../controler/alumni_control.php" class="nav-link">Alumni Portal</a></li>
          <li class="nav-item"><a href="../view/teacher.php" class="nav-link">Faculty Portal</a></li>
          <li class="nav-item"><a href="../view/admin.php" class="nav-link">Admin Portal</a></li>
        </ul>
      </nav>

      <div class="nav-actions">
        <a href="../view/login.php" class="btn btn-outline">Already Registered? Login</a>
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

      <form action="../controler/student_control.php" method="post" id="studentForm" novalidate>
        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION["student_csrf_token"]); ?>">

        <!-- 1. Credentials -->
        <fieldset>
          <legend>1. Account Credentials</legend>
          <table class="form-table">
            <tr>
              <td><label for="student_name">Full Name:</label></td>
              <td>
                <input type="text" id="student_name" name="student_name"
                       placeholder="Enter student name"
                       value="<?php echo htmlspecialchars($student_name); ?>" required>
                <?php if (isset($errors["student_name"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["student_name"]); ?></span>
                <?php endif; ?>
              </td>
              <td><label for="student_email">Student Email:</label></td>
              <td>
                <input type="email" id="student_email" name="student_email"
                       placeholder="e.g. 21-xxxxx-1@student.aiub.edu"
                       value="<?php echo htmlspecialchars($student_email); ?>" required>
                <?php if (isset($errors["student_email"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["student_email"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>
            <tr>
              <td><label for="student_password">Password:</label></td>
              <td>
                <input type="password" id="student_password" name="student_password"
                       placeholder="Minimum 8 characters" minlength="8" required>
                <?php if (isset($errors["student_password"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["student_password"]); ?></span>
                <?php endif; ?>
              </td>
              <td><label for="confirm_password">Confirm Password:</label></td>
              <td>
                <input type="password" id="confirm_password" name="confirm_password"
                       placeholder="Confirm password" minlength="8" required>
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
                <input type="text" id="aiub_id" name="aiub_id"
                       placeholder="XX-XXXXX-X"
                       value="<?php echo htmlspecialchars($aiub_id); ?>" required>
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
                <input type="tel" id="phone" name="phone" placeholder="017xxxxxxxx"
                       value="<?php echo htmlspecialchars($phone); ?>" required>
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
              <input type="radio" id="intent_buyer" name="intent" value="buyer"
                     <?php echo ($intent === "buyer") ? "checked" : ""; ?>>
              <label for="intent_buyer">Buyer (Looking for textbooks, notes, calculator &amp; bundles)</label>
            </div>
            <div class="radio-item">
              <input type="radio" id="intent_seller" name="intent" value="seller"
                     <?php echo ($intent === "seller") ? "checked" : ""; ?>>
              <label for="intent_seller">Seller (Graduating senior or student selling course items)</label>
            </div>
            <div class="radio-item">
              <input type="radio" id="intent_both" name="intent" value="both"
                     <?php echo ($intent === "both") ? "checked" : ""; ?>>
              <label for="intent_both">Both (Buy &amp; Sell)</label>
            </div>
          </div>
          <?php if (isset($errors["intent"])): ?>
            <span class="field-error"><?php echo htmlspecialchars($errors["intent"]); ?></span>
          <?php endif; ?>
        </fieldset>

        <!-- 4. Agreement -->
        <fieldset>
          <legend>4. Campus Code of Conduct</legend>
          <div class="checkbox-item">
            <input type="checkbox" id="terms" name="terms"
                   <?php echo $terms ? "checked" : ""; ?> required>
            <label for="terms">I agree to conduct all product exchanges safely at designated AIUB campus meetup spots (Cafeteria, Building D, Main Gate).</label>
          </div>
          <?php if (isset($errors["terms"])): ?>
            <span class="field-error"><?php echo htmlspecialchars($errors["terms"]); ?></span>
          <?php endif; ?>
        </fieldset>

        <div class="form-actions">
          <button type="submit" name="submit" class="btn-submit">Complete Registration</button>
          <button type="reset" class="btn-reset">Clear</button>
        </div>

        <div class="form-footer-nav">
          <p>Already have an account? <a href="../view/login.php">Sign in here</a></p>
        </div>
      </form>
    </div>
  </main>

</body>
</html>

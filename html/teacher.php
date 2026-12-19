<?php
// Initialize form variables
$fname = "";
$lname = "";
$gender = "male";
$dob = "";
$email = "";
$phone = "";
$dept = "";
$experience = "";
$password = "";
$confirm = "";
$agree = false;

// Errors and success message
$errors = [];
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Retrieve & sanitize inputs
    $fname = isset($_POST["fname"]) ? trim($_POST["fname"]) : "";
    $lname = isset($_POST["lname"]) ? trim($_POST["lname"]) : "";
    $gender = isset($_POST["gender"]) ? trim($_POST["gender"]) : "male";
    $dob = isset($_POST["dob"]) ? trim($_POST["dob"]) : "";
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $phone = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
    $dept = isset($_POST["dept"]) ? trim($_POST["dept"]) : "";
    $experience = isset($_POST["experience"]) ? trim($_POST["experience"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";
    $confirm = isset($_POST["confirm"]) ? $_POST["confirm"] : "";
    $agree = isset($_POST["agree"]);

    // 2. Validate First and Last Name
    if (empty($fname) || empty($lname)) {
        $errors["name"] = "Please enter both First Name and Last Name.";
    }

    // 3. Validate Email
    if (empty($email)) {
        $errors["email"] = "Please enter an institutional email address.";
    } elseif (strpos($email, "@") === false || strpos($email, ".") === false) {
        $errors["email"] = "Please enter a valid institutional email address.";
    }

    // 4. Validate Department
    if (empty($dept)) {
        $errors["dept"] = "Please select your Department.";
    }

    // 5. Validate Experience (number >= 0)
    if ($experience === "" || !is_numeric($experience) || (float)$experience < 0) {
        $errors["experience"] = "Please enter a valid number of years for experience.";
    }

    // 6. Validate Password (min 8 characters)
    if (strlen($password) < 8) {
        $errors["password"] = "Password must be at least 8 characters long!";
    }

    // 7. Validate Confirm Password
    if ($password !== $confirm) {
        $errors["confirm"] = "Passwords do not match!";
    }

    // 8. Validate Agreement Checkbox
    if (!$agree) {
        $errors["agree"] = "You must agree to the faculty terms and privacy policy.";
    }

    // If no errors, success
    if (empty($errors)) {
        $success_msg = "Faculty Account Created Successfully! Welcome, Professor " . htmlspecialchars($lname) . "!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar — Faculty Registration</title>
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/forms.css">
  <link rel="stylesheet" href="../css/teacher/teacher.css">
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
          <li class="nav-item"><a href="teacher.php" class="nav-link active">Faculty Portal</a></li>
          <li class="nav-item"><a href="admin.php" class="nav-link">Admin Portal</a></li>
        </ul>
      </nav>

      <div class="nav-actions">
        <a href="login.php" class="btn btn-outline">Sign In</a>
      </div>
    </div>
  </header>

  <main class="auth-page">
    <div class="form-container">
      <div class="teacher-header-banner">
        <span class="faculty-badge">Academic Faculty Portal</span>
        <h2>Faculty Member Registration</h2>
        <p>Recommend course textbooks, share lecture materials, and support student exchanges.</p>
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

      <form action="" method="post" id="teacherForm" novalidate>
        <!-- Personal & Identity Information -->
        <fieldset>
          <legend>1. Faculty Information</legend>
          <table class="form-table">
            <tr>
              <td><label for="fname">First Name:</label></td>
              <td>
                <input type="text" id="fname" name="fname" placeholder="First Name" value="<?php echo htmlspecialchars($fname); ?>" required>
                <?php if (isset($errors["name"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["name"]); ?></span>
                <?php endif; ?>
              </td>
              <td><label for="lname">Last Name:</label></td>
              <td>
                <input type="text" id="lname" name="lname" placeholder="Last Name" value="<?php echo htmlspecialchars($lname); ?>" required>
              </td>
            </tr>
            <tr>
              <td><label>Gender:</label></td>
              <td>
                <div class="radio-group">
                  <div class="radio-item">
                    <input type="radio" id="male" name="gender" value="male" <?php echo ($gender === "male") ? "checked" : ""; ?> required>
                    <label for="male">Male</label>
                  </div>
                  <div class="radio-item">
                    <input type="radio" id="female" name="gender" value="female" <?php echo ($gender === "female") ? "checked" : ""; ?>>
                    <label for="female">Female</label>
                  </div>
                </div>
              </td>
              <td><label for="dob">Date of Birth:</label></td>
              <td><input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($dob); ?>" required></td>
            </tr>
            <tr>
              <td><label for="email">Institutional Email:</label></td>
              <td>
                <input type="email" id="email" name="email" placeholder="faculty@aiub.edu" value="<?php echo htmlspecialchars($email); ?>" required>
                <?php if (isset($errors["email"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["email"]); ?></span>
                <?php endif; ?>
              </td>
              <td><label for="phone">Phone Number:</label></td>
              <td><input type="tel" id="phone" name="phone" placeholder="017xxxxxxxx" value="<?php echo htmlspecialchars($phone); ?>" required></td>
            </tr>
          </table>
        </fieldset>

        <!-- Academic Department -->
        <fieldset>
          <legend>2. Academic Department &amp; Experience</legend>
          <table class="form-table">
            <tr>
              <td><label for="dept">Faculty / Department:</label></td>
              <td>
                <select id="dept" name="dept" required>
                  <option value="">Select Department</option>
                  <option value="FST" <?php echo ($dept === "FST") ? "selected" : ""; ?>>Faculty of Science &amp; Technology (FST)</option>
                  <option value="FBA" <?php echo ($dept === "FBA") ? "selected" : ""; ?>>Faculty of Business Administration (FBA)</option>
                  <option value="FE" <?php echo ($dept === "FE") ? "selected" : ""; ?>>Faculty of Engineering (FE)</option>
                  <option value="FASS" <?php echo ($dept === "FASS") ? "selected" : ""; ?>>Faculty of Arts &amp; Social Sciences (FASS)</option>
                </select>
                <?php if (isset($errors["dept"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["dept"]); ?></span>
                <?php endif; ?>
              </td>
              <td><label for="experience">Experience (Years):</label></td>
              <td>
                <input type="number" id="experience" name="experience" min="0" placeholder="e.g. 5" value="<?php echo htmlspecialchars($experience); ?>" required>
                <?php if (isset($errors["experience"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["experience"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>
          </table>
        </fieldset>

        <!-- Security Credentials -->
        <fieldset>
          <legend>3. Account Password</legend>
          <table class="form-table">
            <tr>
              <td><label for="password">Password:</label></td>
              <td>
                <input type="password" id="password" name="password" minlength="8" placeholder="Minimum 8 characters" required>
                <?php if (isset($errors["password"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["password"]); ?></span>
                <?php endif; ?>
              </td>
              <td><label for="confirm">Confirm Password:</label></td>
              <td>
                <input type="password" id="confirm" name="confirm" minlength="8" placeholder="Re-enter password" required>
                <?php if (isset($errors["confirm"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["confirm"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>
          </table>
        </fieldset>

        <!-- Terms Agreement -->
        <fieldset>
          <legend>4. Verification Agreement</legend>
          <div class="checkbox-item">
            <input type="checkbox" id="agree" name="agree" <?php echo $agree ? "checked" : ""; ?> required>
            <label for="agree">I agree to the university marketplace terms, faculty guidelines, and privacy policy.</label>
          </div>
          <?php if (isset($errors["agree"])): ?>
            <span class="field-error"><?php echo htmlspecialchars($errors["agree"]); ?></span>
          <?php endif; ?>
        </fieldset>

        <!-- Buttons -->
        <div class="form-actions">
          <button type="submit" class="btn-submit">Create Faculty Account</button>
          <button type="reset" class="btn-reset">Clear Form</button>
        </div>

        <div class="form-footer-nav">
          <p>Already registered as faculty? <a href="login.php">Log in here</a></p>
        </div>
      </form>
    </div>
  </main>

  <!-- Client-side JavaScript turned off for PHP server-side validation testing -->
  <!-- <script src="js/teacher.js"></script> -->
</body>
</html>

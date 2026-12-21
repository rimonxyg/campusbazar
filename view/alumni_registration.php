<?php
// Initialize form variables
$fullname = "";
$email = "";
$password = "";
$confirm_password = "";
$gender = "";
$phone = "";
$dob = "";
$blood_group = "";
$student_id = "";
$department = "";
$degree = "";
$passing_year = "";
$current_status = "Employed";
$organization = "";
$designation = "";
$linkedin = "";
$interests = [];
$pickup_campus = "Main Campus";
$bio = "";
$confirm = false;

// Errors and success message
$errors = [];
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Retrieve & sanitize inputs
    $fullname = isset($_POST["fullname"]) ? trim($_POST["fullname"]) : "";
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";
    $confirm_password = isset($_POST["confirm_password"]) ? $_POST["confirm_password"] : "";
    $gender = isset($_POST["gender"]) ? trim($_POST["gender"]) : "";
    $phone = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
    $dob = isset($_POST["dob"]) ? trim($_POST["dob"]) : "";
    $blood_group = isset($_POST["blood_group"]) ? trim($_POST["blood_group"]) : "";
    $student_id = isset($_POST["student_id"]) ? trim($_POST["student_id"]) : "";
    $department = isset($_POST["department"]) ? trim($_POST["department"]) : "";
    $degree = isset($_POST["degree"]) ? trim($_POST["degree"]) : "";
    $passing_year = isset($_POST["passing_year"]) ? trim($_POST["passing_year"]) : "";
    $current_status = isset($_POST["current_status"]) ? trim($_POST["current_status"]) : "Employed";
    $organization = isset($_POST["organization"]) ? trim($_POST["organization"]) : "";
    $designation = isset($_POST["designation"]) ? trim($_POST["designation"]) : "";
    $linkedin = isset($_POST["linkedin"]) ? trim($_POST["linkedin"]) : "";
    $interests = isset($_POST["interest"]) ? (is_array($_POST["interest"]) ? $_POST["interest"] : [$_POST["interest"]]) : [];
    $pickup_campus = isset($_POST["pickup_campus"]) ? trim($_POST["pickup_campus"]) : "Main Campus";
    $bio = isset($_POST["bio"]) ? trim($_POST["bio"]) : "";
    $confirm = isset($_POST["confirm"]);

    // 2. Validate Name
    if (empty($fullname)) {
        $errors["fullname"] = "Please enter your full name (minimum 3 characters).";
    } elseif (strlen($fullname) < 3) {
        $errors["fullname"] = "Full name must be at least 3 characters long.";
    }

    // 3. Validate Email
    if (empty($email)) {
        $errors["email"] = "Please enter a valid email address.";
    } elseif (strpos($email, "@") === false || strpos($email, ".") === false) {
        $errors["email"] = "Please enter a valid email address with '@' and '.'.";
    }

    // 4. Validate Password
    if (strlen($password) < 8) {
        $errors["password"] = "Password must be at least 8 characters long!";
    }

    // 5. Validate Confirm Password
    if ($password !== $confirm_password) {
        $errors["confirm_password"] = "Passwords do not match!";
    }

    // 6. Validate Phone Number
    if (empty($phone) || !is_numeric($phone) || strlen($phone) < 11) {
        $errors["phone"] = "Please enter a valid 11-digit mobile number.";
    }

    // 7. Validate Former Student ID
    if (empty($student_id)) {
        $errors["student_id"] = "Please enter your former AIUB student ID.";
    }

    // 8. Validate Department, Degree & Passing Year
    if (empty($department) || empty($degree) || empty($passing_year)) {
        $errors["academic"] = "Please complete your academic details (Department, Degree, Graduation Year).";
    }

    // 9. Validate Confirmation Checkbox
    if (!$confirm) {
        $errors["confirm"] = "Please confirm that your information is accurate.";
    }

    // If no errors, success
    if (empty($errors)) {
        $success_msg = "Alumni Registration Successful! Thank you for joining CampusBazar, " . htmlspecialchars($fullname) . "!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar — Alumni Registration</title>
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/forms.css">
  <link rel="stylesheet" href="../css/alumni/alumni.css">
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
          <li class="nav-item"><a href="../controler/student_control.php" class="nav-link">Student Portal</a></li>
          <li class="nav-item"><a href="../controler/alumni_control.php" class="nav-link active">Alumni Portal</a></li>
          <li class="nav-item"><a href="../view/teacher.php" class="nav-link">Faculty Portal</a></li>
          <li class="nav-item"><a href="../view/admin.php" class="nav-link">Admin Portal</a></li>
        </ul>
      </nav>

      <div class="nav-actions">
        <a href="../view/login.php" class="btn btn-outline">Already a Member? Login</a>
      </div>
    </div>
  </header>

  <main class="auth-page">
    <div class="form-container">
      <div class="alumni-header-banner">
        <h2>CampusBazar — Alumni Registration</h2>
        <p>Join the AIUB alumni network to sell semester bundles, donate textbooks, and mentor current juniors.</p>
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

      <form action="" method="post" enctype="multipart/form-data" id="alumniForm" novalidate>
        <!-- 1. Account Credentials -->
        <fieldset>
          <legend>1. Account Credentials</legend>
          <table class="form-table">
            <tr>
              <td><label for="fullname">Full Name:</label></td>
              <td>
                <input type="text" name="fullname" id="fullname" placeholder="Enter full name" value="<?php echo htmlspecialchars($fullname); ?>" required>
                <?php if (isset($errors["fullname"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["fullname"]); ?></span>
                <?php endif; ?>
              </td>
              <td><label for="email">Email Address:</label></td>
              <td>
                <input type="email" name="email" id="email" placeholder="e.g. name@domain.com" value="<?php echo htmlspecialchars($email); ?>" required>
                <?php if (isset($errors["email"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["email"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>
            <tr>
              <td><label for="password">Password:</label></td>
              <td>
                <input type="password" name="password" id="password" placeholder="Minimum 8 characters" minlength="8" required>
                <?php if (isset($errors["password"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["password"]); ?></span>
                <?php endif; ?>
              </td>
              <td><label for="confirm_password">Confirm Password:</label></td>
              <td>
                <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm password" minlength="8" required>
                <?php if (isset($errors["confirm_password"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["confirm_password"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>
          </table>
        </fieldset>

        <!-- 2. Personal Details -->
        <fieldset>
          <legend>2. Personal Details</legend>
          <table class="form-table">
            <tr>
              <td><label>Gender:</label></td>
              <td>
                <div class="radio-group">
                  <div class="radio-item">
                    <input type="radio" name="gender" id="male" value="Male" <?php echo ($gender === "Male") ? "checked" : ""; ?>>
                    <label for="male">Male</label>
                  </div>
                  <div class="radio-item">
                    <input type="radio" name="gender" id="female" value="Female" <?php echo ($gender === "Female") ? "checked" : ""; ?>>
                    <label for="female">Female</label>
                  </div>
                  <div class="radio-item">
                    <input type="radio" name="gender" id="other" value="Other" <?php echo ($gender === "Other") ? "checked" : ""; ?>>
                    <label for="other">Other</label>
                  </div>
                </div>
              </td>
              <td><label for="phone">Phone Number:</label></td>
              <td>
                <input type="tel" name="phone" id="phone" placeholder="e.g. 017xxxxxxxx" value="<?php echo htmlspecialchars($phone); ?>" required>
                <?php if (isset($errors["phone"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["phone"]); ?></span>
                <?php endif; ?>
              </td>
            </tr>
            <tr>
              <td><label for="dob">Date of Birth:</label></td>
              <td><input type="date" name="dob" id="dob" value="<?php echo htmlspecialchars($dob); ?>"></td>
              <td><label for="blood_group">Blood Group:</label></td>
              <td>
                <select name="blood_group" id="blood_group">
                  <option value="">Select Blood Group</option>
                  <option value="A+" <?php echo ($blood_group === "A+") ? "selected" : ""; ?>>A+</option>
                  <option value="A-" <?php echo ($blood_group === "A-") ? "selected" : ""; ?>>A-</option>
                  <option value="B+" <?php echo ($blood_group === "B+") ? "selected" : ""; ?>>B+</option>
                  <option value="B-" <?php echo ($blood_group === "B-") ? "selected" : ""; ?>>B-</option>
                  <option value="O+" <?php echo ($blood_group === "O+") ? "selected" : ""; ?>>O+</option>
                  <option value="O-" <?php echo ($blood_group === "O-") ? "selected" : ""; ?>>O-</option>
                  <option value="AB+" <?php echo ($blood_group === "AB+") ? "selected" : ""; ?>>AB+</option>
                  <option value="AB-" <?php echo ($blood_group === "AB-") ? "selected" : ""; ?>>AB-</option>
                </select>
              </td>
            </tr>
          </table>
        </fieldset>

        <!-- 3. Academic / Alumni Information -->
        <fieldset>
          <legend>3. Alumni Academic Background</legend>
          <?php if (isset($errors["academic"])): ?>
            <span class="field-error" style="margin-bottom: 10px;"><?php echo htmlspecialchars($errors["academic"]); ?></span>
          <?php endif; ?>
          <table class="form-table">
            <tr>
              <td><label for="student_id">Former Student ID:</label></td>
              <td>
                <input type="text" name="student_id" id="student_id" placeholder="e.g. 21-xxxxx-1" value="<?php echo htmlspecialchars($student_id); ?>" required>
                <?php if (isset($errors["student_id"])): ?>
                  <span class="field-error"><?php echo htmlspecialchars($errors["student_id"]); ?></span>
                <?php endif; ?>
              </td>
              <td><label for="department">Department / Faculty:</label></td>
              <td>
                <select name="department" id="department" required>
                  <option value="">Select Department</option>
                  <option value="CSE" <?php echo ($department === "CSE") ? "selected" : ""; ?>>Computer Science &amp; Engineering (CSE)</option>
                  <option value="EEE" <?php echo ($department === "EEE") ? "selected" : ""; ?>>Electrical &amp; Electronic Engineering (EEE)</option>
                  <option value="BBA" <?php echo ($department === "BBA") ? "selected" : ""; ?>>Business Administration (BBA)</option>
                  <option value="English" <?php echo ($department === "English") ? "selected" : ""; ?>>English</option>
                  <option value="Architecture" <?php echo ($department === "Architecture") ? "selected" : ""; ?>>Architecture</option>
                  <option value="Law" <?php echo ($department === "Law") ? "selected" : ""; ?>>Law</option>
                </select>
              </td>
            </tr>
            <tr>
              <td><label for="degree">Degree Completed:</label></td>
              <td>
                <select name="degree" id="degree" required>
                  <option value="">Select Degree</option>
                  <option value="B.Sc." <?php echo ($degree === "B.Sc.") ? "selected" : ""; ?>>Bachelor of Science (B.Sc.)</option>
                  <option value="BBA" <?php echo ($degree === "BBA") ? "selected" : ""; ?>>Bachelor of Business Admin (BBA)</option>
                  <option value="BA" <?php echo ($degree === "BA") ? "selected" : ""; ?>>Bachelor of Arts (BA)</option>
                  <option value="M.Sc." <?php echo ($degree === "M.Sc.") ? "selected" : ""; ?>>Master of Science (M.Sc.)</option>
                  <option value="MBA" <?php echo ($degree === "MBA") ? "selected" : ""; ?>>Master of Business Admin (MBA)</option>
                </select>
              </td>
              <td><label for="passing_year">Graduation Year:</label></td>
              <td>
                <select name="passing_year" id="passing_year" required>
                  <option value="">Select Year</option>
                  <option value="2026" <?php echo ($passing_year === "2026") ? "selected" : ""; ?>>2026</option>
                  <option value="2025" <?php echo ($passing_year === "2025") ? "selected" : ""; ?>>2025</option>
                  <option value="2024" <?php echo ($passing_year === "2024") ? "selected" : ""; ?>>2024</option>
                  <option value="2023" <?php echo ($passing_year === "2023") ? "selected" : ""; ?>>2023</option>
                  <option value="2022" <?php echo ($passing_year === "2022") ? "selected" : ""; ?>>2022</option>
                  <option value="2021" <?php echo ($passing_year === "2021") ? "selected" : ""; ?>>2021</option>
                  <option value="2020" <?php echo ($passing_year === "2020") ? "selected" : ""; ?>>2020</option>
                  <option value="Earlier" <?php echo ($passing_year === "Earlier") ? "selected" : ""; ?>>Earlier</option>
                </select>
              </td>
            </tr>
          </table>
        </fieldset>

        <!-- 4. Professional Information -->
        <fieldset>
          <legend>4. Professional Status</legend>
          <table class="form-table">
            <tr>
              <td><label for="current_status">Current Status:</label></td>
              <td>
                <select name="current_status" id="current_status">
                  <option value="Employed" <?php echo ($current_status === "Employed") ? "selected" : ""; ?>>Employed</option>
                  <option value="Higher Studies" <?php echo ($current_status === "Higher Studies") ? "selected" : ""; ?>>Pursuing Higher Studies</option>
                  <option value="Entrepreneur" <?php echo ($current_status === "Entrepreneur") ? "selected" : ""; ?>>Self-Employed / Entrepreneur</option>
                  <option value="Job Seeking" <?php echo ($current_status === "Job Seeking") ? "selected" : ""; ?>>Job Seeking</option>
                </select>
              </td>
              <td><label for="organization">Company / Org:</label></td>
              <td><input type="text" name="organization" id="organization" placeholder="e.g. Brain Station 23" value="<?php echo htmlspecialchars($organization); ?>"></td>
            </tr>
            <tr>
              <td><label for="designation">Designation / Role:</label></td>
              <td><input type="text" name="designation" id="designation" placeholder="e.g. Software Engineer" value="<?php echo htmlspecialchars($designation); ?>"></td>
              <td><label for="linkedin">LinkedIn Profile:</label></td>
              <td><input type="text" name="linkedin" id="linkedin" placeholder="https://linkedin.com/in/..." value="<?php echo htmlspecialchars($linkedin); ?>"></td>
            </tr>
          </table>
        </fieldset>

        <!-- 5. Marketplace Interests & Community -->
        <fieldset>
          <legend>5. CampusBazar Involvement</legend>
          <table class="form-table">
            <tr>
              <td><label>Areas of Interest:</label></td>
              <td colspan="3">
                <div class="checkbox-group">
                  <div class="checkbox-item">
                    <input type="checkbox" name="interest[]" id="sell_books" value="Selling Books" <?php echo in_array("Selling Books", $interests) ? "checked" : ""; ?>>
                    <label for="sell_books">Selling Books &amp; Notes</label>
                  </div>
                  <div class="checkbox-item">
                    <input type="checkbox" name="interest[]" id="donate_bundles" value="Semester Bundles" <?php echo in_array("Semester Bundles", $interests) ? "checked" : ""; ?>>
                    <label for="donate_bundles">Semester Bundles</label>
                  </div>
                  <div class="checkbox-item">
                    <input type="checkbox" name="interest[]" id="mentorship" value="Mentorship" <?php echo in_array("Mentorship", $interests) ? "checked" : ""; ?>>
                    <label for="mentorship">Mentoring Juniors</label>
                  </div>
                  <div class="checkbox-item">
                    <input type="checkbox" name="interest[]" id="gadgets" value="Gadgets / Lab Gear" <?php echo in_array("Gadgets / Lab Gear", $interests) ? "checked" : ""; ?>>
                    <label for="gadgets">Selling Gadgets / Lab Gear</label>
                  </div>
                </div>
              </td>
            </tr>
            <tr>
              <td><label for="pickup_campus">Campus Location:</label></td>
              <td colspan="3">
                <select name="pickup_campus" id="pickup_campus">
                  <option value="Main Campus" <?php echo ($pickup_campus === "Main Campus") ? "selected" : ""; ?>>Main Campus / Kuril</option>
                  <option value="Permanent Campus" <?php echo ($pickup_campus === "Permanent Campus") ? "selected" : ""; ?>>Permanent Campus</option>
                  <option value="Off-Campus Meetup" <?php echo ($pickup_campus === "Off-Campus Meetup") ? "selected" : ""; ?>>Off-Campus Meetup</option>
                </select>
              </td>
            </tr>
            <tr>
              <td style="vertical-align: top;"><label for="bio">Bio / Note to Juniors:</label></td>
              <td colspan="3">
                <textarea name="bio" id="bio" rows="3" placeholder="Share a few words about what you want to offer or pass down to juniors..."><?php echo htmlspecialchars($bio); ?></textarea>
              </td>
            </tr>
          </table>
        </fieldset>

        <!-- 6. Documents & Verification -->
        <fieldset>
          <legend>6. Verification Documents</legend>
          <table class="form-table">
            <tr>
              <td><label for="alumni_card">Alumni / Student ID Card:</label></td>
              <td>
                <div class="file-upload-wrapper">
                  <input type="file" name="alumni_card" id="alumni_card">
                  <span class="file-hint">JPG, PNG or PDF (Max 2MB)</span>
                </div>
              </td>
            </tr>
            <tr>
              <td><label for="photo">Recent Profile Photo:</label></td>
              <td>
                <div class="file-upload-wrapper">
                  <input type="file" name="photo" id="photo">
                  <span class="file-hint">Clear headshot photo</span>
                </div>
              </td>
            </tr>
          </table>
        </fieldset>

        <!-- 7. Confirmation -->
        <fieldset>
          <legend>7. Declaration</legend>
          <div class="checkbox-item">
            <input type="checkbox" name="confirm" id="confirm" <?php echo $confirm ? "checked" : ""; ?> required>
            <label for="confirm"> I confirm that all information provided is accurate and I agree to the CampusBazar university marketplace code of conduct.</label>
          </div>
          <?php if (isset($errors["confirm"])): ?>
            <span class="field-error"><?php echo htmlspecialchars($errors["confirm"]); ?></span>
          <?php endif; ?>
        </fieldset>

        <div class="form-actions">
          <input type="submit" value="Register as Alumni" class="btn-submit">
          <input type="reset" value="Clear Form" class="btn-reset">
        </div>

        <div class="form-footer-nav">
          <p>Already have an alumni account? <a href="login.php">Login to CampusBazar</a></p>
        </div>
      </form>
    </div>
  </main>

  <!-- Client-side JavaScript turned off for PHP server-side validation testing -->
  <!-- <script src="js/alumni.js"></script> -->
</body>
</html>

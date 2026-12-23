<?php
include "../control/registration_control.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar - Student Registration</title>
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/forms.css">
  <link rel="stylesheet" href="../css/student/student.css">
</head>
<body>

  <header class="main-header">
    <div class="navbar-container">
      <a href="home.php" class="brand-logo">
        <div class="brand-icon">CB</div>
        <div class="brand-text">
          <div class="brand-title">Campus<span>Bazar</span></div>
          <div class="brand-subtitle">AIUB Student Exchange</div>
        </div>
      </a>
      <nav>
        <ul class="nav-menu">
          <li class="nav-item"><a href="home.php" class="nav-link">Home</a></li>
          <li class="nav-item"><a href="registration.php" class="nav-link active">Student Portal</a></li>
        </ul>
      </nav>
      <div class="nav-actions">
        <a href="login.php" class="btn btn-outline">Already Registered? Login</a>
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

      <?php if (!empty($fileError) || !empty($nameError) || !empty($emailError)
              || !empty($passwordError) || !empty($confirmError) || !empty($aiubError)
              || !empty($deptError) || !empty($semError) || !empty($phoneError)
              || !empty($intentError) || !empty($termsError)): ?>
        <div class="form-alert form-alert-error">
          <strong>Please fix the following errors:</strong>
          <ul>
            <?php foreach (["nameError","emailError","passwordError","confirmError",
                            "aiubError","deptError","semError","phoneError",
                            "intentError","termsError","fileError"] as $v): ?>
              <?php if (!empty($$v)): ?><li><?php echo htmlspecialchars($$v); ?></li><?php endif; ?>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form action="" method="post" enctype="multipart/form-data" id="studentForm">
        <fieldset>
          <legend>1. Account Credentials</legend>
          <table class="form-table">
            <tr>
              <td><label for="student_name">Full Name:</label></td>
              <td>
                <input type="text" id="student_name" name="student_name"
                       placeholder="Enter student name"
                       value="<?php echo htmlspecialchars($name); ?>" required>
                <?php if (!empty($nameError)): ?><span class="field-error"><?php echo $nameError; ?></span><?php endif; ?>
              </td>
              <td><label for="student_email">Student Email:</label></td>
              <td>
                <input type="email" id="student_email" name="student_email"
                       placeholder="e.g. 21-xxxxx-1@student.aiub.edu"
                       value="<?php echo htmlspecialchars($email); ?>" required>
                <?php if (!empty($emailError)): ?><span class="field-error"><?php echo $emailError; ?></span><?php endif; ?>
              </td>
            </tr>
            <tr>
              <td><label for="student_password">Password:</label></td>
              <td>
                <input type="password" id="student_password" name="student_password"
                       placeholder="Minimum 8 characters" minlength="8" required>
                <?php if (!empty($passwordError)): ?><span class="field-error"><?php echo $passwordError; ?></span><?php endif; ?>
              </td>
              <td><label for="confirm_password">Confirm Password:</label></td>
              <td>
                <input type="password" id="confirm_password" name="confirm_password"
                       placeholder="Confirm password" minlength="8" required>
                <?php if (!empty($confirmError)): ?><span class="field-error"><?php echo $confirmError; ?></span><?php endif; ?>
              </td>
            </tr>
          </table>
        </fieldset>

        <fieldset>
          <legend>2. Academic Enrollment</legend>
          <table class="form-table">
            <tr>
              <td><label for="aiub_id">AIUB Student ID:</label></td>
              <td>
                <input type="text" id="aiub_id" name="aiub_id" placeholder="XX-XXXXX-X"
                       value="<?php echo htmlspecialchars($aiub_id); ?>" required>
                <?php if (!empty($aiubError)): ?><span class="field-error"><?php echo $aiubError; ?></span><?php endif; ?>
              </td>
              <td><label for="department">Department:</label></td>
              <td>
                <select id="department" name="department" required>
                  <option value="">Select Department</option>
                  <?php foreach (["CSE","EEE","BBA","IPE","English","Law"] as $d): ?>
                    <option value="<?php echo $d; ?>" <?php echo ($department === $d) ? "selected" : ""; ?>><?php echo $d; ?></option>
                  <?php endforeach; ?>
                </select>
                <?php if (!empty($deptError)): ?><span class="field-error"><?php echo $deptError; ?></span><?php endif; ?>
              </td>
            </tr>
            <tr>
              <td><label for="current_semester">Current Semester:</label></td>
              <td>
                <select id="current_semester" name="current_semester" required>
                  <option value="">Select Semester</option>
                  <?php for ($i = 1; $i <= 9; $i++): ?>
                    <option value="<?php echo $i; ?>" <?php echo ($semester == $i) ? "selected" : ""; ?>><?php echo $i; ?></option>
                  <?php endfor; ?>
                </select>
                <?php if (!empty($semError)): ?><span class="field-error"><?php echo $semError; ?></span><?php endif; ?>
              </td>
              <td><label for="phone">Phone Number:</label></td>
              <td>
                <input type="tel" id="phone" name="phone" placeholder="017xxxxxxxx"
                       value="<?php echo htmlspecialchars($phone); ?>" required>
                <?php if (!empty($phoneError)): ?><span class="field-error"><?php echo $phoneError; ?></span><?php endif; ?>
              </td>
            </tr>
          </table>
        </fieldset>

        <fieldset>
          <legend>3. Marketplace Role</legend>
          <div class="radio-group">
            <div class="radio-item">
              <input type="radio" id="intent_buyer" name="intent" value="buyer"
                     <?php echo ($intent === "buyer") ? "checked" : ""; ?>>
              <label for="intent_buyer">Buyer</label>
            </div>
            <div class="radio-item">
              <input type="radio" id="intent_seller" name="intent" value="seller"
                     <?php echo ($intent === "seller") ? "checked" : ""; ?>>
              <label for="intent_seller">Seller</label>
            </div>
            <div class="radio-item">
              <input type="radio" id="intent_both" name="intent" value="both"
                     <?php echo ($intent === "both") ? "checked" : ""; ?>>
              <label for="intent_both">Both</label>
            </div>
          </div>
        </fieldset>

        <fieldset>
          <legend>4. Profile Photo</legend>
          <table class="form-table">
            <tr>
              <td><label for="myfile">Upload Photo:</label></td>
              <td>
                <input type="file" id="myfile" name="myfile" accept="image/*" required>
                <?php if (!empty($fileError)): ?><span class="field-error"><?php echo $fileError; ?></span><?php endif; ?>
              </td>
            </tr>
          </table>
        </fieldset>

        <fieldset>
          <legend>5. Campus Code of Conduct</legend>
          <div class="checkbox-item">
            <input type="checkbox" id="terms" name="terms" value="1"
                   <?php echo (isset($_POST["terms"])) ? "checked" : ""; ?> required>
            <label for="terms">I agree to conduct all product exchanges safely at designated AIUB campus meetup spots.</label>
          </div>
          <?php if (!empty($termsError)): ?><span class="field-error"><?php echo $termsError; ?></span><?php endif; ?>
        </fieldset>

        <div class="form-actions">
          <input type="submit" name="submit" value="Complete Registration" class="btn-submit">
          <input type="reset" value="Clear" class="btn-reset">
        </div>

        <div class="form-footer-nav">
          <p>Already have an account? <a href="login.php">Sign in here</a></p>
        </div>
      </form>
    </div>
  </main>
</body>
</html>

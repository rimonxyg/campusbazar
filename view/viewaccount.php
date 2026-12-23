<?php
include "../control/viewaccount_control.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CampusBazar - My Account</title>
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
          <li class="nav-item"><a href="profile.php" class="nav-link">Profile</a></li>
          <li class="nav-item"><a href="viewaccount.php" class="nav-link active">View Account</a></li>
          <li class="nav-item"><a href="searchstudent.php" class="nav-link">Search Students</a></li>
        </ul>
      </nav>
      <div class="nav-actions">
        <a href="../control/logout_control.php" class="btn btn-outline">Logout</a>
      </div>
    </div>
  </header>

  <main class="auth-page">
    <div class="form-container">
      <h2>My Account</h2>

      <div style="margin-bottom:20px;">
        <img src="<?php echo htmlspecialchars($filename); ?>" alt="Profile" width="140" height="140"
             style="border-radius:50%;object-fit:cover;">
      </div>

      <form action="" method="post" enctype="multipart/form-data">
        <fieldset>
          <legend>Update Profile</legend>
          <table class="form-table">
            <tr>
              <td><label for="student_name">Full Name:</label></td>
              <td><input type="text" name="student_name" id="student_name"
                         value="<?php echo htmlspecialchars($name); ?>" required></td>
            </tr>
            <tr>
              <td><label for="student_email">Email:</label></td>
              <td><input type="email" name="student_email" id="student_email"
                         value="<?php echo htmlspecialchars($email); ?>" required></td>
            </tr>
            <tr>
              <td><label for="phone">Phone:</label></td>
              <td><input type="tel" name="phone" id="phone"
                         value="<?php echo htmlspecialchars($phone); ?>" required></td>
            </tr>
            <tr>
              <td><label for="department">Department:</label></td>
              <td>
                <select id="department" name="department">
                  <?php foreach (["CSE","EEE","BBA","IPE","English","Law"] as $d): ?>
                    <option value="<?php echo $d; ?>" <?php echo ($department === $d) ? "selected" : ""; ?>><?php echo $d; ?></option>
                  <?php endforeach; ?>
                </select>
              </td>
            </tr>
            <tr>
              <td><label for="current_semester">Semester:</label></td>
              <td>
                <select id="current_semester" name="current_semester">
                  <?php for ($i = 1; $i <= 9; $i++): ?>
                    <option value="<?php echo $i; ?>" <?php echo ($semester == $i) ? "selected" : ""; ?>><?php echo $i; ?></option>
                  <?php endfor; ?>
                </select>
              </td>
            </tr>
            <tr>
              <td><label for="intent">Marketplace Role:</label></td>
              <td>
                <select id="intent" name="intent">
                  <?php foreach (["buyer","seller","both"] as $i): ?>
                    <option value="<?php echo $i; ?>" <?php echo ($intent === $i) ? "selected" : ""; ?>><?php echo ucfirst($i); ?></option>
                  <?php endforeach; ?>
                </select>
              </td>
            </tr>
            <tr>
              <td><label for="myfile">Replace Photo:</label></td>
              <td><input type="file" name="myfile" id="myfile" accept="image/*"></td>
            </tr>
          </table>
        </fieldset>

        <div class="form-actions">
          <input type="submit" name="update" value="Update Profile" class="btn-submit">
          <input type="submit" name="delete" value="Delete Account" class="btn-reset"
                 onclick="return confirm('Are you sure you want to permanently delete your account?');">
        </div>
      </form>
    </div>
  </main>
</body>
</html>

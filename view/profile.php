<?php
session_start();
if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CampusBazar - Dashboard</title>
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/forms.css">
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
          <li class="nav-item"><a href="viewaccount.php" class="nav-link">View Account</a></li>
          <li class="nav-item"><a href="searchstudent.php" class="nav-link">Search Students</a></li>
        </ul>
      </nav>
      <div class="nav-actions">
        <a href="../control/logout_control.php" class="btn btn-outline">Logout</a>
      </div>
    </div>
  </header>

  <main class="auth-page">
    <div class="form-container form-container-narrow">
      <div class="form-alert form-alert-success">
        <strong>Welcome,</strong>
        <?php echo htmlspecialchars($_SESSION["student_name"]); ?>!
      </div>
      <p>You are logged in as <strong><?php echo htmlspecialchars($_SESSION["email"]); ?></strong></p>

      <div class="form-actions">
        <a href="viewaccount.php" class="btn-submit">View / Edit Account</a>
        <a href="searchstudent.php" class="btn-submit">Search Students (AJAX)</a>
      </div>
    </div>
  </main>
</body>
</html>

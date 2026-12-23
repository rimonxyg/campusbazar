<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CampusBazar - Search Students</title>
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
          <li class="nav-item"><a href="viewaccount.php" class="nav-link">View Account</a></li>
          <li class="nav-item"><a href="searchstudent.php" class="nav-link active">Search Students</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="auth-page">
    <div class="form-container">
      <h2>Search Students</h2>
      <p>Type a student name or AIUB ID below (AJAX - live results, no page reload):</p>

      <input type="text" id="searchkey" placeholder="Enter student name or AIUB ID..."
             onkeyup="searchStudent()"
             style="width:100%;padding:10px;margin:10px 0;">

      <div id="result"></div>
    </div>
  </main>

  <script src="../js/myjs.js"></script>
</body>
</html>

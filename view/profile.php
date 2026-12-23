<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar — My Profile</title>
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
          <li class="nav-item"><a href="student_control.php" class="nav-link">Student Portal</a></li>
          <li class="nav-item"><a href="profile_control.php" class="nav-link active">My Profile</a></li>
        </ul>
      </nav>
      <div class="nav-actions">
        <a href="../view/logout.php" class="btn btn-outline">Logout</a>
      </div>
    </div>
  </header>

  <main class="auth-page">
    <div class="form-container">
      <div class="student-header-banner">
        <span class="student-badge">Student Profile</span>
        <h2>Welcome, <?php echo htmlspecialchars($profile["full_name"] ?? "Student"); ?>!</h2>
      </div>

      <?php if (!empty($success_msg)): ?>
        <div class="form-alert form-alert-success">
          <strong>✓ Success!</strong> <?php echo htmlspecialchars($success_msg); ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="form-alert form-alert-error">
          <strong>⚠ Error:</strong>
          <ul>
            <?php foreach ($errors as $err): ?>
              <li><?php echo htmlspecialchars($err); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if ($profile): ?>
        <fieldset>
          <legend>Your Information</legend>
          <p><strong>Email:</strong> <?php echo htmlspecialchars($profile["email"]); ?></p>
          <p><strong>Student ID:</strong> <?php echo htmlspecialchars($profile["student_id"] ?? "—"); ?></p>
          <p><strong>Department:</strong> <?php echo htmlspecialchars($profile["department_name"] ?? "—"); ?></p>
          <p><strong>Semester:</strong> <?php echo htmlspecialchars($profile["semester"] ?? "—"); ?></p>
          <p><strong>Batch:</strong> <?php echo htmlspecialchars($profile["batch"] ?? "—"); ?></p>
          <p><strong>Phone:</strong> <?php echo htmlspecialchars($profile["phone"]); ?></p>
        </fieldset>

        <fieldset>
          <legend>Profile Picture</legend>
          <?php if (!empty($profile["avatar"])): ?>
            <img src="../uploads/avatars/<?php echo htmlspecialchars($profile["avatar"]); ?>"
                 alt="Avatar" style="max-width:120px; border-radius:8px; margin-bottom:12px;">
          <?php else: ?>
            <p>No avatar uploaded yet.</p>
          <?php endif; ?>

          <form method="post" enctype="multipart/form-data" action="profile_control.php">
            <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" required>
            <button type="submit" name="upload_avatar" class="btn-submit" style="margin-top:8px;">Upload Avatar</button>
          </form>
        </fieldset>

        <fieldset>
          <legend>Search Listings by Course Code</legend>
          <input type="text" id="courseSearch" placeholder="e.g. CSE 3101">
          <div id="searchResults" style="margin-top:10px;"></div>
        </fieldset>

        <script>
        let timer;
        document.getElementById("courseSearch").addEventListener("input", function () {
            clearTimeout(timer);
            const q = this.value.trim();
            if (q.length < 2) { document.getElementById("searchResults").innerHTML = ""; return; }
            timer = setTimeout(() => {
                fetch("../controler/search_api.php?q=" + encodeURIComponent(q))
                    .then(r => r.json())
                    .then(data => {
                        const box = document.getElementById("searchResults");
                        if (!data.results || data.results.length === 0) {
                            box.innerHTML = "<p>No listings found.</p>"; return;
                        }
                        box.innerHTML = data.results.map(item =>
                            `<div class="result-item" style="border-bottom:1px solid #eee;padding:6px 0;">
                                <strong>${item.course_code}</strong> — ${item.title}
                                <span style="color:#0f766e;font-weight:bold;">৳${item.price}</span>
                            </div>`
                        ).join("");
                    });
            }, 300);
        });
        </script>
      <?php else: ?>
        <p>No profile found.</p>
      <?php endif; ?>
    </div>
  </main>

</body>
</html>
<?php

// Helper: pretty condition label
function conditionLabel($type) {
    $map = [
        "new"      => "New",
        "like_new" => "Like New",
        "good"     => "Good",
        "fair"     => "Fair",
        "used"     => "Used",
    ];
    return $map[$type] ?? ucfirst($type);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar — AIUB University Student Marketplace</title>
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/navbar.css">
  <link rel="stylesheet" href="css/home/home.css">
</head>
<body>

  <!-- Top Announcement Bar -->
  <div class="top-header">
    <div class="container">
      <span>🎓 Dedicated Hyper-Local Marketplace for University Students in Bangladesh</span>
      <div>
        <span>Meetup Spot: AIUB Campus Cafeteria &amp; Building D</span>
        <a href="view/login.php">Sign In</a>
      </div>
    </div>
  </div>

  <header class="main-header">
    <div class="navbar-container">
      <a href="index.php" class="brand-logo">
        <div class="brand-icon">CB</div>
        <div class="brand-text">
          <div class="brand-title">Campus<span>Bazar</span></div>
          <div class="brand-subtitle">AIUB Student Exchange</div>
        </div>
      </a>

      <nav>
        <ul class="nav-menu">
          <li class="nav-item"><a href="index.php" class="nav-link active">Home</a></li>
          <li class="nav-item"><a href="#categories" class="nav-link">Categories</a></li>
          <li class="nav-item"><a href="#bundles" class="nav-link">Semester Bundles</a></li>
          <li class="nav-item"><a href="controler/student_control.php" class="nav-link">Student Portal</a></li>
          <li class="nav-item"><a href="controler/alumni_control.php" class="nav-link">Alumni Portal</a></li>
          <li class="nav-item"><a href="view/teacher.php" class="nav-link">Faculty Portal</a></li>
        </ul>
      </nav>

      <div class="nav-actions">
        <a href="view/login.php" class="btn btn-outline">Log In</a>
        <a href="controler/alumni_control.php" class="btn btn-primary">Join Community</a>
      </div>
    </div>
  </header>

  <main>
    <!-- Hero Section -->
    <section class="hero-section">
      <div class="container hero-content">
        <div class="hero-badge">⚡ Safe &amp; Verified Campus Trading</div>
        <h1 class="hero-title">Buy, Sell &amp; Pass Down <br><span>University Gear</span> to Juniors</h1>
        <p class="hero-subtitle">Find used textbooks by course code, complete semester bundles, lab kits, and room essentials directly from seniors at your university.</p>

        <form class="hero-search-wrapper" action="view/login.php" method="get">
          <input type="text" name="q" class="hero-search-input"
                 placeholder="Search by Course Code (e.g. CSE 3101, EEE 2103) or Book Title..." required>
          <button type="submit" class="hero-search-btn">Find Listings</button>
        </form>

        <div class="hero-quick-tags">
          <span>Popular Searches:</span>
          <?php if (!empty($popular_courses)): ?>
            <?php foreach ($popular_courses as $course): ?>
              <a href="view/login.php?q=<?php echo urlencode($course["course_code"]); ?>" class="quick-tag">
                <?php echo htmlspecialchars($course["course_code"]); ?>
                (<?php echo htmlspecialchars($course["title"]); ?>)
              </a>
            <?php endforeach; ?>
          <?php else: ?>
            <a href="#" class="quick-tag">CSE 3101 (Algorithms)</a>
            <a href="#" class="quick-tag">MAT 1205 (Integral Calculus)</a>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <?php if (!empty($home_error)): ?>
      <section class="container">
        <div class="form-alert form-alert-error" style="margin-top: 20px;">
          <strong>⚠ Data unavailable:</strong> <?php echo htmlspecialchars($home_error); ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- Features Section -->
    <section class="features-section" id="how-it-works">
      <div class="container">
        <div class="features-grid">
          <div class="feature-card">
            <div class="feature-icon-box">🔍</div>
            <h3>Course-Code Search</h3>
            <p>Directly filter course textbooks, lecture notes, and lab slides matching your enrolled courses.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon-box">📦</div>
            <h3>Semester Bundles</h3>
            <p>Seniors bundle all textbooks, notebooks, and lab equipment for an entire term into one discount pack.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon-box">🏫</div>
            <h3>On-Campus Meetup</h3>
            <p>Exchange items directly on campus (Cafeteria, D-Building, Library). Zero courier charges or waiting.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon-box">🛡️</div>
            <h3>Verified Campus Accounts</h3>
            <p>Restricted to verified students, teachers, and alumni with university credentials for fraud-free trading.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Categories Section (DB-driven) -->
    <section class="categories-section" id="categories">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Explore by Category</h2>
          <p>Browse pre-owned items categorized specifically for university life.</p>
        </div>

        <div class="category-grid">
          <?php if (!empty($category_counts)): ?>
            <?php foreach ($category_counts as $cat): ?>
              <a href="login.php?category=<?php echo urlencode($cat["category_slug"]); ?>" class="category-item">
                <span class="category-icon"><?php echo htmlspecialchars($cat["category_icon"] ?? "📚"); ?></span>
                <span class="category-name"><?php echo htmlspecialchars($cat["category_name"]); ?></span>
                <span class="category-count"><?php echo (int)$cat["listing_count"]; ?> Listings</span>
              </a>
            <?php endforeach; ?>
          <?php else: ?>
            <p style="text-align:center; grid-column: 1 / -1; color:#777;">
              No categories available yet.
            </p>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- Featured Bundles Section (DB-driven) -->
    <section class="listings-section" id="bundles">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Featured Semester Bundles</h2>
          <p>Grab a complete term pack directly from graduating seniors.</p>
        </div>

        <div class="listings-grid">
          <?php if (!empty($featured_bundles)): ?>
            <?php foreach ($featured_bundles as $bundle): ?>
              <article class="product-card">
                <span class="product-badge-corner">Bundle</span>
                <div class="product-image-container">
                  <?php if (!empty($bundle["primary_image"])): ?>
                    <img src="<?php echo htmlspecialchars($bundle["primary_image"]); ?>"
                         alt="Bundle image" style="max-height:100%; object-fit:contain;">
                  <?php else: ?>
                    📚📦
                  <?php endif; ?>
                </div>

                <div class="product-details">
                  <span class="product-course">
                    <?php echo htmlspecialchars($bundle["course_codes"] ?: "Semester Pack"); ?>
                  </span>
                  <h3 class="product-title"><?php echo htmlspecialchars($bundle["title"]); ?></h3>
                  <p>
                    Condition: <strong><?php echo conditionLabel($bundle["condition_type"]); ?></strong>
                    &bull;
                    Seller: <em><?php echo htmlspecialchars($bundle["seller_name"] ?? "Unknown"); ?></em>
                  </p>
                  <div class="product-price-row">
                    <div>
                      <span class="product-price">৳<?php echo number_format((float)$bundle["price"], 0); ?></span>
                    </div>
                    <a href="view/login.php?listing=<?php echo (int)$bundle["id"]; ?>" class="btn btn-primary">View Bundle</a>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          <?php else: ?>
            <p style="grid-column: 1 / -1; text-align:center; color:#777;">
              No active bundles listed yet. Check back soon!
            </p>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- CTA Banner -->
    <section class="cta-banner">
      <div class="container">
        <h2>Graduating or Finished Your Semester?</h2>
        <p>Don't let your textbooks, lab kits, and slides collect dust in your room. Pass them on to juniors and earn cash or donate to help campus peers.</p>
        <div>
          <a href="view/login.php" class="btn btn-accent">Post a Listing Now</a>
          <a href="controler/alumni_control.php" class="btn btn-outline"
             style="color:#ffffff; border-color:#ffffff; margin-left:0.5rem;">
            Register as Alumni
          </a>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="main-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <h4>CampusBazar</h4>
          <p>A Daraz-style, hyper-local marketplace exclusively designed for university students, faculty, and alumni in Bangladesh.</p>
          <p><strong>Campus Meetup Spot:</strong> AIUB Cafeteria &amp; Building D Hallway.</p>
        </div>
        <div class="footer-col">
          <h4>Registration Portals</h4>
          <ul class="footer-links">
            <li><a href="view/login.php">Unified Login</a></li>
            <li><a href="controler/student_control.php">Student Registration</a></li>
            <li><a href="controler/alumni_control.php">Alumni Registration</a></li>
            <li><a href="controler/teacher_control.php">Faculty Registration</a></li>
            <li><a href="controler/admin_control.php">Admin Portal</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Categories</h4>
          <ul class="footer-links">
            <li><a href="#categories">Textbooks</a></li>
            <li><a href="#categories">Semester Bundles</a></li>
            <li><a href="#categories">Lab Instruments</a></li>
            <li><a href="#categories">Course Lecture Notes</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Academic Info</h4>
          <p><strong>Course:</strong> Web Technology</p>
          <p><strong>Institution:</strong> AIUB</p>
          <p><strong>Stack:</strong> PHP + MySQL + HTML5 &amp; CSS3</p>
        </div>
      </div>

      <div class="footer-bottom">
        <p>&copy; 2026 CampusBazar — Built for Web Technology Lab. All rights reserved.</p>
      </div>
    </div>
  </footer>

</body>
</html>

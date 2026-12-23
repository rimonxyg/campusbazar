<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar - AIUB University Student Marketplace</title>
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/home/home.css">
</head>
<body>

  <div class="top-header">
    <div class="container">
      <span>Dedicated Hyper-Local Marketplace for University Students in Bangladesh</span>
      <div>
        <span>Meetup Spot: AIUB Campus Cafeteria &amp; Building D</span>
        <a href="login.php">Sign In</a>
      </div>
    </div>
  </div>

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
          <li class="nav-item"><a href="home.php" class="nav-link active">Home</a></li>
          <li class="nav-item"><a href="#categories" class="nav-link">Categories</a></li>
          <li class="nav-item"><a href="#bundles" class="nav-link">Semester Bundles</a></li>
          <li class="nav-item"><a href="registration.php" class="nav-link">Student Portal</a></li>
        </ul>
      </nav>

      <div class="nav-actions">
        <a href="login.php" class="btn btn-outline">Log In</a>
        <a href="registration.php" class="btn btn-primary">Join Community</a>
      </div>
    </div>
  </header>

  <main>
    <section class="hero-section">
      <div class="container hero-content">
        <div class="hero-badge">Safe &amp; Verified Campus Trading</div>
        <h1 class="hero-title">Buy, Sell &amp; Pass Down <br><span>University Gear</span> to Juniors</h1>
        <p class="hero-subtitle">Find used textbooks by course code, complete semester bundles, lab kits, and room essentials directly from seniors at your university.</p>

        <form class="hero-search-wrapper" action="searchstudent.php" method="get">
          <input type="text" class="hero-search-input" name="searchkey"
                 placeholder="Search by Student Name or AIUB ID..." required>
          <button type="submit" class="hero-search-btn">Find Students</button>
        </form>

        <div class="hero-quick-tags">
          <span>Popular Searches:</span>
          <a href="searchstudent.php?searchkey=21-45678-2" class="quick-tag">21-45678-2</a>
          <a href="searchstudent.php?searchkey=Rakib" class="quick-tag">Rakib</a>
        </div>
      </div>
    </section>

    <section class="features-section">
      <div class="container">
        <div class="features-grid">
          <div class="feature-card">
            <div class="feature-icon-box">Q</div>
            <h3>Course-Code Search</h3>
            <p>Directly filter course textbooks, lecture notes, and lab slides matching your enrolled courses.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon-box">B</div>
            <h3>Semester Bundles</h3>
            <p>Seniors bundle all textbooks, notebooks, and lab equipment for an entire term into one discount pack.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon-box">C</div>
            <h3>On-Campus Meetup</h3>
            <p>Exchange items directly on campus (Cafeteria, D-Building, Library). Zero courier charges or waiting.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon-box">V</div>
            <h3>Verified Campus Accounts</h3>
            <p>Restricted to verified students, teachers, and alumni with university credentials for fraud-free trading.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="categories-section" id="categories">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Explore by Category</h2>
          <p>Browse pre-owned items categorized specifically for university life.</p>
        </div>
        <div class="category-grid">
          <a href="login.php" class="category-item">
            <span class="category-icon">T</span>
            <span class="category-name">Textbooks</span>
            <span class="category-count">120+ Books</span>
          </a>
          <a href="login.php" class="category-item">
            <span class="category-icon">N</span>
            <span class="category-name">Course Notes &amp; Slides</span>
            <span class="category-count">85+ Sets</span>
          </a>
          <a href="login.php" class="category-item">
            <span class="category-icon">L</span>
            <span class="category-name">Lab &amp; Stationery</span>
            <span class="category-count">45+ Kits</span>
          </a>
          <a href="login.php" class="category-item">
            <span class="category-icon">E</span>
            <span class="category-name">Electronics &amp; Calculators</span>
            <span class="category-count">60+ Gadgets</span>
          </a>
        </div>
      </div>
    </section>

    <section class="cta-banner">
      <div class="container">
        <h2>Graduating or Finished Your Semester?</h2>
        <p>Don't let your textbooks, lab kits, and slides collect dust in your room. Pass them on to juniors and earn cash.</p>
        <div>
          <a href="registration.php" class="btn btn-accent">Register as Student</a>
        </div>
      </div>
    </section>
  </main>

  <footer class="main-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <h4>CampusBazar</h4>
          <p>A Daraz-style, hyper-local marketplace exclusively designed for university students in Bangladesh.</p>
          <p><strong>Campus Meetup Spot:</strong> AIUB Cafeteria &amp; Building D Hallway.</p>
        </div>
        <div class="footer-col">
          <h4>Portals</h4>
          <ul class="footer-links">
            <li><a href="login.php">Unified Login</a></li>
            <li><a href="registration.php">Student Registration</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Academic Info</h4>
          <p><strong>Course:</strong> Web Technology</p>
          <p><strong>Institution:</strong> AIUB</p>
          <p><strong>Stack:</strong> PHP + MySQL (MVC)</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2026 CampusBazar - All rights reserved.</p>
      </div>
    </div>
  </footer>
</body>
</html>

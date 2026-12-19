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
        <a href="html/login.php">Sign In</a>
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
          <li class="nav-item"><a href="html/student_registration.php" class="nav-link">Student Portal</a></li>
          <li class="nav-item"><a href="html/alumni_registration.php" class="nav-link">Alumni Portal</a></li>
          <li class="nav-item"><a href="html/teacher.php" class="nav-link">Faculty Portal</a></li>
        </ul>
      </nav>

      <!-- Navigation Action Buttons -->
      <div class="nav-actions">
        <a href="html/login.php" class="btn btn-outline">Log In</a>
        <a href="html/alumni_registration.php" class="btn btn-primary">Join Community</a>
      </div>
    </div>
  </header>

  <main>
    <!-- Hero Section with Course Code Search -->
    <section class="hero-section">
      <div class="container hero-content">
        <div class="hero-badge">⚡ Safe &amp; Verified Campus Trading</div>
        <h1 class="hero-title">Buy, Sell &amp; Pass Down <br><span>University Gear</span> to Juniors</h1>
        <p class="hero-subtitle">Find used textbooks by course code, complete semester bundles, lab kits, and room essentials directly from seniors at your university.</p>
        
                <form class="hero-search-wrapper" action="html/login.php" method="get">
          <input type="text" class="hero-search-input" placeholder="Search by Course Code (e.g. CSE 3101, EEE 2103) or Book Title..." required>
          <button type="submit" class="hero-search-btn">Find Listings</button>
        </form>

        <div class="hero-quick-tags">
          <span>Popular Searches:</span>
          <a href="#" class="quick-tag">CSE 3101 (Algorithms)</a>
          <a href="#" class="quick-tag">MAT 1205 (Integral Calculus)</a>
          <a href="#" class="quick-tag">EEE 2103 (Electronics Lab)</a>
          <a href="#" class="quick-tag">Semester 3 Bundle</a>
        </div>
      </div>
    </section>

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

    <!-- Categories Section -->
    <section class="categories-section" id="categories">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Explore by Category</h2>
          <p>Browse pre-owned items categorized specifically for university life.</p>
        </div>

        <div class="category-grid">
          <a href="#" class="category-item">
            <span class="category-icon">📚</span>
            <span class="category-name">Textbooks</span>
            <span class="category-count">120+ Books</span>
          </a>
          <a href="#" class="category-item">
            <span class="category-icon">📝</span>
            <span class="category-name">Course Notes &amp; Slides</span>
            <span class="category-count">85+ Sets</span>
          </a>
          <a href="#" class="category-item">
            <span class="category-icon">🔬</span>
            <span class="category-name">Lab &amp; Stationery</span>
            <span class="category-count">45+ Kits</span>
          </a>
          <a href="#" class="category-item">
            <span class="category-icon">💻</span>
            <span class="category-name">Electronics &amp; Calculators</span>
            <span class="category-count">60+ Gadgets</span>
          </a>
          <a href="#" class="category-item">
            <span class="category-icon">🚲</span>
            <span class="category-name">Bicycles &amp; Transport</span>
            <span class="category-count">18+ Cycles</span>
          </a>
          <a href="#" class="category-item">
            <span class="category-icon">🛏️</span>
            <span class="category-name">Hostel &amp; Dorm Room</span>
            <span class="category-count">32+ Items</span>
          </a>
          <a href="#" class="category-item">
            <span class="category-icon">🎁</span>
            <span class="category-name">Semester Bundles</span>
            <span class="category-count">24+ Combos</span>
          </a>
          <a href="#" class="category-item">
            <span class="category-icon">🤝</span>
            <span class="category-name">Alumni Donations</span>
            <span class="category-count">Free / Discount</span>
          </a>
        </div>
      </div>
    </section>

        <section class="listings-section" id="bundles">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Featured Semester Bundles</h2>
          <p>Grab a complete term pack directly from graduating seniors.</p>
        </div>

        <div class="listings-grid">
                    <article class="product-card">
            <span class="product-badge-corner">Bundle</span>
            <div class="product-image-container">📚📦</div>
            <div class="product-details">
              <span class="product-course">CSE 2nd Year Pack</span>
              <h3 class="product-title">Full 4th Semester CSE Kit (Data Structures + Algorithms + Lab Manuals)</h3>
              <p>Condition: <strong>Good</strong> • Seller: <em>Senior Graduating (AIUB)</em></p>
              <div class="product-price-row">
                <div>
                  <span class="product-price">৳1,450</span>
                  <span class="product-original-price">৳3,200</span>
                </div>
                <a href="html/login.php" class="btn btn-primary">View Bundle</a>
              </div>
            </div>
          </article>

                    <article class="product-card">
            <span class="product-badge-corner">Textbook</span>
            <div class="product-image-container">📘</div>
            <div class="product-details">
              <span class="product-course">MAT 1102</span>
              <h3 class="product-title">Differential &amp; Integral Calculus (Howard Anton, 10th Ed)</h3>
              <p>Condition: <strong>Like New</strong> • Seller: <em>Alumni CSE '25</em></p>
              <div class="product-price-row">
                <div>
                  <span class="product-price">৳420</span>
                  <span class="product-original-price">৳850</span>
                </div>
                <a href="html/login.php" class="btn btn-primary">Request</a>
              </div>
            </div>
          </article>

                    <article class="product-card">
            <span class="product-badge-corner">Lab Gear</span>
            <div class="product-image-container">🔬⚡</div>
            <div class="product-details">
              <span class="product-course">EEE 2104</span>
              <h3 class="product-title">Breadboard, Digital Multimeter &amp; Component Kit</h3>
              <p>Condition: <strong>Excellent</strong> • Seller: <em>EEE 3rd Year</em></p>
              <div class="product-price-row">
                <div>
                  <span class="product-price">৳750</span>
                  <span class="product-original-price">৳1,500</span>
                </div>
                <a href="html/login.php" class="btn btn-primary">Request</a>
              </div>
            </div>
          </article>

                    <article class="product-card">
            <span class="product-badge-corner">Electronics</span>
            <div class="product-image-container">📐📱</div>
            <div class="product-details">
              <span class="product-course">General Eng</span>
              <h3 class="product-title">Casio fx-991EX ClassWiz Scientific Calculator (Original)</h3>
              <p>Condition: <strong>Like New</strong> • Seller: <em>BBA Senior</em></p>
              <div class="product-price-row">
                <div>
                  <span class="product-price">৳1,100</span>
                  <span class="product-original-price">৳2,100</span>
                </div>
                <a href="html/login.php" class="btn btn-primary">Request</a>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

        <section class="cta-banner">
      <div class="container">
        <h2>Graduating or Finished Your Semester?</h2>
        <p>Don't let your textbooks, lab kits, and slides collect dust in your room. Pass them on to juniors and earn cash or donate to help campus peers.</p>
        <div>
          <a href="html/login.php" class="btn btn-accent">Post a Listing Now</a>
          <a href="html/alumni_registration.php" class="btn btn-outline" style="color: #ffffff; border-color: #ffffff; margin-left: 0.5rem;">Register as Alumni</a>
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
            <li><a href="html/login.php">Unified Login</a></li>
            <li><a href="html/student_registration.php">Student Registration</a></li>
            <li><a href="html/alumni_registration.php">Alumni Registration</a></li>
            <li><a href="html/teacher.php">Faculty Registration</a></li>
            <li><a href="html/admin.php">Admin Portal</a></li>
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
          <p><strong>Stack:</strong> Pure HTML5 &amp; CSS3 (Lab Task 02)</p>
        </div>
      </div>

      <div class="footer-bottom">
        <p>&copy; 2026 CampusBazar — Built for Web Technology Lab Task 02. All rights reserved.</p>
      </div>
    </div>
  </footer>

</body>
</html>

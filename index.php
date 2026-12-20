
<?php
require_once __DIR__ . "/controler/home_control.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusBazar — Home</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/home/home.css">
</head>
<body>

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
                <li class="nav-item">
                    <a href="index.php" class="nav-link active">Home</a>
                </li>
                <li class="nav-item">
                    <a href="view/student_registration.php" class="nav-link">Student Portal</a>
                </li>
                <li class="nav-item">
                    <a href="view/alumni_registration.php" class="nav-link">Alumni Portal</a>
                </li>
                <li class="nav-item">
                    <a href="view/teacher.php" class="nav-link">Faculty Portal</a>
                </li>
                <li class="nav-item">
                    <a href="view/admin.php" class="nav-link">Admin Portal</a>
                </li>
            </ul>
        </nav>

        <div class="nav-actions">
            <?php if ($is_logged_in): ?>
                <span class="welcome-user">
                    Welcome, <?php echo htmlspecialchars($user_name); ?>
                </span>
                <a href="view/logout.php" class="btn btn-outline">Logout</a>
            <?php else: ?>
                <a href="view/login.php" class="btn btn-outline">Sign In</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main>
    <section class="hero">
        <div class="hero-content">
            <span class="hero-badge">AIUB Student Exchange</span>
            <h1>Find Your Semester Essentials on Campus</h1>
            <p>
                Books, lab equipment, notes and study materials.
                Buy, sell and exchange with your campus community.
            </p>

            <form method="GET" action="index.php" class="search-form">
                <input
                    type="text"
                    name="q"
                    placeholder="Search by course code (e.g. CSE 3101)"
                    value="<?php echo htmlspecialchars($search); ?>"
                >
                <button type="submit">Search</button>
            </form>

            <div class="hero-links">
                <a href="view/student_registration.php">Join as Student</a>
                <a href="view/login.php">Explore Marketplace</a>
            </div>
        </div>
    </section>

    <?php if ($search !== ""): ?>
        <section class="search-results page-section">
            <h2>Search Results</h2>
            <p>
                Results for:
                <strong><?php echo htmlspecialchars($search); ?></strong>
            </p>

            <?php if (empty($search_results)): ?>
                <p>No listings match your search.</p>
            <?php else: ?>
                <div class="search-result-list">
                    <?php foreach ($search_results as $r): ?>
                        <article class="search-result-item">
                            <h3><?php echo htmlspecialchars($r["title"]); ?></h3>
                            <p>
                                <?php echo htmlspecialchars($r["course_code"]); ?>
                                — <?php echo htmlspecialchars($r["course_title"]); ?>
                            </p>
                            <strong>
                                ৳<?php echo number_format((float)$r["price"], 2); ?>
                            </strong>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <section class="categories page-section">
        <div class="section-heading">
            <h2>Browse Categories</h2>
            <p>Explore different types of academic essentials.</p>
        </div>

        <div class="category-grid">
            <?php if (empty($categories)): ?>
                <p>No categories available yet.</p>
            <?php else: ?>
                <?php foreach ($categories as $cat): ?>
                    <a
                        href="index.php?category=<?php echo urlencode($cat["slug"]); ?>"
                        class="category-card"
                    >
                        <span class="category-icon">📚</span>
                        <h3><?php echo htmlspecialchars($cat["name"]); ?></h3>
                        <span>Explore →</span>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="listings page-section">
        <div class="section-heading">
            <h2>
                <?php echo $category_slug !== ""
                    ? "Listings in " . htmlspecialchars($category_slug)
                    : "Latest Listings"; ?>
            </h2>
            <p>Discover recently added products from your campus community.</p>
        </div>

        <div class="listing-grid">
            <?php if (empty($listings)): ?>
                <div class="empty-listings">
                    <h3>No Listings Available</h3>
                    <p>There are no products available in this category yet.</p>
                    <a href="view/login.php" class="btn btn-outline">
                        Login to Continue
                    </a>
                </div>
            <?php else: ?>
                <?php foreach ($listings as $l): ?>
                    <article class="listing-card">
                        <div class="listing-image">
                            <?php if (!empty($l["image_url"])): ?>
                                <img
                                    src="<?php echo htmlspecialchars($l["image_url"]); ?>"
                                    alt="<?php echo htmlspecialchars($l["title"]); ?>"
                                    loading="lazy"
                                >
                            <?php else: ?>
                                <div class="listing-thumb-placeholder">
                                    No Image Available
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="listing-content">
                            <span class="listing-category">
                                <?php echo htmlspecialchars($l["category_name"] ?? "Uncategorised"); ?>
                            </span>

                            <h3><?php echo htmlspecialchars($l["title"]); ?></h3>

                            <p class="price">
                                ৳<?php echo number_format((float)$l["price"], 2); ?>
                            </p>

                            <p class="listing-meta">
                                <?php echo htmlspecialchars(str_replace("_", " ", $l["condition_type"])); ?>

                                <?php if ($l["listing_type"] === "bundle"): ?>
                                    · Bundle
                                <?php endif; ?>
                            </p>

                            <div class="seller-info">
                                <span>
                                    By <?php echo htmlspecialchars($l["seller_name"] ?? "Unknown Seller"); ?>
                                </span>

                                <?php if (!empty($l["seller_verified"])): ?>
                                    <span class="badge-verified">✓ Verified</span>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($l["university_short"])): ?>
                                <p class="university-name">
                                    <?php echo htmlspecialchars($l["university_short"]); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="join-section">
        <h2>Become Part of CampusBazar</h2>
        <p>Connect with students, share academic resources and exchange essentials.</p>
        <a href="view/student_registration.php" class="btn btn-primary">
            Create Student Account
        </a>
    </section>
</main>

<footer class="main-footer">
    <div class="footer-content">
        <div>
            <h3>CampusBazar</h3>
            <p>AIUB Student Exchange Platform.</p>
        </div>

        <div>
            <h4>Quick Links</h4>
            <a href="index.php">Home</a>
            <a href="view/login.php">Login</a>
            <a href="view/student_registration.php">Student Registration</a>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; <?php echo date("Y"); ?> CampusBazar. All rights reserved.</p>
    </div>
</footer>

</body>
</html>


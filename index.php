<?php
require_once __DIR__ . '/html/db_connect.php';

// --- Filters ---------------------------------------------------------------
$search        = trim($_GET['q'] ?? '');
$category_slug = trim($_GET['category'] ?? '');

// --- Search by course code (headline feature) ------------------------------
$search_results = [];
if ($search !== '') {
    $search_results = db_fetch_all(
        "SELECT l.id, l.title, l.price, co.course_code, co.title AS course_title
           FROM listings l
           JOIN listing_courses lc ON lc.listing_id = l.id
           JOIN courses co         ON co.id = lc.course_id
          WHERE (co.course_code LIKE CONCAT('%', ?, '%')
                 OR co.title     LIKE CONCAT('%', ?, '%'))
            AND l.status = 'active'
          ORDER BY l.price ASC
          LIMIT 50",
        [$search, $search], 'ss'
    );
}

// --- Latest listings (optionally filtered by category) ---------------------
$sql    = "SELECT l.id, l.title, l.price, l.condition_type, l.listing_type,
                  c.name  AS category_name,
                  u.full_name AS seller_name,
                  u.is_verified AS seller_verified,
                  uni.short_name AS university_short,
                  (SELECT li.image_url FROM listing_images li
                    WHERE li.listing_id = l.id
                    ORDER BY li.sort_order ASC LIMIT 1) AS image_url
             FROM listings l
             LEFT JOIN categories  c   ON c.id = l.category_id
             LEFT JOIN users       u   ON u.id = l.seller_id
             LEFT JOIN universities uni ON uni.id = l.university_id
            WHERE l.status = 'active'";
$params = [];
$types  = '';
if ($category_slug !== '') {
    $sql     .= " AND c.slug = ?";
    $params[] = $category_slug;
    $types   .= 's';
}
$sql     .= " ORDER BY l.created_at DESC LIMIT 24";
$listings = db_fetch_all($sql, $params, $types);

// --- Categories strip ------------------------------------------------------
$categories = db_fetch_all(
    "SELECT id, name, slug FROM categories WHERE is_active = 1 ORDER BY name"
);

$page_title = 'Home';
$page_css   = ['css/home/home.css'];
$css_path = 'css/';
$html_path = 'html/';
$index_path = '';
require_once __DIR__ . '/html/header.php';
?>

<section class="hero">
    <h1>Find your semester essentials on campus</h1>
    <p>Books, lab gear, notes and bundles — verified students, meetups on campus.</p>
    <form method="GET" action="index.php" class="search-form">
        <input type="text" name="q" placeholder="Search by course code (e.g. CSE 3101)"
               value="<?php echo h($search); ?>">
        <button type="submit">Search</button>
    </form>
</section>

<?php if ($search !== ''): ?>
<section class="search-results">
    <h2>Results for “<?php echo h($search); ?>”</h2>
    <?php if (empty($search_results)): ?>
        <p>No listings match that course code yet.</p>
    <?php else: ?>
        <ul class="results-list">
        <?php foreach ($search_results as $r): ?>
            <li>
                <a href="listing.php?id=<?php echo (int)$r['id']; ?>">
                    <?php echo h($r['title']); ?>
                </a>
                — <?php echo h($r['course_code']); ?>
                (<?php echo h($r['course_title']); ?>)
                — ৳<?php echo h(number_format((float)$r['price'], 2)); ?>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<?php endif; ?>

<section class="categories">
    <h2>Browse Categories</h2>
    <div class="category-grid">
    <?php foreach ($categories as $cat): ?>
        <a href="index.php?category=<?php echo urlencode($cat['slug']); ?>" class="category-card">
            <?php echo h($cat['name']); ?>
        </a>
    <?php endforeach; ?>
    </div>
</section>

<section class="listings">
    <h2><?php echo $category_slug ? 'Listings in ' . h($category_slug) : 'Latest Listings'; ?></h2>
    <?php if (empty($listings)): ?>
        <p>No listings yet. <a href="<?php echo h($html_path) ?>login.php">Log in</a> to post the first one!</p>
    <?php else: ?>
        <div class="listing-grid">
        <?php foreach ($listings as $l): ?>
            <article class="listing-card">
                <a href="listing.php?id=<?php echo (int)$l['id']; ?>">
                    <?php if (!empty($l['image_url'])): ?>
                        <img src="<?php echo h($l['image_url']); ?>"
                             alt="<?php echo h($l['title']); ?>" loading="lazy">
                    <?php else: ?>
                        <div class="listing-thumb-placeholder">No image</div>
                    <?php endif; ?>
                    <h3><?php echo h($l['title']); ?></h3>
                    <p class="price">৳<?php echo h(number_format((float)$l['price'], 2)); ?></p>
                    <p class="meta">
                        <?php echo h($l['category_name'] ?? 'Uncategorised'); ?>
                        · <?php echo h(str_replace('_', ' ', $l['condition_type'])); ?>
                        <?php if ($l['listing_type'] === 'bundle'): ?>
                            · <span class="badge">Bundle</span>
                        <?php endif; ?>
                    </p>
                    <p class="seller">
                        by <?php echo h($l['seller_name']); ?>
                        <?php if (!empty($l['seller_verified'])): ?>
                            <span class="badge-verified" title="Verified">✓</span>
                        <?php endif; ?>
                        <?php if (!empty($l['university_short'])): ?>
                            (<?php echo h($l['university_short']); ?>)
                        <?php endif; ?>
                    </p>
                </a>
            </article>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/html/footer.php'; ?>

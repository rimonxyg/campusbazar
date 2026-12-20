
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = new mysqli("localhost", "root", "", "user");

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

function homeFetchAll($conn, $sql, $params = [], $types = "")
{
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return [];
    }

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    if (!$stmt->execute()) {
        $stmt->close();
        return [];
    }

    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);

    $stmt->close();

    return $data;
}

$search = trim($_GET["q"] ?? "");
$category_slug = trim($_GET["category"] ?? "");

$search_results = [];
$listings = [];
$categories = [];
$home_error = "";

// Course Search
if ($search !== "") {
    $search_results = homeFetchAll(
        $conn,
        "SELECT l.id, l.title, l.price,
                co.course_code,
                co.title AS course_title
         FROM listings l
         JOIN listing_courses lc ON lc.listing_id = l.id
         JOIN courses co ON co.id = lc.course_id
         WHERE (co.course_code LIKE CONCAT('%', ?, '%')
                OR co.title LIKE CONCAT('%', ?, '%'))
         AND l.status = 'active'
         ORDER BY l.price ASC
         LIMIT 50",
        [$search, $search],
        "ss"
    );
}

// Category Filter
$sql = "SELECT l.id, l.title, l.price,
               l.condition_type,
               l.listing_type,
               c.name AS category_name,
               u.full_name AS seller_name,
               u.is_verified AS seller_verified,
               uni.short_name AS university_short,
               (SELECT li.image_url
                FROM listing_images li
                WHERE li.listing_id = l.id
                ORDER BY li.sort_order ASC
                LIMIT 1) AS image_url
        FROM listings l
        LEFT JOIN categories c ON c.id = l.category_id
        LEFT JOIN users u ON u.id = l.seller_id
        LEFT JOIN universities uni ON uni.id = l.university_id
        WHERE l.status = 'active'";

$params = [];
$types = "";

if ($category_slug !== "") {
    $sql .= " AND c.slug = ?";
    $params[] = $category_slug;
    $types .= "s";
}

$sql .= " ORDER BY l.created_at DESC LIMIT 24";

$listings = homeFetchAll($conn, $sql, $params, $types);

// Get Categories
$categories = homeFetchAll(
    $conn,
    "SELECT id, name, slug
     FROM categories
     WHERE is_active = 1
     ORDER BY name"
);

// Session Information
$is_logged_in = isset($_SESSION["user_id"]);
$user_name = $_SESSION["full_name"] ?? "";
$user_role = $_SESSION["role"] ?? "";

$conn->close();
?>


<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include __DIR__ . "/../model/db.php";

$featured_bundles = [];
$category_counts  = [];
$popular_courses  = [];
$stats = [
    "total_listings" => 0,
    "total_students" => 0,
    "total_bundles"  => 0,
    "total_alumni"   => 0,
];
$home_error = "";

try {
    $mydb    = new mydb();
    $connobj = $mydb->openConn();

    $featured_bundles = $mydb->getFeaturedBundles($connobj, 4);
    $category_counts  = $mydb->getCategoryCounts($connobj);
    $popular_courses  = $mydb->getPopularCourses($connobj, 4);
    $stats            = $mydb->getHomeStats($connobj);

    $mydb->closeConn($connobj);
} catch (Exception $e) {
    $home_error = "Unable to load marketplace data right now. Please try again later.";
}
?>

<?php
include __DIR__ . "/../model/db.php";
header("Content-Type: application/json; charset=utf-8");

$keyword = trim($_GET["q"] ?? "");
if (strlen($keyword) < 2) {
    echo json_encode(["results" => [], "message" => "Type at least 2 characters"]);
    exit;
}

$mydb = new mydb();
$conn = $mydb->openConn();
$rows = $mydb->searchListingsByCourse($conn, $keyword, 8);
$mydb->closeConn($conn);

echo json_encode(["results" => $rows]);

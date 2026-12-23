<?php
include "../model/db.php";
session_start();

header("Content-Type: application/json; charset=utf-8");

$response = [];

if (isset($_GET["searchkey"]) && trim($_GET["searchkey"]) !== "") {
    $key     = trim($_GET["searchkey"]);
    $mydb    = new mydb();
    $conobj  = $mydb->openConn();
    $result  = $mydb->searchStudentByName($conobj, "student", $key);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            /* never expose the password hash */
            unset($row["student_password"]);
            $response[] = $row;
        }
    }
    $mydb->closeConn($conobj);
}

if (empty($response)) {
    echo json_encode(["status" => "empty", "message" => "No student found"]);
} else {
    echo json_encode(["status" => "ok", "count" => count($response), "data" => $response]);
}
?>

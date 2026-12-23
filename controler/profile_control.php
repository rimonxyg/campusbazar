<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include __DIR__ . "/../model/db.php";

// Require login
if (!isset($_SESSION["user_id"])) {
    header("Location: login_control.php");
    exit();
}

$profile      = null;
$errors       = [];
$success_msg  = "";

if (isset($_SESSION["profile_flash"])) {
    $success_msg = $_SESSION["profile_flash"];
    unset($_SESSION["profile_flash"]);
}

$mydb    = new mydb();
$connobj = $mydb->openConn();

// Load current profile (student only — extend for other roles later)
$profile = $mydb->getStudentById($connobj, (int)$_SESSION["user_id"]);

// Avatar upload
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["upload_avatar"])) {
    if (isset($_FILES["avatar"]) && !empty($_FILES["avatar"]["name"])) {
        $res = $mydb->uploadStudentAvatar($connobj, (int)$_SESSION["user_id"], $_FILES["avatar"]);
        if ($res["ok"]) {
            $_SESSION["profile_flash"] = "Avatar updated successfully.";
            $mydb->closeConn($connobj);
            header("Location: profile_control.php");
            exit();
        } else {
            $errors["avatar"] = $res["error"];
        }
    } else {
        $errors["avatar"] = "Please select a file.";
    }
}

$mydb->closeConn($connobj);

include __DIR__ . "/../view/profile.php";
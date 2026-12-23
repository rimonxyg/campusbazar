<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include __DIR__ . "/../model/db.php";

$role        = "student";
$login_id    = "";
$remember    = false;
$errors      = [];
$success_msg = "";

// ---- Auto-login via remember-me cookie ----
if (!isset($_SESSION["user_id"]) && isset($_COOKIE["remember_token"])) {
    $mydb    = new mydb();
    $connobj = $mydb->openConn();
    $uid = $mydb->validateRememberToken($connobj, $_COOKIE["remember_token"]);
    $mydb->closeConn($connobj);

    if ($uid) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $uid;
        header("Location: profile_control.php");
        exit();
    } else {
        setcookie("remember_token", "", time() - 3600, "/");
    }
}

// ---- Normal login POST ----
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $role     = trim($_POST["role"] ?? "student");
    $login_id = trim($_POST["login_id"] ?? "");
    $password = $_POST["login_password"] ?? "";
    $remember = isset($_POST["remember"]);

    if ($login_id === "") {
        $errors["login_id"] = "Please enter your Email or User ID.";
    }
    if (strlen($password) < 8) {
        $errors["login_password"] = "Password must be at least 8 characters long!";
    }
    if (!in_array($role, ["student", "teacher", "alumni", "admin"], true)) {
        $errors["role"] = "Invalid role selected.";
    }

    if (empty($errors)) {

        $mydb    = new mydb();
        $connobj = $mydb->openConn();

        $userId = false;

        if ($role === "student") {
            $userId = $mydb->checkStudentLogin($connobj, $login_id, $password);
        } elseif ($role === "teacher") {
            $userId = $mydb->checkLogin($connobj, $login_id, $password) ? true : false;
        }

        if ($userId) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $userId;
            $_SESSION["role"]    = $role;
            $_SESSION["email"]   = $login_id;

            if ($remember) {
                $raw = $mydb->createRememberToken($connobj, (int)$userId, 30);
                setcookie("remember_token", $raw, [
                    "expires"  => time() + 30 * 86400,
                    "path"     => "/",
                    "secure"   => isset($_SERVER["HTTPS"]),
                    "httponly" => true,
                    "samesite" => "Lax",
                ]);
            }

            $mydb->closeConn($connobj);
            header("Location: profile_control.php");
            exit();
        } else {
            $errors["login"] = "Invalid email or password.";
            $mydb->closeConn($connobj);
        }
    }
}

// ---- View last ----
include __DIR__ . "/../view/login.php";
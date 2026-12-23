<?php
include "../model/db.php";
session_start();

if (isset($_POST["login"])) {

    $email    = trim($_POST["login_id"]       ?? "");
    $password = $_POST["login_password"]      ?? "";
    $remember = isset($_POST["remember"]);

    if (empty($email)) {
        echo "Email or ID cannot be empty";
    } elseif (strlen($password) < 8) {
        echo "Password must be at least 8 characters long!";
    } else {
        $mydb    = new mydb();
        $conobj  = $mydb->openConn();
        $student = $mydb->checkLogin($conobj, "student", $email, $password);

        if ($student !== false) {
            $_SESSION["email"]       = $student["student_email"];
            $_SESSION["student_id"]  = $student["id"];
            $_SESSION["student_name"]= $student["student_name"];

            /* Remember-me cookie (30 days) */
            if ($remember) {
                setcookie("remember_email", $student["student_email"],
                          time() + (30 * 24 * 60 * 60), "/");
            }

            $mydb->closeConn($conobj);
            header("Location: ../view/profile.php");
            exit();
        } else {
            $mydb->closeConn($conobj);
            echo "Invalid credentials — user does not exist or password is wrong.";
        }
    }
}
?>

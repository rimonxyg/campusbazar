<?php
include "../model/db.php";
session_start();

if (!isset($_SESSION["email"])) {
    header("Location: ../view/login.php");
    exit();
}

$id = $name = $email = $phone = $department = $semester = $intent = $filename = "";

$mydb   = new mydb();
$conobj = $mydb->openConn();
$result = $mydb->getStudentByEmail($conobj, "student", $_SESSION["email"]);

if ($result && $result->num_rows > 0) {
    $row        = $result->fetch_assoc();
    $id         = $row["id"];
    $name       = $row["student_name"];
    $email      = $row["student_email"];
    $phone      = $row["phone"];
    $department = $row["department"];
    $semester   = $row["current_semester"];
    $intent     = $row["intent"];
    $filename   = $row["filename"];
}

/* ---------- UPDATE ---------- */
if (isset($_POST["update"])) {

    $newName  = trim($_POST["student_name"] ?? $name);
    $newEmail = trim($_POST["student_email"] ?? $email);
    $newPhone = trim($_POST["phone"] ?? $phone);
    $newDept  = trim($_POST["department"] ?? $department);
    $newSem   = trim($_POST["current_semester"] ?? $semester);
    $newIntent= trim($_POST["intent"] ?? $intent);

    if (empty($_FILES["myfile"]["name"])) {
        $newfilename = $filename;
    } else {
        $allowed = ["jpg","jpeg","png","gif"];
        $ext     = strtolower(pathinfo($_FILES["myfile"]["name"], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) {
            echo "Invalid image type";
            exit();
        }
        if (!is_dir("../uploads")) { @mkdir("../uploads", 0775, true); }
        $newfilename = "../uploads/" . time() . "_" . basename($_FILES["myfile"]["name"]);
        move_uploaded_file($_FILES["myfile"]["tmp_name"], $newfilename);
    }

    $mydb2   = new mydb();
    $conobj2 = $mydb2->openConn();

    $ok = $mydb2->updateStudentByID(
        $conobj2, "student",
        $newName, $newEmail, $newPhone,
        $newDept, $newSem, $newIntent,
        $newfilename, $id
    );

    $mydb2->closeConn($conobj2);

    if ($ok) {
        header("Location: ../view/viewaccount.php");
        exit();
    } else {
        echo "Not updated: " . $conobj2->error;
    }
}

/* ---------- DELETE ACCOUNT ---------- */
if (isset($_POST["delete"])) {
    $mydb3   = new mydb();
    $conobj3 = $mydb3->openConn();
    $mydb3->deleteStudentByID($conobj3, "student", $id);
    $mydb3->closeConn($conobj3);

    /* Log out + delete session */
    session_destroy();
    header("Location: ../view/login.php");
    exit();
}
?>

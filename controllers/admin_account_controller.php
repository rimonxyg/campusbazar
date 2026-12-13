<?php
// ============================================================
// CampusBazar — My Account control (Read + Update)
// Included at the top of views/admin_account.php
// ============================================================
require_once __DIR__ . "/admin_auth.php";
require_once __DIR__ . "/../models/AdminModel.php";
requireAdmin();

$id = $_SESSION["admin_db_id"];
$adminId = $name = $email = $phone = $role = $filename = "";
$nameError = $emailError = $phoneError = $photoError = "";
$successMsg = $dbError = "";
$hasError = false;

// ---------- Read: load this admin from the database ----------
$db = new Database();
$model = new AdminModel();
$conn = $db->openConn();
$result = $model->getById($conn, $id);
if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $adminId = $row["admin_id"];
    $name = $row["name"];
    $email = $row["email"];
    $phone = $row["phone"];
    $role = $row["role"];
    $filename = $row["filename"];
} else {
    // the account no longer exists: log out
    $db->closeConn($conn);
    header("Location: ../controllers/admin_logout_controller.php");
    exit;
}

if (isset($_GET["updated"])) {
    $successMsg = "Your account was updated successfully.";
}

// ---------- Update ----------
if (isset($_POST["update"])) {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    if (empty($name)) {
        $nameError = "Please enter your full name.";
        $hasError = true;
    } elseif (strlen($name) < 3) {
        $nameError = "Name must be at least 3 characters long.";
        $hasError = true;
    }

    if (empty($email)) {
        $emailError = "Please enter your email address.";
        $hasError = true;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Please enter a valid email address.";
        $hasError = true;
    } elseif ($model->isTaken($conn, "email", $email, $id)) {
        $emailError = "This email is already used by another admin.";
        $hasError = true;
    }

    if (empty($phone)) {
        $phoneError = "Please enter your phone number.";
        $hasError = true;
    } elseif (!preg_match("/^01[0-9]{9}$/", $phone)) {
        $phoneError = "Phone must be 11 digits and start with 01.";
        $hasError = true;
    }

    // Photo is optional: keep the old one if nothing is chosen
    $newfilename = $filename;
    if (!empty($_FILES["myfile"]["name"])) {
        $allowedTypes = ["jpg", "jpeg", "png", "gif", "webp"];
        $ext = strtolower(pathinfo($_FILES["myfile"]["name"], PATHINFO_EXTENSION));

        if ($_FILES["myfile"]["error"] !== UPLOAD_ERR_OK) {
            $photoError = "The photo could not be uploaded. Please try again.";
            $hasError = true;
        } elseif (!in_array($ext, $allowedTypes)) {
            $photoError = "Photo must be a JPG, PNG, GIF or WEBP image.";
            $hasError = true;
        } elseif ($_FILES["myfile"]["size"] > 2 * 1024 * 1024) {
            $photoError = "Photo must be smaller than 2 MB.";
            $hasError = true;
        } elseif (getimagesize($_FILES["myfile"]["tmp_name"]) === false) {
            $photoError = "The selected file is not a real image.";
            $hasError = true;
        } elseif (!$hasError) {
            $newfilename = "../uploads/admins/" . time() . "_" . $id . "." . $ext;
            if (!move_uploaded_file($_FILES["myfile"]["tmp_name"], __DIR__ . "/" . $newfilename)) {
                $photoError = "The photo could not be saved on the server.";
                $hasError = true;
                $newfilename = $filename;
            }
        }
    }

    if (!$hasError) {
        if ($model->update($conn, $id, $name, $email, $phone, $newfilename)) {
            $_SESSION["admin_name"] = $name;
            $db->closeConn($conn);
            header("Location: ../views/admin_account.php?updated=1");
            exit;
        } else {
            $dbError = "Your account was not updated: " . $conn->error;
        }
    }
}

$db->closeConn($conn);

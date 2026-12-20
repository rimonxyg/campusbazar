<?php
// ============================================================
// CampusBazar — Faculty controller
// List/search (Read), Add (Create) and Edit (Update) faculty.
// Delete is done with AJAX in admin_ajax_controller.php
// ============================================================
require_once __DIR__ . "/admin_auth.php";
require_once __DIR__ . "/../models/FacultyModel.php";
requireAdmin();

$db = new Database();
$conn = $db->openConn();
$model = new FacultyModel();

// ---------- Read: list + search ----------
$search = trim($_GET["q"] ?? "");
$facultyList = $model->search($conn, $search);

$notFoundMsg = isset($_GET["notfound"]) ? "That faculty member was not found." : "";

// ---------- Add / Edit form ----------
$editId = (int) ($_GET["id"] ?? 0);
$isEdit = $editId > 0;

$facultyId = $name = $email = $phone = $department = $designation = "";
$facultyIdError = $nameError = $emailError = $phoneError = $departmentError = $designationError = "";
$successMsg = $dbError = "";
$hasError = false;

if (isset($_GET["saved"])) {
    $successMsg = $_GET["saved"] === "added" ? "Faculty member added successfully." : "Faculty member updated successfully.";
}

if ($isEdit && !isset($_POST["submit"])) {
    $row = $model->getById($conn, $editId);
    if ($row !== null) {
        $facultyId = $row["faculty_id"];
        $name = $row["name"];
        $email = $row["email"];
        $phone = $row["phone"];
        $department = $row["department"];
        $designation = $row["designation"];
    } else {
        $db->closeConn($conn);
        header("Location: ../views/admin_faculty.php?notfound=1");
        exit;
    }
}

if (isset($_POST["submit"])) {
    $facultyId = strtoupper(trim($_POST["facultyId"] ?? ""));
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $designation = trim($_POST["designation"] ?? "");

    if (empty($facultyId)) {
        $facultyIdError = "Please enter the Faculty ID.";
        $hasError = true;
    } elseif (!preg_match("/^T-[0-9]{4}$/", $facultyId)) {
        $facultyIdError = "Faculty ID must look like T-1042.";
        $hasError = true;
    } elseif ($model->isTaken($conn, "faculty_id", $facultyId, $editId)) {
        $facultyIdError = "This Faculty ID already exists.";
        $hasError = true;
    }

    if (empty($name)) {
        $nameError = "Please enter the faculty member's name.";
        $hasError = true;
    } elseif (!preg_match("/^[a-zA-Z .\-]{3,100}$/", $name)) {
        $nameError = "Name must be at least 3 letters (letters, spaces, dot, dash).";
        $hasError = true;
    }

    if (empty($email)) {
        $emailError = "Please enter an email address.";
        $hasError = true;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Please enter a valid email address.";
        $hasError = true;
    } elseif ($model->isTaken($conn, "email", $email, $editId)) {
        $emailError = "This email is already used by another faculty member.";
        $hasError = true;
    }

    if (!preg_match("/^01[0-9]{9}$/", $phone)) {
        $phoneError = "Phone must be 11 digits and start with 01.";
        $hasError = true;
    }

    if (!in_array($department, $DEPARTMENTS)) {
        $departmentError = "Please select a department.";
        $hasError = true;
    }

    if (!in_array($designation, $DESIGNATIONS)) {
        $designationError = "Please select a designation.";
        $hasError = true;
    }

    if (!$hasError) {
        if ($isEdit) {
            $ok = $model->update($conn, $editId, $facultyId, $name, $email, $phone, $department, $designation);
            $target = "admin_faculty_form.php?id=" . $editId . "&saved=updated";
        } else {
            $ok = $model->insert($conn, $facultyId, $name, $email, $phone, $department, $designation);
            $target = "admin_faculty_form.php?saved=added";
        }
        if ($ok) {
            $db->closeConn($conn);
            header("Location: ../views/" . $target);
            exit;
        }
        $dbError = "Could not save the faculty member: " . $db->lastError($conn);
    }
}

$db->closeConn($conn);

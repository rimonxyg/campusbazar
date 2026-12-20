<?php
// ============================================================
// CampusBazar — Student controller
// List/search (Read), Add (Create) and Edit (Update) students.
// Delete is done with AJAX in admin_ajax_controller.php
// ============================================================
require_once __DIR__ . "/admin_auth.php";
require_once __DIR__ . "/../models/StudentModel.php";
requireAdmin();

$db = new Database();
$conn = $db->openConn();
$model = new StudentModel();

// ---------- Read: list + search (also works without JavaScript) ----------
$search = trim($_GET["q"] ?? "");
$students = $model->search($conn, $search);

$notFoundMsg = isset($_GET["notfound"]) ? "That student was not found." : "";

// ---------- Add / Edit form ----------
$editId = (int) ($_GET["id"] ?? 0);
$isEdit = $editId > 0;

$studentId = $name = $email = $phone = $gender = $department = $cgpa = "";
$studentIdError = $nameError = $emailError = $phoneError = $genderError = $departmentError = $cgpaError = "";
$successMsg = $dbError = "";
$hasError = false;

if (isset($_GET["saved"])) {
    $successMsg = $_GET["saved"] === "added" ? "Student added successfully." : "Student updated successfully.";
}

// Edit: load the student into the form
if ($isEdit && !isset($_POST["submit"])) {
    $row = $model->getById($conn, $editId);
    if ($row !== null) {
        $studentId = $row["student_id"];
        $name = $row["name"];
        $email = $row["email"];
        $phone = $row["phone"];
        $gender = $row["gender"];
        $department = $row["department"];
        $cgpa = $row["cgpa"];
    } else {
        $db->closeConn($conn);
        header("Location: ../views/admin_students.php?notfound=1");
        exit;
    }
}

if (isset($_POST["submit"])) {
    $studentId = trim($_POST["studentId"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $cgpa = trim($_POST["cgpa"] ?? "");

    if (empty($studentId)) {
        $studentIdError = "Please enter the Student ID.";
        $hasError = true;
    } elseif (!preg_match("/^[0-9]{2}-[0-9]{5}-[0-9]$/", $studentId)) {
        $studentIdError = "Student ID must look like 22-47811-1.";
        $hasError = true;
    } elseif ($model->isTaken($conn, "student_id", $studentId, $editId)) {
        $studentIdError = "This Student ID already exists.";
        $hasError = true;
    }

    if (empty($name)) {
        $nameError = "Please enter the student's name.";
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
        $emailError = "This email is already used by another student.";
        $hasError = true;
    }

    if (!preg_match("/^01[0-9]{9}$/", $phone)) {
        $phoneError = "Phone must be 11 digits and start with 01.";
        $hasError = true;
    }

    if (!in_array($gender, $GENDERS)) {
        $genderError = "Please select a gender.";
        $hasError = true;
    }

    if (!in_array($department, $DEPARTMENTS)) {
        $departmentError = "Please select a department.";
        $hasError = true;
    }

    if ($cgpa === "" || !is_numeric($cgpa) || $cgpa < 0 || $cgpa > 4) {
        $cgpaError = "CGPA must be a number from 0.00 to 4.00.";
        $hasError = true;
    }

    if (!$hasError) {
        if ($isEdit) {
            $ok = $model->update($conn, $editId, $studentId, $name, $email, $phone, $gender, $department, (float) $cgpa);
            $target = "admin_student_form.php?id=" . $editId . "&saved=updated";
        } else {
            $ok = $model->insert($conn, $studentId, $name, $email, $phone, $gender, $department, (float) $cgpa);
            $target = "admin_student_form.php?saved=added";
        }
        if ($ok) {
            $db->closeConn($conn);
            header("Location: ../views/" . $target);
            exit;
        }
        $dbError = "Could not save the student: " . $db->lastError($conn);
    }
}

$db->closeConn($conn);

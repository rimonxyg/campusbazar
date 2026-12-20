<?php
// ============================================================
// CampusBazar — Course controller
// List/search (Read), Add (Create) and Edit (Update) courses.
// Delete is done with AJAX in admin_ajax_controller.php
// ============================================================
require_once __DIR__ . "/admin_auth.php";
require_once __DIR__ . "/../models/CourseModel.php";
require_once __DIR__ . "/../models/FacultyModel.php";
requireAdmin();

$db = new Database();
$conn = $db->openConn();
$model = new CourseModel();
$facultyModel = new FacultyModel();

// ---------- Read: list + search ----------
$search = trim($_GET["q"] ?? "");
$courses = $model->search($conn, $search);

// Faculty list for the "Assigned Faculty" dropdown
$facultyOptions = [];
foreach ($facultyModel->getAllForDropdown($conn) as $f) {
    $facultyOptions[$f["id"]] = $f["name"] . " (" . $f["faculty_id"] . ")";
}

$notFoundMsg = isset($_GET["notfound"]) ? "That course was not found." : "";

// ---------- Add / Edit form ----------
$editId = (int) ($_GET["id"] ?? 0);
$isEdit = $editId > 0;

$courseCode = $title = $credit = $department = $facultyId = "";
$courseCodeError = $titleError = $creditError = $departmentError = $facultyIdError = "";
$successMsg = $dbError = "";
$hasError = false;

if (isset($_GET["saved"])) {
    $successMsg = $_GET["saved"] === "added" ? "Course added successfully." : "Course updated successfully.";
}

if ($isEdit && !isset($_POST["submit"])) {
    $row = $model->getById($conn, $editId);
    if ($row !== null) {
        $courseCode = $row["course_code"];
        $title = $row["title"];
        $credit = $row["credit"];
        $department = $row["department"];
        $facultyId = (string) $row["faculty_id"];
    } else {
        $db->closeConn($conn);
        header("Location: ../views/admin_courses.php?notfound=1");
        exit;
    }
}

if (isset($_POST["submit"])) {
    $courseCode = strtoupper(trim($_POST["courseCode"] ?? ""));
    $title = trim($_POST["title"] ?? "");
    $credit = trim($_POST["credit"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $facultyId = trim($_POST["facultyId"] ?? "");

    if (empty($courseCode)) {
        $courseCodeError = "Please enter the course code.";
        $hasError = true;
    } elseif (!preg_match("/^[A-Z]{3} [0-9]{4}$/", $courseCode)) {
        $courseCodeError = "Course code must look like CSE 2103.";
        $hasError = true;
    } elseif ($model->isTaken($conn, "course_code", $courseCode, $editId)) {
        $courseCodeError = "This course code already exists.";
        $hasError = true;
    }

    if (empty($title)) {
        $titleError = "Please enter the course title.";
        $hasError = true;
    } elseif (strlen($title) < 3) {
        $titleError = "Title must be at least 3 characters long.";
        $hasError = true;
    }

    if (!in_array($credit, ["1", "2", "3", "4"], true)) {
        $creditError = "Credit must be 1, 2, 3 or 4.";
        $hasError = true;
    }

    if (!in_array($department, $DEPARTMENTS)) {
        $departmentError = "Please select a department.";
        $hasError = true;
    }

    // Faculty is optional ("" = not assigned) but must exist if chosen
    if ($facultyId !== "" && !array_key_exists((int) $facultyId, $facultyOptions)) {
        $facultyIdError = "Please choose a faculty member from the list.";
        $hasError = true;
    }

    if (!$hasError) {
        $fid = ($facultyId === "") ? null : (int) $facultyId;
        if ($isEdit) {
            $ok = $model->update($conn, $editId, $courseCode, $title, (int) $credit, $department, $fid);
            $target = "admin_course_form.php?id=" . $editId . "&saved=updated";
        } else {
            $ok = $model->insert($conn, $courseCode, $title, (int) $credit, $department, $fid);
            $target = "admin_course_form.php?saved=added";
        }
        if ($ok) {
            $db->closeConn($conn);
            header("Location: ../views/" . $target);
            exit;
        }
        $dbError = "Could not save the course: " . $db->lastError($conn);
    }
}

$db->closeConn($conn);

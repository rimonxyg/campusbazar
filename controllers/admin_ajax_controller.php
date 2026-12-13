<?php
// ============================================================
// CampusBazar — AJAX controller (answers in JSON)
//   GET  ?action=stats            dashboard statistics
//   GET  ?action=search_students&q=...   live student search
//   GET  ?action=search_faculty&q=...    live faculty search
//   GET  ?action=search_courses&q=...    live course search
//   POST action=delete, entity=student|faculty|course, id=...
// ============================================================
require_once __DIR__ . "/admin_auth.php";
require_once __DIR__ . "/../models/AdminModel.php";
require_once __DIR__ . "/../models/StudentModel.php";
require_once __DIR__ . "/../models/FacultyModel.php";
require_once __DIR__ . "/../models/CourseModel.php";

header("Content-Type: application/json");
requireAdminJson(); // unauthorized access restriction for AJAX too

function sendJson($data)
{
    echo json_encode($data);
    exit;
}

function allRows($result)
{
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

$action = $_POST["action"] ?? ($_GET["action"] ?? "");

$db = new Database();
$conn = $db->openConn();

// ---------- Dashboard statistics ----------
if ($action === "stats") {
    $adminModel = new AdminModel();
    $studentModel = new StudentModel();
    $facultyModel = new FacultyModel();
    $courseModel = new CourseModel();

    $data = [
        "success"      => true,
        "students"     => (int) $studentModel->countAll($conn),
        "faculty"      => (int) $facultyModel->countAll($conn),
        "courses"      => (int) $courseModel->countAll($conn),
        "admins"       => (int) $adminModel->countAll($conn),
        "byDepartment" => allRows($studentModel->countByDepartment($conn)),
        "updatedAt"    => date("h:i:s A"),
    ];
    $db->closeConn($conn);
    sendJson($data);
}

// ---------- Live search ----------
if ($action === "search_students" || $action === "search_faculty" || $action === "search_courses") {
    $q = trim($_GET["q"] ?? "");
    if (strlen($q) > 50) {
        $db->closeConn($conn);
        sendJson(["success" => false, "message" => "Search text is too long."]);
    }

    if ($action === "search_students") {
        $model = new StudentModel();
    } elseif ($action === "search_faculty") {
        $model = new FacultyModel();
    } else {
        $model = new CourseModel();
    }
    $rows = allRows($model->search($conn, $q));
    $db->closeConn($conn);
    sendJson(["success" => true, "count" => count($rows), "rows" => $rows]);
}

// ---------- Delete without page reload ----------
if ($action === "delete") {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        $db->closeConn($conn);
        sendJson(["success" => false, "message" => "Delete must be sent with POST."]);
    }

    $entity = $_POST["entity"] ?? "";
    $id = $_POST["id"] ?? "";

    if (!preg_match("/^[0-9]+$/", $id)) {
        $db->closeConn($conn);
        sendJson(["success" => false, "message" => "Invalid ID."]);
    }

    if ($entity === "student") {
        $model = new StudentModel();
    } elseif ($entity === "faculty") {
        $model = new FacultyModel();
    } elseif ($entity === "course") {
        $model = new CourseModel();
    } else {
        $db->closeConn($conn);
        sendJson(["success" => false, "message" => "Invalid item type."]);
    }

    $deleted = $model->delete($conn, (int) $id);
    $db->closeConn($conn);
    if ($deleted) {
        sendJson(["success" => true, "message" => ucfirst($entity) . " deleted."]);
    }
    sendJson(["success" => false, "message" => ucfirst($entity) . " not found (maybe already deleted)."]);
}

$db->closeConn($conn);
http_response_code(400);
sendJson(["success" => false, "message" => "Unknown action."]);

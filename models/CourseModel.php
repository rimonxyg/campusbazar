<?php
// ============================================================
// CampusBazar — Course model: CRUD on the `courses` table
// ============================================================
require_once __DIR__ . "/Database.php";

class CourseModel
{
    // Create ($facultyId may be null = no faculty assigned)
    function insert($conn, $courseCode, $title, $credit, $department, $facultyId)
    {
        $stmt = $conn->prepare("INSERT INTO courses (course_code, title, credit, department, faculty_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisi", $courseCode, $title, $credit, $department, $facultyId);
        return $stmt->execute();
    }

    // Read: courses with the assigned faculty's name
    function search($conn, $keyword)
    {
        $like = "%" . $keyword . "%";
        $stmt = $conn->prepare("SELECT c.*, f.name AS faculty_name FROM courses c
            LEFT JOIN faculty f ON c.faculty_id = f.id
            WHERE c.course_code LIKE ? OR c.title LIKE ? OR c.department LIKE ? OR f.name LIKE ?
            ORDER BY c.course_code");
        $stmt->bind_param("ssss", $like, $like, $like, $like);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    function getById($conn, $id)
    {
        $stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc(); // one row, or null if not found
    }

    function isTaken($conn, $column, $value, $exceptId)
    {
        $stmt = $conn->prepare("SELECT id FROM courses WHERE $column = ? AND id <> ?");
        $stmt->bind_param("si", $value, $exceptId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    // Update
    function update($conn, $id, $courseCode, $title, $credit, $department, $facultyId)
    {
        $stmt = $conn->prepare("UPDATE courses SET course_code = ?, title = ?, credit = ?, department = ?, faculty_id = ? WHERE id = ?");
        $stmt->bind_param("ssisii", $courseCode, $title, $credit, $department, $facultyId, $id);
        return $stmt->execute();
    }

    // Delete
    function delete($conn, $id)
    {
        $stmt = $conn->prepare("DELETE FROM courses WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    function countAll($conn)
    {
        return $conn->query("SELECT COUNT(*) AS total FROM courses")->fetch_assoc()["total"];
    }
}

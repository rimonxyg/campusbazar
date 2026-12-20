<?php
// ============================================================
// CampusBazar — Student model: CRUD on the `students` table
// ============================================================
require_once __DIR__ . "/Database.php";

class StudentModel
{
    // Create
    function insert($conn, $studentId, $name, $email, $phone, $gender, $department, $cgpa)
    {
        $stmt = $conn->prepare("INSERT INTO students (student_id, name, email, phone, gender, department, cgpa) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssd", $studentId, $name, $email, $phone, $gender, $department, $cgpa);
        return $stmt->execute();
    }

    // Read: all students, or only those matching the search text
    function search($conn, $keyword)
    {
        $like = "%" . $keyword . "%";
        $stmt = $conn->prepare("SELECT * FROM students
            WHERE student_id LIKE ? OR name LIKE ? OR email LIKE ? OR department LIKE ?
            ORDER BY id DESC");
        $stmt->bind_param("ssss", $like, $like, $like, $like);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    function getById($conn, $id)
    {
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc(); // one row, or null if not found
    }

    // Is this value already used by another student? ($column is fixed by the code)
    function isTaken($conn, $column, $value, $exceptId)
    {
        $stmt = $conn->prepare("SELECT id FROM students WHERE $column = ? AND id <> ?");
        $stmt->bind_param("si", $value, $exceptId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    // Update
    function update($conn, $id, $studentId, $name, $email, $phone, $gender, $department, $cgpa)
    {
        $stmt = $conn->prepare("UPDATE students SET student_id = ?, name = ?, email = ?, phone = ?, gender = ?, department = ?, cgpa = ? WHERE id = ?");
        $stmt->bind_param("ssssssdi", $studentId, $name, $email, $phone, $gender, $department, $cgpa, $id);
        return $stmt->execute();
    }

    // Delete
    function delete($conn, $id)
    {
        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    function countAll($conn)
    {
        return $conn->query("SELECT COUNT(*) AS total FROM students")->fetch_assoc()["total"];
    }

    function countByDepartment($conn)
    {
        return $conn->query("SELECT department, COUNT(*) AS total FROM students GROUP BY department ORDER BY total DESC")->fetch_all(MYSQLI_ASSOC);
    }
}

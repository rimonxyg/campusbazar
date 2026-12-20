<?php
// ============================================================
// CampusBazar — Faculty model: CRUD on the `faculty` table
// ============================================================
require_once __DIR__ . "/Database.php";

class FacultyModel
{
    // Create
    function insert($conn, $facultyId, $name, $email, $phone, $department, $designation)
    {
        $stmt = $conn->prepare("INSERT INTO faculty (faculty_id, name, email, phone, department, designation) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $facultyId, $name, $email, $phone, $department, $designation);
        return $stmt->execute();
    }

    // Read: all faculty, or only those matching the search text
    function search($conn, $keyword)
    {
        $like = "%" . $keyword . "%";
        $stmt = $conn->prepare("SELECT * FROM faculty
            WHERE faculty_id LIKE ? OR name LIKE ? OR email LIKE ? OR department LIKE ? OR designation LIKE ?
            ORDER BY id DESC");
        $stmt->bind_param("sssss", $like, $like, $like, $like, $like);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    function getById($conn, $id)
    {
        $stmt = $conn->prepare("SELECT * FROM faculty WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc(); // one row, or null if not found
    }

    // For the "Assigned Faculty" dropdown on the course form
    function getAllForDropdown($conn)
    {
        return $conn->query("SELECT id, faculty_id, name FROM faculty ORDER BY name")->fetch_all(MYSQLI_ASSOC);
    }

    function isTaken($conn, $column, $value, $exceptId)
    {
        $stmt = $conn->prepare("SELECT id FROM faculty WHERE $column = ? AND id <> ?");
        $stmt->bind_param("si", $value, $exceptId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    // Update
    function update($conn, $id, $facultyId, $name, $email, $phone, $department, $designation)
    {
        $stmt = $conn->prepare("UPDATE faculty SET faculty_id = ?, name = ?, email = ?, phone = ?, department = ?, designation = ? WHERE id = ?");
        $stmt->bind_param("ssssssi", $facultyId, $name, $email, $phone, $department, $designation, $id);
        return $stmt->execute();
    }

    // Delete (courses taught by this faculty keep existing, their faculty becomes empty)
    function delete($conn, $id)
    {
        $stmt = $conn->prepare("DELETE FROM faculty WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    function countAll($conn)
    {
        return $conn->query("SELECT COUNT(*) AS total FROM faculty")->fetch_assoc()["total"];
    }
}

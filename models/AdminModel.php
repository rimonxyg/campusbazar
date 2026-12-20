<?php
// ============================================================
// CampusBazar — Admin model: queries on the `admin` table
// All queries use prepared statements.
// ============================================================
require_once __DIR__ . "/Database.php";

class AdminModel
{
    function getByLogin($conn, $loginId)
    {
        $stmt = $conn->prepare("SELECT * FROM admin WHERE admin_id = ? OR email = ?");
        $stmt->bind_param("ss", $loginId, $loginId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc(); // one row, or null if not found
    }

    function getById($conn, $id)
    {
        $stmt = $conn->prepare("SELECT * FROM admin WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc(); // one row, or null if not found
    }

    // Is this value already used by another admin? ($column is fixed by the code, never user input)
    function isTaken($conn, $column, $value, $exceptId)
    {
        $stmt = $conn->prepare("SELECT id FROM admin WHERE $column = ? AND id <> ?");
        $stmt->bind_param("si", $value, $exceptId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    function insert($conn, $adminId, $name, $email, $phone, $role, $password)
    {
        $stmt = $conn->prepare("INSERT INTO admin (admin_id, name, email, phone, role, password) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $adminId, $name, $email, $phone, $role, $password);
        return $stmt->execute();
    }

    function update($conn, $id, $name, $email, $phone, $filename)
    {
        $stmt = $conn->prepare("UPDATE admin SET name = ?, email = ?, phone = ?, filename = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $name, $email, $phone, $filename, $id);
        return $stmt->execute();
    }

    function countAll($conn)
    {
        return $conn->query("SELECT COUNT(*) AS total FROM admin")->fetch_assoc()["total"];
    }
}

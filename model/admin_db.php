<?php
// ============================================================
// CampusBazar — Admin database model (mysqli)
// Database: campusbazar (import campusbazar_admin.sql first)
// All queries use prepared statements (safe from SQL injection).
// ============================================================
class AdminDB
{
    function openConn()
    {
        $conn = new mysqli("localhost", "root", "", "campusbazar");
        if ($conn->connect_error) {
            die("Database connection failed: " . $conn->connect_error);
        }
        return $conn;
    }

    // Add a new admin (password must already be hashed)
    function insertAdmin($conn, $table, $adminId, $name, $email, $phone, $role, $password)
    {
        $stmt = $conn->prepare("INSERT INTO $table (admin_id, name, email, phone, role, password) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $adminId, $name, $email, $phone, $role, $password);
        return $stmt->execute();
    }

    // Find an admin by Admin ID or email (used for login)
    function getAdminByLogin($conn, $table, $loginId)
    {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE admin_id = ? OR email = ?");
        $stmt->bind_param("ss", $loginId, $loginId);
        $stmt->execute();
        return $stmt->get_result();
    }

    // Get one admin by database id (used for My Account)
    function getAdminById($conn, $table, $id)
    {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    // Is this Admin ID or email already used by another admin?
    function isTaken($conn, $table, $column, $value, $exceptId)
    {
        $stmt = $conn->prepare("SELECT id FROM $table WHERE $column = ? AND id <> ?");
        $stmt->bind_param("si", $value, $exceptId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    // Update an admin's own account details
    function updateAdminById($conn, $table, $name, $email, $phone, $filename, $id)
    {
        $stmt = $conn->prepare("UPDATE $table SET name = ?, email = ?, phone = ?, filename = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $name, $email, $phone, $filename, $id);
        return $stmt->execute();
    }

    function closeConn($conn)
    {
        $conn->close();
    }
}

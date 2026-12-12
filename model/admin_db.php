<?php
// ============================================================
// CampusBazar — Admin database model (mysqli)
// NOT USED YET: the team has not created the database.
// When the DB is ready, the controls will call these methods
// instead of the demo functions in admin_demo_data.php.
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

    // Find an admin by Admin ID or email
    function getAdminByLogin($conn, $table, $loginId)
    {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE admin_id = ? OR email = ?");
        $stmt->bind_param("ss", $loginId, $loginId);
        $stmt->execute();
        return $stmt->get_result();
    }

    // Get every row of a table (users, listings, reports)
    function getAll($conn, $table)
    {
        return $conn->query("SELECT * FROM $table");
    }

    // Change the status of one row
    function updateStatus($conn, $table, $id, $status)
    {
        $stmt = $conn->prepare("UPDATE $table SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute();
    }

    function closeConn($conn)
    {
        $conn->close();
    }
}

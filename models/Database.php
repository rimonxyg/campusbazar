<?php
// ============================================================
// CampusBazar — Database model: opens and closes the MySQL connection
// Settings come from config/database.php
// ============================================================
require_once __DIR__ . "/../config/database.php";

class Database
{
    function openConn()
    {
        mysqli_report(MYSQLI_REPORT_OFF);
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            die("Database connection failed: " . $conn->connect_error
                . ". Start MySQL in XAMPP and import database/campusbazar.sql.");
        }
        $conn->set_charset("utf8mb4");
        return $conn;
    }

    // The last MySQL error message (shown when a save fails)
    function lastError($conn)
    {
        return $conn->error;
    }

    function closeConn($conn)
    {
        $conn->close();
    }
}

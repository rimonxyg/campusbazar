<?php
// ============================================================
// CampusBazar — Database connection (config)
// XAMPP default: user "root", no password, database "campusbazar".
// Import database/campusbazar.sql in phpMyAdmin first.
// ============================================================
class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "campusbazar";

    function openConn()
    {
        mysqli_report(MYSQLI_REPORT_OFF);
        $conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($conn->connect_error) {
            die("Database connection failed: " . $conn->connect_error
                . ". Start MySQL in XAMPP and import database/campusbazar.sql.");
        }
        $conn->set_charset("utf8mb4");
        return $conn;
    }

    function closeConn($conn)
    {
        $conn->close();
    }
}

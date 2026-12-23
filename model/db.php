<?php
class mydb
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $name = "wtb";

    public function openConn()
    {
        $conn = new mysqli($this->host, $this->user, $this->pass, $this->name);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        return $conn;
    }

    /* ---------- CREATE ---------- */
    public function insertStudent($conn, $table, $name, $email, $password,
                                  $aiub_id, $department, $semester, $phone,
                                  $intent, $filename)
    {
        $sql = "INSERT INTO $table
                (student_name, student_email, student_password, aiub_id,
                 department, current_semester, phone, intent, filename)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssss",
            $name, $email, $password, $aiub_id, $department,
            $semester, $phone, $intent, $filename);
        return $stmt->execute();
    }

    /* ---------- READ (login) ---------- */
    public function checkLogin($conn, $table, $email, $password)
    {
        $sql  = "SELECT * FROM $table WHERE student_email = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row["student_password"])) {
                return $row;
            }
        }
        return false;
    }

    /* ---------- READ (by email) ---------- */
    public function getStudentByEmail($conn, $table, $email)
    {
        $sql  = "SELECT * FROM $table WHERE student_email = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result();
    }

    /* ---------- READ (by ID) ---------- */
    public function getStudentByID($conn, $table, $id)
    {
        $sql  = "SELECT * FROM $table WHERE id = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    /* ---------- UPDATE ---------- */
    public function updateStudentByID($conn, $table, $name, $email,
                                      $phone, $department, $semester,
                                      $intent, $filename, $id)
    {
        $sql = "UPDATE $table SET
                  student_name=?, student_email=?, phone=?,
                  department=?, current_semester=?, intent=?, filename=?
                WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi",
            $name, $email, $phone, $department,
            $semester, $intent, $filename, $id);
        return $stmt->execute();
    }

    /* ---------- DELETE ---------- */
    public function deleteStudentByID($conn, $table, $id)
    {
        $sql  = "DELETE FROM $table WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ---------- SEARCH (AJAX JSON) ---------- */
    public function searchStudentByName($conn, $table, $key)
    {
        $sql  = "SELECT * FROM $table
                 WHERE student_name LIKE ? OR aiub_id LIKE ?
                 ORDER BY student_name ASC";
        $like = "%" . $key . "%";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $like, $like);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function closeConn($conn)
    {
        $conn->close();
    }
}
?>

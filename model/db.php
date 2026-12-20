
<?php

class mydb
{
    function openConn()
    {
        $conn = new mysqli("localhost", "root", "", "user");

        if ($conn->connect_error) {
            die("Database Connection Failed: " . $conn->connect_error);
        }

        $conn->set_charset("utf8mb4");
        return $conn;
    }

    // CREATE: Insert teacher
    function insertTeacher(
        $conn,
        $fname,
        $lname,
        $gender,
        $dob,
        $email,
        $password,
        $phone,
        $dept,
        $experience,
        $agree
    ) {
        $sql = "INSERT INTO teachers
        (fname, lname, gender, dob, email, password,
         phone, dept, experience, agree)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        if (!$stmt) { return false; }

        $stmt->bind_param(
            "ssssssssii",
            $fname,
            $lname,
            $gender,
            $dob,
            $email,
            $password,
            $phone,
            $dept,
            $experience,
            $agree
        );

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // READ: Get teacher by email
    function getTeacherByEmail($conn, $email)
    {
        $sql = "SELECT * FROM teachers WHERE email = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $stmt->close();

        return $result;
    }

    // READ: Get all teachers
    function getAllTeachers($conn)
    {
        return $conn->query("SELECT * FROM teachers ORDER BY id DESC");
    }

    // UPDATE: Update teacher information
    function updateTeacher(
        $conn,
        $id,
        $fname,
        $lname,
        $gender,
        $dob,
        $email,
        $phone,
        $dept,
        $experience
    ) {
        $sql = "UPDATE teachers SET
        fname=?, lname=?, gender=?, dob=?, email=?,
        phone=?, dept=?, experience=?
        WHERE id=?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sssssssii",
            $fname,
            $lname,
            $gender,
            $dob,
            $email,
            $phone,
            $dept,
            $experience,
            $id
        );

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // DELETE: Delete teacher
    function deleteTeacher($conn, $id)
    {
        $sql = "DELETE FROM teachers WHERE id=?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // LOGIN: Verify teacher password
    function checkLogin($conn, $email, $password)
    {
        $result = $this->getTeacherByEmail($conn, $email);

        if ($result && $result->num_rows === 1) {
            $row = $result->fetch_assoc();

            return password_verify($password, $row["password"]);
        }

        return false;
    }

    function closeConn($conn)
    {
        $conn->close();
    }
}

?>

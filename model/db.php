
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
    // =================================================
    // HOME PAGE QUERIES
    // =================================================

    // Featured semester bundles (active, type = bundle)
    function getFeaturedBundles($conn, $limit = 4)
    {
        $sql = "SELECT
                    l.id,
                    l.title,
                    l.description,
                    l.price,
                    l.condition_type,
                    l.created_at,
                    u.full_name AS seller_name,
                    u.role      AS seller_role,
                    c.name      AS category_name,
                    GROUP_CONCAT(DISTINCT co.course_code
                        ORDER BY co.course_code
                        SEPARATOR ', ') AS course_codes,
                    (SELECT li.image_url
                       FROM listing_images li
                      WHERE li.listing_id = l.id
                      ORDER BY li.sort_order ASC
                      LIMIT 1) AS primary_image
                FROM listings l
                LEFT JOIN users u       ON u.id  = l.seller_id
                LEFT JOIN categories c  ON c.id  = l.category_id
                LEFT JOIN listing_courses lc ON lc.listing_id = l.id
                LEFT JOIN courses co    ON co.id = lc.course_id
                WHERE l.status = 'active'
                  AND l.listing_type = 'bundle'
                GROUP BY l.id
                ORDER BY l.created_at DESC
                LIMIT ?";

        $stmt = $conn->prepare($sql);
        if (!$stmt) { return []; }

        $stmt->bind_param("i", $limit);
        $stmt->execute();

        $result = $stmt->get_result();
        $rows   = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        $stmt->close();

        return $rows;
    }

    // Count of active listings grouped by category name
    function getCategoryCounts($conn)
    {
        $sql = "SELECT c.name AS category_name,
                       COUNT(l.id) AS listing_count
                FROM categories c
                LEFT JOIN listings l
                       ON l.category_id = c.id
                      AND l.status = 'active'
                WHERE c.is_active = 1
                GROUP BY c.id
                ORDER BY c.name ASC";

        $result = $conn->query($sql);
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    // Most-listed course codes
    function getPopularCourses($conn, $limit = 4)
    {
        $sql = "SELECT co.course_code,
                       co.title,
                       COUNT(l.id) AS listing_count
                FROM courses co
                INNER JOIN listing_courses lc ON lc.course_id = co.id
                INNER JOIN listings l         ON l.id = lc.listing_id
                WHERE l.status = 'active'
                GROUP BY co.id
                ORDER BY listing_count DESC
                LIMIT ?";

        $stmt = $conn->prepare($sql);
        if (!$stmt) { return []; }

        $stmt->bind_param("i", $limit);
        $stmt->execute();

        $result = $stmt->get_result();
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        $stmt->close();

        return $rows;
    }

    // Home page summary stats
    function getHomeStats($conn)
    {
        $stats = [
            "total_listings" => 0,
            "total_students" => 0,
            "total_bundles"  => 0,
            "total_alumni"   => 0,
        ];

        // Active listings
        $r = $conn->query("SELECT COUNT(*) AS c FROM listings WHERE status='active'");
        if ($r) { $stats["total_listings"] = (int)$r->fetch_assoc()["c"]; }

        // Bundles
        $r = $conn->query(
            "SELECT COUNT(*) AS c FROM listings
             WHERE status='active' AND listing_type='bundle'"
        );
        if ($r) { $stats["total_bundles"] = (int)$r->fetch_assoc()["c"]; }

        // Students
        $r = $conn->query("SELECT COUNT(*) AS c FROM users WHERE role='student'");
        if ($r) { $stats["total_students"] = (int)$r->fetch_assoc()["c"]; }

        // Alumni
        $r = $conn->query("SELECT COUNT(*) AS c FROM users WHERE role='alumni'");
        if ($r) { $stats["total_alumni"] = (int)$r->fetch_assoc()["c"]; }

        return $stats;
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

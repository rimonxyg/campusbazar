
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
        $sql = "SELECT c.id,
               c.name AS category_name,
               c.slug AS category_slug,
               c.icon AS category_icon,
               COUNT(l.id) AS listing_count
                    FROM categories c
                    LEFT JOIN listings l
                        ON l.category_id = c.id
                        AND l.status = 'active'
                    WHERE c.is_active = 1
                    GROUP BY c.id
                    ORDER BY c.name ASC
                ";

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

    // =================================================
    // STUDENT METHODS (normalized: users + student_profiles)
    // =================================================

    // Look up university id by short name (e.g. 'AIUB')
    function getUniversityByShortName($conn, $shortName)
    {
        $stmt = $conn->prepare("SELECT id FROM universities WHERE short_name = ? LIMIT 1");
        if (!$stmt) { return null; }
        $stmt->bind_param("s", $shortName);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        return $row ? (int)$row["id"] : null;
    }

    // Look up department id by name within a university
    function getDepartmentByName($conn, $universityId, $name)
    {
        $stmt = $conn->prepare(
            "SELECT id FROM departments WHERE university_id = ? AND name = ? LIMIT 1"
        );
        if (!$stmt) { return null; }
        $stmt->bind_param("is", $universityId, $name);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        return $row ? (int)$row["id"] : null;
    }

    // CREATE: Insert student into users + student_profiles (transaction)
    function insertStudent(
        $conn,
        $fullName,
        $email,
        $passwordHash,
        $phone,
        $studentId,
        $universityId,
        $departmentId,
        $batch,
        $semester
    ) {
        $conn->begin_transaction();

        try {
            // 1. users row
            $sql1 = "INSERT INTO users
                     (email, password_hash, full_name, phone, role, status)
                     VALUES (?, ?, ?, ?, 'student', 'pending')";
            $stmt1 = $conn->prepare($sql1);
            if (!$stmt1) { throw new Exception("users prepare failed"); }

            $stmt1->bind_param("ssss", $email, $passwordHash, $fullName, $phone);
            if (!$stmt1->execute()) { throw new Exception("users insert failed"); }

            $userId = $conn->insert_id;
            $stmt1->close();

            // 2. student_profiles row
            $sql2 = "INSERT INTO student_profiles
                     (user_id, university_id, department_id, student_id, batch, semester)
                     VALUES (?, ?, ?, ?, ?, ?)";
            $stmt2 = $conn->prepare($sql2);
            if (!$stmt2) { throw new Exception("profiles prepare failed"); }

            $stmt2->bind_param(
                "iiisss",
                $userId,
                $universityId,
                $departmentId,
                $studentId,
                $batch,
                $semester
            );
            if (!$stmt2->execute()) { throw new Exception("profiles insert failed"); }
            $stmt2->close();

            $conn->commit();
            return true;

        } catch (Exception $e) {
            $conn->rollback();
            return false;
        }
    }

    // READ: Get student profile joined with users
    function getStudentByEmail($conn, $email)
    {
        $sql = "SELECT u.id, u.email, u.full_name, u.phone, u.role, u.status,
                       sp.university_id, sp.department_id, sp.student_id,
                       sp.batch, sp.semester
                FROM users u
                LEFT JOIN student_profiles sp ON sp.user_id = u.id
                WHERE u.email = ? AND u.role = 'student'
                LIMIT 1";

        $stmt = $conn->prepare($sql);
        if (!$stmt) { return null; }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        $stmt->close();
        return $res;
    }

    // READ: Get all students (with profile)
    function getAllStudents($conn)
    {
        $sql = "SELECT u.id, u.full_name, u.email, u.phone, u.status, u.created_at,
                       sp.student_id, sp.batch, sp.semester,
                       d.name AS department_name, un.short_name AS university
                FROM users u
                INNER JOIN student_profiles sp ON sp.user_id = u.id
                LEFT JOIN departments d  ON d.id  = sp.department_id
                LEFT JOIN universities un ON un.id = sp.university_id
                WHERE u.role = 'student'
                ORDER BY u.id DESC";

        return $conn->query($sql);
    }

    // UPDATE: Update student (users + student_profiles)
    function updateStudent(
        $conn,
        $userId,
        $fullName,
        $phone,
        $studentId,
        $universityId,
        $departmentId,
        $batch,
        $semester
    ) {
        $conn->begin_transaction();

        try {
            $s1 = $conn->prepare(
                "UPDATE users SET full_name=?, phone=? WHERE id=? AND role='student'"
            );
            $s1->bind_param("ssi", $fullName, $phone, $userId);
            $s1->execute();
            $s1->close();

            $s2 = $conn->prepare(
                "UPDATE student_profiles SET
                    student_id=?, university_id=?, department_id=?,
                    batch=?, semester=?
                 WHERE user_id=?"
            );
            $s2->bind_param(
                "siisss",
                $studentId,
                $universityId,
                $departmentId,
                $batch,
                $semester,
                $userId
            );
            $s2->execute();
            $s2->close();

            $conn->commit();
            return true;
        } catch (Exception $e) {
            $conn->rollback();
            return false;
        }
    }

    // DELETE: Delete student (cascade deletes profile)
    function deleteStudent($conn, $userId)
    {
        $stmt = $conn->prepare("DELETE FROM users WHERE id=? AND role='student'");
        $stmt->bind_param("i", $userId);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // LOGIN: Verify student credentials
    function checkStudentLogin($conn, $email, $password)
    {
        $stmt = $conn->prepare(
            "SELECT id, password_hash, status
             FROM users
             WHERE email=? AND role='student'
             LIMIT 1"
        );
        if (!$stmt) { return false; }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();

        if ($row && $row["status"] !== "blocked"
            && password_verify($password, $row["password_hash"])) {
            return (int)$row["id"];
        }
        return false;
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

    // Validate and save student avatar
    // Returns: ["ok"=>true, "filename"=>"..."] or ["ok"=>false, "error"=>"..."]
    function uploadStudentAvatar($conn, $userId, $file)
    {
        // 1. Check upload error
        if (!isset($file["error"]) || $file["error"] !== UPLOAD_ERR_OK) {
            return ["ok" => false, "error" => "File upload failed."];
        }

        // 2. Size limit (2MB)
        if ($file["size"] > 2 * 1024 * 1024) {
            return ["ok" => false, "error" => "File too large (max 2MB)."];
        }

        // 3. Extension whitelist
        $allowed = ["jpg", "jpeg", "png", "webp"];
        $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) {
            return ["ok" => false, "error" => "Only JPG, PNG, WEBP allowed."];
        }

        // 4. Real MIME check (not client header)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file["tmp_name"]);
        finfo_close($finfo);
        $allowedMimes = ["image/jpeg", "image/png", "image/webp"];
        if (!in_array($mime, $allowedMimes, true)) {
            return ["ok" => false, "error" => "Invalid image content."];
        }

        // 5. Random filename, never use user-supplied name
        $newName = bin2hex(random_bytes(16)) . "." . $ext;
        $target = __DIR__ . "/../uploads/avatars/" . $newName;

        if (!is_dir(dirname($target))) {
            mkdir(dirname($target), 0750, true);
        }

        if (!move_uploaded_file($file["tmp_name"], $target)) {
            return ["ok" => false, "error" => "Could not save file."];
        }

        // 6. Update DB
        $stmt = $conn->prepare(
            "UPDATE student_profiles SET avatar = ? WHERE user_id = ?"
        );
        $stmt->bind_param("si", $newName, $userId);
        $stmt->execute();
        $stmt->close();

        return ["ok" => true, "filename" => $newName];
    }

    function searchListingsByCourse($conn, $keyword, $limit = 8)
    {
        $sql = "SELECT l.id, l.title, l.price, l.condition_type,
                    co.course_code, co.title AS course_title
                FROM listings l
                INNER JOIN listing_courses lc ON lc.listing_id = l.id
                INNER JOIN courses co ON co.id = lc.course_id
                WHERE l.status = 'active'
                AND (co.course_code LIKE ? OR co.title LIKE ? OR l.title LIKE ?)
                ORDER BY l.created_at DESC
                LIMIT ?";

        $stmt = $conn->prepare($sql);
        $like = "%" . $keyword . "%";
        $stmt->bind_param("sssi", $like, $like, $like, $limit);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = [];
        while ($row = $res->fetch_assoc()) $rows[] = $row;
        $stmt->close();
        return $rows;
    }

    // Create remember-me token, return raw token (to put in cookie)
function createRememberToken($conn, $userId, $days = 30)
{
    $raw = bin2hex(random_bytes(32));
    $hash = hash("sha256", $raw);
    $expires = date("Y-m-d H:i:s", time() + $days * 86400);

    $stmt = $conn->prepare(
        "INSERT INTO remember_tokens (user_id, token_hash, expires_at) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("iss", $userId, $hash, $expires);
    $stmt->execute();
    $stmt->close();

    return $raw;
}

    // Validate cookie token, return user_id or null
    function validateRememberToken($conn, $raw)
    {
        $hash = hash("sha256", $raw);
        $stmt = $conn->prepare(
            "SELECT user_id FROM remember_tokens
            WHERE token_hash = ? AND expires_at > NOW() LIMIT 1"
        );
        $stmt->bind_param("s", $hash);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();

        return $row ? (int)$row["user_id"] : null;
    }
}

    function ($conn, $userId)
    {
        $sql = "SELECT u.id, u.email, u.full_name, u.phone, u.role, u.status,
                       sp.student_id, sp.batch, sp.semester,
                       sp.intent, sp.avatar,
                       d.name AS department_name,
                       un.short_name AS university
                FROM users u
                LEFT JOIN student_profiles sp ON sp.user_id = u.id
                LEFT JOIN departments d ON d.id = sp.department_id
                LEFT JOIN universities un ON un.id = sp.university_id
                WHERE u.id = ? AND u.role = 'student'
                LIMIT 1";
        $stmt = $conn->prepare($sql);
        if (!$stmt) { return null; }
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        return $row;
    }

?>

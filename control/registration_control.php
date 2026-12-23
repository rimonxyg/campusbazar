<?php
include "../model/db.php";

$nameError = $emailError = $passwordError = $confirmError =
$aiubError = $deptError = $semError = $phoneError =
$intentError = $termsError = $fileError = "";

$name = $email = $aiub_id = $department = $semester = $phone = $intent = "";
$hasError = 0;

if (isset($_POST["submit"])) {

    $name       = trim($_POST["student_name"]      ?? "");
    $email      = trim($_POST["student_email"]     ?? "");
    $password   = $_POST["student_password"]       ?? "";
    $confirm    = $_POST["confirm_password"]       ?? "";
    $aiub_id    = trim($_POST["aiub_id"]           ?? "");
    $department = trim($_POST["department"]        ?? "");
    $semester   = trim($_POST["current_semester"]  ?? "");
    $phone      = trim($_POST["phone"]             ?? "");
    $intent     = trim($_POST["intent"]            ?? "");

    /* ---------- Text validations ---------- */
    if (empty($name)) {
        $nameError = "Please enter your full name."; $hasError = 1;
    } elseif (strlen($name) < 3) {
        $nameError = "Full name must be at least 3 characters long."; $hasError = 1;
    } elseif (!preg_match("/^[a-zA-Z .]+$/", $name)) {
        $nameError = "Name may contain only letters, spaces and dots."; $hasError = 1;
    }

    if (empty($email)) {
        $emailError = "Please enter your student email."; $hasError = 1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Please enter a valid email address."; $hasError = 1;
    }

    if (empty($aiub_id)) {
        $aiubError = "Please enter your AIUB Student ID."; $hasError = 1;
    }

    if (empty($password)) {
        $passwordError = "Password is required."; $hasError = 1;
    } elseif (strlen($password) < 8) {
        $passwordError = "Password must be at least 8 characters long!"; $hasError = 1;
    }

    if ($password !== $confirm) {
        $confirmError = "Passwords do not match! Please check and re-enter."; $hasError = 1;
    }

    if (empty($department)) {
        $deptError = "Please select your academic Department."; $hasError = 1;
    } elseif (!in_array($department, ["CSE","EEE","BBA","IPE","English","Law"], true)) {
        $deptError = "Invalid department selection."; $hasError = 1;
    }

    if (empty($semester)) {
        $semError = "Please select your Current Semester."; $hasError = 1;
    } elseif (!in_array($semester, ["1","2","3","4","5","6","7","8","9"], true)) {
        $semError = "Invalid semester selection."; $hasError = 1;
    }

    if (empty($phone)) {
        $phoneError = "Please enter a valid 11-digit phone number."; $hasError = 1;
    } elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
        $phoneError = "Phone must be exactly 11 numeric digits."; $hasError = 1;
    }

    if (empty($intent)) {
        $intentError = "Please choose your marketplace role."; $hasError = 1;
    } elseif (!in_array($intent, ["buyer","seller","both"], true)) {
        $intentError = "Invalid marketplace role."; $hasError = 1;
    }

    if (!isset($_POST["terms"])) {
        $termsError = "You must agree to the Campus Code of Conduct."; $hasError = 1;
    }

    /* ---------- File upload (robust) ---------- */
    $filename = "";

    if (!isset($_FILES["myfile"]) || $_FILES["myfile"]["error"] === UPLOAD_ERR_NO_FILE) {
        $fileError = "Please upload a profile photo (JPG/PNG).";
        $hasError  = 1;
    } elseif ($_FILES["myfile"]["error"] !== UPLOAD_ERR_OK) {
        /* Map PHP upload error codes to a readable message */
        $map = [
            UPLOAD_ERR_INI_SIZE   => "File exceeds upload_max_filesize in php.ini.",
            UPLOAD_ERR_FORM_SIZE  => "File exceeds MAX_FILE_SIZE in the form.",
            UPLOAD_ERR_PARTIAL    => "File was only partially uploaded. Please retry.",
            UPLOAD_ERR_NO_FILE    => "No file was uploaded.",
            UPLOAD_ERR_NO_TMP_DIR => "Server has no temporary folder configured.",
            UPLOAD_ERR_CANT_WRITE => "Server cannot write the file to disk.",
            UPLOAD_ERR_EXTENSION  => "A PHP extension blocked the upload.",
        ];
        $code      = $_FILES["myfile"]["error"];
        $fileError = $map[$code] ?? "Upload failed (error code $code).";
        $hasError  = 1;
    } else {
        $allowed = ["jpg","jpeg","png","gif"];
        $ext     = strtolower(pathinfo($_FILES["myfile"]["name"], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed, true)) {
            $fileError = "Only JPG, PNG or GIF images are allowed.";
            $hasError  = 1;
        } elseif ($_FILES["myfile"]["size"] > 2 * 1024 * 1024) {
            $fileError = "Image size must be under 2 MB.";
            $hasError  = 1;
        } else {
            /* Build an ABSOLUTE path for move_uploaded_file() */
            $uploadDir = __DIR__ . "/../uploads/";
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0775, true);
            }

            if (!is_writable($uploadDir)) {
                $fileError = "Uploads folder is not writable. Check permissions (chmod 775 uploads).";
                $hasError  = 1;
            } else {
                $safeName  = preg_replace('/[^A-Za-z0-9._-]/', '_',
                                          basename($_FILES["myfile"]["name"]));
                $diskPath  = $uploadDir . time() . "_" . $safeName;

                /* Path stored in DB is relative to view/ so <img src> works */
                $dbPath    = "../uploads/" . time() . "_" . $safeName;

                if (!move_uploaded_file($_FILES["myfile"]["tmp_name"], $diskPath)) {
                    $fileError = "Could not move uploaded file to uploads folder.";
                    $hasError  = 1;
                } else {
                    $filename = $dbPath;   /* stored in DB: ../uploads/<ts>_<name> */
                }
            }
        }
    }

    /* ---------- Save to DB ---------- */
    if ($hasError === 0) {
        $mydb    = new mydb();
        $connobj = $mydb->openConn();

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $ok = $mydb->insertStudent(
            $connobj, "student",
            $name, $email, $hashed, $aiub_id,
            $department, $semester, $phone, $intent, $filename
        );

        $mydb->closeConn($connobj);

        if ($ok) {
            header("Location: ../view/submit.php");
            exit();
        } else {
            /* Most likely unique constraint on email or aiub_id */
            $emailError = "Email or AIUB ID already registered.";
        }
    }
}
?>

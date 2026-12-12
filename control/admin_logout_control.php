<?php
// CampusBazar — Admin logout control: clear admin session and go back to login
require_once __DIR__ . "/admin_auth.php";

unset($_SESSION["admin_id"], $_SESSION["admin_name"], $_SESSION["admin_role"]);
session_regenerate_id(true);

header("Location: ../view/admin_login.php?logout=1");
exit;

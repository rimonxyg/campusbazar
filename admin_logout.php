<?php
// CampusBazar — Admin logout: clear admin session data and go back to admin login
require "admin_auth.php";

unset($_SESSION["admin_id"], $_SESSION["admin_name"], $_SESSION["admin_role"]);
session_regenerate_id(true);

header("Location: admin_login.php?logout=1");
exit;

<?php
// CampusBazar — Admin logout control: end the session and go back to login
session_start();

if (session_destroy()) {
    header("Location: ../view/admin_login.php?logout=1");
    exit;
}

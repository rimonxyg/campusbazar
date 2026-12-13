<?php
// CampusBazar — Admin logout controller: end the session and go back to login
// (the "remember email" cookie is kept so the email is filled in next time)
session_start();
session_unset();

if (session_destroy()) {
    header("Location: ../views/admin_login.php?logout=1");
    exit;
}

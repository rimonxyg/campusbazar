<?php
// ============================================================
// CampusBazar — Dashboard controller
// The numbers on the dashboard are loaded with AJAX
// (admin_ajax_controller.php?action=stats).
// ============================================================
require_once __DIR__ . "/admin_auth.php";
requireAdmin();

$errorMsg = "";
if (isset($_GET["denied"])) {
    $errorMsg = "Only a Super Admin can add new admins.";
}

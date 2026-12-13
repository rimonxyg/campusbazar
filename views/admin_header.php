<?php
// ============================================================
// Shared top part of every logged-in admin page:
// <head>, header bar and sidebar menu.
// Set $pageTitle and $activePage before including this file.
// ============================================================
$menu = [
    "dashboard" => ["admin_dashboard.php", "Dashboard"],
    "students"  => ["admin_students.php", "Students"],
    "faculty"   => ["admin_faculty.php", "Faculty"],
    "courses"   => ["admin_courses.php", "Courses"],
    "account"   => ["admin_account.php", "My Account"],
];
if (isSuperAdmin()) {
    $menu["register"] = ["admin_register.php", "Add Admin"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBazar Admin — <?php echo htmlspecialchars($pageTitle); ?></title>
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/forms.css">
  <link rel="stylesheet" href="../css/admin/admin.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

  <!-- Navigation Header -->
  <header class="main-header">
    <div class="navbar-container">
      <a href="../index.php" class="brand-logo">
        <div class="brand-icon">CB</div>
        <div class="brand-text">
          <div class="brand-title">Campus<span>Bazar</span></div>
          <div class="brand-subtitle">Admin Panel</div>
        </div>
      </a>

      <nav>
        <ul class="nav-menu">
          <li class="nav-item"><a href="../index.php" class="nav-link">Home</a></li>
          <li class="nav-item"><a href="admin_dashboard.php" class="nav-link active">Admin Portal</a></li>
        </ul>
      </nav>

      <div class="nav-actions">
        <span class="admin-who"><?php echo htmlspecialchars($_SESSION["admin_name"]); ?> <span class="admin-badge"><?php echo htmlspecialchars($_SESSION["admin_role"]); ?></span></span>
        <a href="../controllers/admin_logout_controller.php" class="btn btn-outline">Logout</a>
      </div>
    </div>
  </header>

  <div class="dash-layout">
    <aside class="dash-sidebar">
      <div class="dash-sidebar-title">Admin Panel</div>
      <ul class="dash-menu">
        <?php foreach ($menu as $key => $item): ?>
          <li><a href="<?php echo $item[0]; ?>" class="<?php echo ($activePage === $key) ? "active" : ""; ?>"><?php echo $item[1]; ?></a></li>
        <?php endforeach; ?>
      </ul>
    </aside>

    <main class="dash-main">

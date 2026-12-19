<?php
// header.php - shared HTML head + navbar
require_once __DIR__ . '/db_connect.php';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? h($page_title) . ' - CampusBazar' : 'CampusBazar'; ?></title>
    <link rel="stylesheet" href="<?php echo h($css_path); ?>base.css">
    <link rel="stylesheet" href="<?php echo h($css_path); ?>navbar.css">
    <link rel="stylesheet" href="<?php echo h($css_path); ?>forms.css">
    <?php if (!empty($page_css)): foreach ($page_css as $css): ?>
        <link rel="stylesheet" href="<?php echo h($css); ?>">
    <?php endforeach; endif; ?>
</head>
<body>
<header class="navbar">
    <div class="container nav-container">
        <a href="<?php echo h($index_path); ?>index.php" class="logo">CampusBazar</a>
        <nav class="nav-links">
            <a href="<?php echo h($index_path); ?>index.php">Home</a>
            <?php if ($user): ?>
                <?php if ($user['role'] === 'admin'): ?>
                    <a href="<?php echo h($html_path); ?>admin.php">Admin Portal</a>
                <?php endif; ?>
                <span class="nav-user">Hi, <?php echo h($user['full_name']); ?></span>
                <a href="<?php echo h($html_path); ?>logout.php">Logout</a>
            <?php else: ?>
                <a href="<?php echo h($html_path); ?>login.php">Login</a>
                <a href="<?php echo h($html_path); ?>student_registration.php">Student</a>
                <a href="<?php echo h($html_path); ?>teacher.php">Teacher</a>
                <a href="<?php echo h($html_path); ?>alumni_registration.php">Alumni</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
<?php
$flash = get_flash();
if ($flash):
?>
    <div class="alert alert-<?php echo h($flash['type']); ?>">
        <?php echo h($flash['message']); ?>
    </div>
<?php endif; ?>

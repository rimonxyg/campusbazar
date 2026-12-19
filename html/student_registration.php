<?php
require_once __DIR__ . '/db_connect.php';

if (is_logged_in()) {
    redirect('../index.php');
}

$errors = [];
$form   = [
    'full_name'     => '',
    'email'         => '',
    'phone'         => '',
    'student_id'    => '',
    'university_id' => 0,
    'department_id' => 0,
    'batch'         => '',
    'semester'      => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $form['full_name']     = trim($_POST['full_name']     ?? '');
    $form['email']         = trim($_POST['email']         ?? '');
    $form['phone']         = trim($_POST['phone']         ?? '');
    $form['student_id']    = trim($_POST['student_id']    ?? '');
    $form['university_id'] = (int)($_POST['university_id'] ?? 0);
    $form['department_id'] = (int)($_POST['department_id'] ?? 0);
    $form['batch']         = trim($_POST['batch']         ?? '');
    $form['semester']      = trim($_POST['semester']      ?? '');
    $password              = $_POST['password']         ?? '';
    $confirm               = $_POST['confirm_password'] ?? '';

    // --- Validation ---------------------------------------------------------
    if ($form['full_name'] === '')                       $errors[] = 'Full name is required.';
    if ($form['email'] === '')                           $errors[] = 'Email is required.';
    elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL))
                                                          $errors[] = 'Invalid email format.';
    if ($form['phone'] === '')                           $errors[] = 'Phone is required.';
    if ($form['student_id'] === '')                      $errors[] = 'Student ID is required.';
    if ($form['university_id'] <= 0)                     $errors[] = 'Please select a university.';
    if ($form['department_id'] <= 0)                     $errors[] = 'Please select a department.';
    if (strlen($password) < 6)                           $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm)                          $errors[] = 'Passwords do not match.';

    // --- Duplicate email ----------------------------------------------------
    if (empty($errors)) {
        $exists = db_fetch_one(
            "SELECT id FROM users WHERE email = ?", [$form['email']], 's'
        );
        if ($exists) $errors[] = 'An account with that email already exists.';
    }

    // --- Duplicate student ID within the same university -------------------
    if (empty($errors)) {
        $dup = db_fetch_one(
            "SELECT user_id FROM student_profiles
              WHERE university_id = ? AND student_id = ?",
            [$form['university_id'], $form['student_id']], 'is'
        );
        if ($dup) $errors[] = 'That Student ID is already registered at this university.';
    }

    // --- Insert -------------------------------------------------------------
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_BCRYPT);

        mysqli_begin_transaction($conn);
        try {
            db_execute(
                "INSERT INTO users (email, password_hash, full_name, phone, role)
                 VALUES (?, ?, ?, ?, 'student')",
                [$form['email'], $hash, $form['full_name'], $form['phone']],
                'ssss'
            );
            $uid = db_last_id();

            db_execute(
                "INSERT INTO student_profiles
                    (user_id, university_id, department_id, student_id, batch, semester)
                 VALUES (?, ?, ?, ?, ?, ?)",
                [$uid, $form['university_id'], $form['department_id'],
                 $form['student_id'], $form['batch'], $form['semester']],
                'iiisss'
            );

            db_execute(
                "INSERT INTO verifications
                    (user_id, verification_type, submitted_value)
                 VALUES (?, 'student_id', ?)",
                [$uid, $form['student_id']], 'is'
            );

            mysqli_commit($conn);
            set_flash('success', 'Registration successful! Your account is pending verification.');
            redirect('login.php');
        } catch (Throwable $e) {
            mysqli_rollback($conn);
            $errors[] = 'Registration failed: ' . $e->getMessage();
        }
    }
}

$universities = get_universities();
$departments  = get_departments();

$page_title = 'Student Registration';
$page_css   = ['../css/student/student.css'];
$css_path = '../css/';
$html_path = '';
$index_path = '../';
require_once __DIR__ . '/header.php';
?>

<section class="auth-page">
    <h1>Student Registration</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?><p><?php echo h($e); ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="student_registration.php" novalidate>
        <?php echo csrf_field(); ?>
        <div class="form-group">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name"
                   value="<?php echo h($form['full_name']); ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="<?php echo h($form['email']); ?>" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone"
                   value="<?php echo h($form['phone']); ?>" required>
        </div>
        <div class="form-group">
            <label for="university_id">University</label>
            <select id="university_id" name="university_id" required>
                <option value="">— Select —</option>
                <?php foreach ($universities as $u): ?>
                    <option value="<?php echo (int)$u['id']; ?>"
                        <?php echo $form['university_id'] == $u['id'] ? 'selected' : ''; ?>>
                        <?php echo h($u['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="department_id">Department</label>
            <select id="department_id" name="department_id" required>
                <option value="">— Select —</option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?php echo (int)$d['id']; ?>"
                        <?php echo $form['department_id'] == $d['id'] ? 'selected' : ''; ?>>
                        [<?php echo h($d['univ_short']); ?>] <?php echo h($d['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="student_id">Student ID</label>
            <input type="text" id="student_id" name="student_id"
                   value="<?php echo h($form['student_id']); ?>" required>
        </div>
        <div class="form-group">
            <label for="batch">Batch</label>
            <input type="text" id="batch" name="batch"
                   value="<?php echo h($form['batch']); ?>" placeholder="e.g. 22-1">
        </div>
        <div class="form-group">
            <label for="semester">Semester</label>
            <input type="text" id="semester" name="semester"
                   value="<?php echo h($form['semester']); ?>" placeholder="e.g. Spring 2024">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required minlength="6">
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        <button type="submit" class="btn-primary">Register</button>
    </form>

    <p class="auth-links">Already registered? <a href="login.php">Login here</a>.</p>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>

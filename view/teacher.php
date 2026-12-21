
<?php
include "../control/teacher_control.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusBazar — Faculty Registration</title>
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/navbar.css">
    <link rel="stylesheet" href="../css/forms.css">
    <link rel="stylesheet" href="../css/teacher/teacher.css">
</head>
<body>
    <header class="main-header">
        <div class="navbar-container">
            <a href="index.php" class="brand-logo">
                <div class="brand-icon">CB</div>
                <div class="brand-text">
                    <div class="brand-title">Campus<span>Bazar</span></div>
                    <div class="brand-subtitle">AIUB Student Exchange</div>
                </div>
            </a>
            <nav>
                <ul class="nav-menu">
                    <li class="nav-item"><a href="../index.php" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="../controler/student_control.php" class="nav-link">Student Portal</a></li>
                    <li class="nav-item"><a href="../controler/alumni_control.php" class="nav-link">Alumni Portal</a></li>
                    <li class="nav-item"><a href="teacher.php" class="nav-link active">Faculty Portal</a></li>
                    <li class="nav-item"><a href="admin.php" class="nav-link">Admin Portal</a></li>
                </ul>
            </nav>
            <div class="nav-actions">
                <a href="login.php" class="btn btn-outline">Sign In</a>
            </div>
        </div>
    </header>

    <main class="auth-page">
        <div class="form-container">
            <div class="teacher-header-banner">
                <span class="faculty-badge">Academic Faculty Portal</span>
                <h2>Faculty Member Registration</h2>
                <p>Recommend course textbooks, share lecture materials, and support student exchanges.</p>
            </div>

            <?php if (!empty($success_msg)): ?>
                <div class="form-alert form-alert-success">
                    <strong>✓ Success!</strong>
                    <?php echo $success_msg; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="form-alert form-alert-error">
                    <strong>⚠ Please fix the following errors:</strong>
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="" method="post" id="teacherForm" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["teacher_csrf_token"]); ?>">

                <fieldset>
                    <legend>1. Faculty Information</legend>
                    <table class="form-table">
                        <tr>
                            <td><label for="fname">First Name:</label></td>
                            <td>
                                <input type="text" id="fname" name="fname" placeholder="First Name" value="<?php echo htmlspecialchars($fname); ?>" required>
                                <?php if (isset($errors["fname"])): ?>
                                    <span class="field-error"><?php echo htmlspecialchars($errors["fname"]); ?></span>
                                <?php endif; ?>
                            </td>
                            <td><label for="lname">Last Name:</label></td>
                            <td>
                                <input type="text" id="lname" name="lname" placeholder="Last Name" value="<?php echo htmlspecialchars($lname); ?>" required>
                                <?php if (isset($errors["lname"])): ?>
                                    <span class="field-error"><?php echo htmlspecialchars($errors["lname"]); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><label>Gender:</label></td>
                            <td>
                                <div class="radio-group">
                                    <div class="radio-item">
                                        <input type="radio" id="male" name="gender" value="male" <?php echo ($gender === "male") ? "checked" : ""; ?> required>
                                        <label for="male">Male</label>
                                    </div>
                                    <div class="radio-item">
                                        <input type="radio" id="female" name="gender" value="female" <?php echo ($gender === "female") ? "checked" : ""; ?>>
                                        <label for="female">Female</label>
                                    </div>
                                </div>
                                <?php if (isset($errors["gender"])): ?>
                                    <span class="field-error"><?php echo htmlspecialchars($errors["gender"]); ?></span>
                                <?php endif; ?>
                            </td>
                            <td><label for="dob">Date of Birth:</label></td>
                            <td>
                                <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($dob); ?>" required>
                                <?php if (isset($errors["dob"])): ?>
                                    <span class="field-error"><?php echo htmlspecialchars($errors["dob"]); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="email">Institutional Email:</label></td>
                            <td>
                                <input type="email" id="email" name="email" placeholder="faculty@aiub.edu" value="<?php echo htmlspecialchars($email); ?>" required>
                                <?php if (isset($errors["email"])): ?>
                                    <span class="field-error"><?php echo htmlspecialchars($errors["email"]); ?></span>
                                <?php endif; ?>
                            </td>
                            <td><label for="phone">Phone Number:</label></td>
                            <td>
                                <input type="tel" id="phone" name="phone" placeholder="017xxxxxxxx" value="<?php echo htmlspecialchars($phone); ?>" required>
                                <?php if (isset($errors["phone"])): ?>
                                    <span class="field-error"><?php echo htmlspecialchars($errors["phone"]); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </fieldset>

                <fieldset>
                    <legend>2. Academic Department &amp; Experience</legend>
                    <table class="form-table">
                        <tr>
                            <td><label for="dept">Faculty / Department:</label></td>
                            <td>
                                <select id="dept" name="dept" required>
                                    <option value="">Select Department</option>
                                    <option value="FST" <?php echo ($dept === "FST") ? "selected" : ""; ?>>Faculty of Science &amp; Technology (FST)</option>
                                    <option value="FBA" <?php echo ($dept === "FBA") ? "selected" : ""; ?>>Faculty of Business Administration (FBA)</option>
                                    <option value="FE" <?php echo ($dept === "FE") ? "selected" : ""; ?>>Faculty of Engineering (FE)</option>
                                    <option value="FASS" <?php echo ($dept === "FASS") ? "selected" : ""; ?>>Faculty of Arts &amp; Social Sciences (FASS)</option>
                                </select>
                                <?php if (isset($errors["dept"])): ?>
                                    <span class="field-error"><?php echo htmlspecialchars($errors["dept"]); ?></span>
                                <?php endif; ?>
                            </td>
                            <td><label for="experience">Experience:</label></td>
                            <td>
                                <input type="number" id="experience" name="experience" min="0" placeholder="e.g. 5" value="<?php echo htmlspecialchars((string)$experience); ?>" required>
                                <?php if (isset($errors["experience"])): ?>
                                    <span class="field-error"><?php echo htmlspecialchars($errors["experience"]); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </fieldset>

                <fieldset>
                    <legend>3. Account Password</legend>
                    <table class="form-table">
                        <tr>
                            <td><label for="password">Password:</label></td>
                            <td>
                                <input type="password" id="password" name="password" minlength="8" placeholder="Minimum 8 characters" required>
                                <?php if (isset($errors["password"])): ?>
                                    <span class="field-error"><?php echo htmlspecialchars($errors["password"]); ?></span>
                                <?php endif; ?>
                            </td>
                            <td><label for="confirm">Confirm Password:</label></td>
                            <td>
                                <input type="password" id="confirm" name="confirm" minlength="8" placeholder="Re-enter password" required>
                                <?php if (isset($errors["confirm"])): ?>
                                    <span class="field-error"><?php echo htmlspecialchars($errors["confirm"]); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </fieldset>

                <fieldset>
                    <legend>4. Verification Agreement</legend>
                    <div class="checkbox-item">
                        <input type="checkbox" id="agree" name="agree" value="1" <?php echo $agree ? "checked" : ""; ?> required>
                        <label for="agree">I agree to the university marketplace terms, faculty guidelines, and privacy policy.</label>
                    </div>
                    <?php if (isset($errors["agree"])): ?>
                        <span class="field-error"><?php echo htmlspecialchars($errors["agree"]); ?></span>
                    <?php endif; ?>
                </fieldset>

                <div class="form-actions">
                    <button type="submit" name="submit" class="btn-submit">Create Faculty Account</button>
                    <button type="reset" class="btn-reset">Clear Form</button>
                </div>

                <div class="form-footer-nav">
                    <p>Already registered as faculty? <a href="login.php">Log in here</a></p>
                </div>
            </form>
        </div>
    </main>

     <!-- JavaScript -->
    <!-- <script src="../js/teacher.js"></script> -->
</body>
</html>

<?php
include "../controllers/admin_dashboard_controller.php";
$pageTitle = "Dashboard";
$activePage = "dashboard";
include "admin_header.php";
?>
      <div class="dash-page-head">
        <h2>Dashboard</h2>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION["admin_name"]); ?>. The numbers below update automatically (AJAX + JSON).</p>
      </div>

      <?php if ($errorMsg !== ""): ?>
        <div class="form-alert form-alert-error"><strong>⚠ <?php echo htmlspecialchars($errorMsg); ?></strong></div>
      <?php endif; ?>

      <!-- Filled by loadStats() in assets/js/admin_ajax.js -->
      <div class="stat-grid" id="statsBox">
        <a href="admin_students.php" class="stat-card"><div class="stat-label">Total Students</div><div class="stat-value" id="statStudents">…</div></a>
        <a href="admin_faculty.php" class="stat-card stat-warn"><div class="stat-label">Total Faculty</div><div class="stat-value" id="statFaculty">…</div></a>
        <a href="admin_courses.php" class="stat-card"><div class="stat-label">Total Courses</div><div class="stat-value" id="statCourses">…</div></a>
        <div class="stat-card stat-danger"><div class="stat-label">Admins</div><div class="stat-value" id="statAdmins">…</div></div>
      </div>

      <div class="dash-two-col">
        <section class="dash-panel">
          <h3>Students by Department</h3>
          <div id="deptBars"><p class="empty-note">Loading…</p></div>
        </section>

        <section class="dash-panel">
          <h3>Quick Actions</h3>
          <ul class="todo-list">
            <li><a href="admin_student_form.php">+ Add a new student</a></li>
            <li><a href="admin_faculty_form.php">+ Add a new faculty member</a></li>
            <li><a href="admin_course_form.php">+ Add a new course</a></li>
            <li><a href="admin_account.php">Update my account</a></li>
          </ul>
          <p class="small-note">Last updated: <span id="statsTime">—</span></p>
        </section>
      </div>

<?php
$pageScript = "loadStats(); setInterval(loadStats, 10000);";
include "admin_footer.php";
?>

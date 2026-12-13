<?php
include "../controllers/admin_student_controller.php";
$pageTitle = "Students";
$activePage = "students";
include "admin_header.php";
?>
      <div class="dash-page-head page-head-row">
        <div>
          <h2>Students</h2>
          <p>View, search, edit and delete students.</p>
        </div>
        <a href="admin_student_form.php" class="btn btn-primary">+ Add Student</a>
      </div>

      <?php if (isset($_GET["notfound"])): ?>
        <div class="form-alert form-alert-error"><strong>⚠ That student was not found.</strong></div>
      <?php endif; ?>
      <div id="ajaxMessage" class="form-alert" style="display:none"></div>

      <!-- Live search (AJAX). The form also works without JavaScript. -->
      <form method="get" action="" class="dash-filter" onsubmit="return false;">
        <input type="text" name="q" id="searchBox" placeholder="Type to search by ID, name, email or department..."
               value="<?php echo htmlspecialchars($search); ?>" onkeyup="liveSearch('students', this.value)" autocomplete="off">
        <span class="result-count" id="resultCount"><?php echo $students->num_rows; ?> found</span>
      </form>

      <div class="dash-panel table-wrap">
        <table class="dash-table">
          <thead>
            <tr><th>Student ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Gender</th><th>Dept.</th><th>CGPA</th><th>Actions</th></tr>
          </thead>
          <tbody id="resultBody">
            <?php while ($s = $students->fetch_assoc()): ?>
              <tr id="row-student-<?php echo $s["id"]; ?>">
                <td><?php echo htmlspecialchars($s["student_id"]); ?></td>
                <td><?php echo htmlspecialchars($s["name"]); ?></td>
                <td><?php echo htmlspecialchars($s["email"]); ?></td>
                <td><?php echo htmlspecialchars($s["phone"]); ?></td>
                <td><?php echo htmlspecialchars($s["gender"]); ?></td>
                <td><?php echo htmlspecialchars($s["department"]); ?></td>
                <td><?php echo htmlspecialchars($s["cgpa"]); ?></td>
                <td class="actions">
                  <a href="admin_student_form.php?id=<?php echo $s["id"]; ?>" class="btn-mini btn-ok">Edit</a>
                  <button type="button" class="btn-mini btn-bad" data-label="<?php echo htmlspecialchars($s["name"]); ?>" onclick="deleteItem('student', <?php echo $s["id"]; ?>, this)">Delete</button>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
        <p class="empty-note" id="emptyNote" style="<?php echo ($students->num_rows > 0) ? "display:none" : ""; ?>">No students found.</p>
      </div>

<?php include "admin_footer.php"; ?>

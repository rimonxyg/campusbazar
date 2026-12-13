<?php
include "../controllers/admin_course_controller.php";
$pageTitle = "Courses";
$activePage = "courses";
include "admin_header.php";
?>
      <div class="dash-page-head page-head-row">
        <div>
          <h2>Courses</h2>
          <p>View, search, edit and delete courses.</p>
        </div>
        <a href="admin_course_form.php" class="btn btn-primary">+ Add Course</a>
      </div>

      <?php if (isset($_GET["notfound"])): ?>
        <div class="form-alert form-alert-error"><strong>⚠ That course was not found.</strong></div>
      <?php endif; ?>
      <div id="ajaxMessage" class="form-alert" style="display:none"></div>

      <!-- Live search (AJAX). The form also works without JavaScript. -->
      <form method="get" action="" class="dash-filter" onsubmit="return false;">
        <input type="text" name="q" id="searchBox" placeholder="Type to search by course code, title, department or faculty..."
               value="<?php echo htmlspecialchars($search); ?>" onkeyup="liveSearch('courses', this.value)" autocomplete="off">
        <span class="result-count" id="resultCount"><?php echo $courses->num_rows; ?> found</span>
      </form>

      <div class="dash-panel table-wrap">
        <table class="dash-table">
          <thead>
            <tr><th>Code</th><th>Title</th><th>Credit</th><th>Dept.</th><th>Faculty</th><th>Actions</th></tr>
          </thead>
          <tbody id="resultBody">
            <?php while ($c = $courses->fetch_assoc()): ?>
              <tr id="row-course-<?php echo $c["id"]; ?>">
                <td class="nowrap"><?php echo htmlspecialchars($c["course_code"]); ?></td>
                <td><?php echo htmlspecialchars($c["title"]); ?></td>
                <td><?php echo htmlspecialchars($c["credit"]); ?></td>
                <td><?php echo htmlspecialchars($c["department"]); ?></td>
                <td><?php echo htmlspecialchars($c["faculty_name"] ?? "Not assigned"); ?></td>
                <td class="actions">
                  <a href="admin_course_form.php?id=<?php echo $c["id"]; ?>" class="btn-mini btn-ok">Edit</a>
                  <button type="button" class="btn-mini btn-bad" data-label="<?php echo htmlspecialchars($c["course_code"]); ?>" onclick="deleteItem('course', <?php echo $c["id"]; ?>, this)">Delete</button>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
        <p class="empty-note" id="emptyNote" style="<?php echo ($courses->num_rows > 0) ? "display:none" : ""; ?>">No courses found.</p>
      </div>

<?php include "admin_footer.php"; ?>

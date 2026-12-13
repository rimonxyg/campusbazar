<?php
include "../controllers/admin_faculty_controller.php";
$pageTitle = "Faculty";
$activePage = "faculty";
include "admin_header.php";
?>
      <div class="dash-page-head page-head-row">
        <div>
          <h2>Faculty</h2>
          <p>View, search, edit and delete faculty members.</p>
        </div>
        <a href="admin_faculty_form.php" class="btn btn-primary">+ Add Faculty</a>
      </div>

      <?php if (isset($_GET["notfound"])): ?>
        <div class="form-alert form-alert-error"><strong>⚠ That faculty member was not found.</strong></div>
      <?php endif; ?>
      <div id="ajaxMessage" class="form-alert" style="display:none"></div>

      <!-- Live search (AJAX). The form also works without JavaScript. -->
      <form method="get" action="" class="dash-filter" onsubmit="return false;">
        <input type="text" name="q" id="searchBox" placeholder="Type to search by ID, name, email, department or designation..."
               value="<?php echo htmlspecialchars($search); ?>" onkeyup="liveSearch('faculty', this.value)" autocomplete="off">
        <span class="result-count" id="resultCount"><?php echo $facultyList->num_rows; ?> found</span>
      </form>

      <div class="dash-panel table-wrap">
        <table class="dash-table">
          <thead>
            <tr><th>Faculty ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Dept.</th><th>Designation</th><th>Actions</th></tr>
          </thead>
          <tbody id="resultBody">
            <?php while ($f = $facultyList->fetch_assoc()): ?>
              <tr id="row-faculty-<?php echo $f["id"]; ?>">
                <td><?php echo htmlspecialchars($f["faculty_id"]); ?></td>
                <td><?php echo htmlspecialchars($f["name"]); ?></td>
                <td><?php echo htmlspecialchars($f["email"]); ?></td>
                <td><?php echo htmlspecialchars($f["phone"]); ?></td>
                <td><?php echo htmlspecialchars($f["department"]); ?></td>
                <td><?php echo htmlspecialchars($f["designation"]); ?></td>
                <td class="actions">
                  <a href="admin_faculty_form.php?id=<?php echo $f["id"]; ?>" class="btn-mini btn-ok">Edit</a>
                  <button type="button" class="btn-mini btn-bad" data-label="<?php echo htmlspecialchars($f["name"]); ?>" onclick="deleteItem('faculty', <?php echo $f["id"]; ?>, this)">Delete</button>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
        <p class="empty-note" id="emptyNote" style="<?php echo ($facultyList->num_rows > 0) ? "display:none" : ""; ?>">No faculty found.</p>
      </div>

<?php include "admin_footer.php"; ?>

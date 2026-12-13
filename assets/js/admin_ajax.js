// ============================================================
// CampusBazar Admin — AJAX + JSON
// Uses XMLHttpRequest to talk to controllers/admin_ajax_controller.php.
// The PHP file always answers with JSON.
// ============================================================

var AJAX_URL = "../controllers/admin_ajax_controller.php";

// Turn text into safe HTML (stops HTML/JS injection in table rows)
function escapeHtml(text) {
  return String(text === null ? "" : text)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

// Send a request and give the parsed JSON to callback(data)
function sendAjax(method, url, body, callback) {
  var xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function () {
    if (this.readyState === 4) {
      var data;
      try {
        data = JSON.parse(this.responseText);
      } catch (e) {
        data = { success: false, message: "The server did not send valid JSON." };
      }
      if (this.status === 401) {
        // session ended: go back to the login page
        window.location.href = "admin_login.php?required=1";
        return;
      }
      callback(data);
    }
  };
  xhttp.open(method, url, true);
  if (method === "POST") {
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  }
  xhttp.send(body);
}

// ---------- 1. Dynamic dashboard statistics ----------
function loadStats() {
  sendAjax("GET", AJAX_URL + "?action=stats", null, function (data) {
    if (!data.success) {
      return;
    }
    document.getElementById("statStudents").innerHTML = data.students;
    document.getElementById("statFaculty").innerHTML = data.faculty;
    document.getElementById("statCourses").innerHTML = data.courses;
    document.getElementById("statAdmins").innerHTML = data.admins;
    document.getElementById("statsTime").innerHTML = escapeHtml(data.updatedAt);

    var html = "";
    var max = 1;
    for (var i = 0; i < data.byDepartment.length; i++) {
      max = Math.max(max, Number(data.byDepartment[i].total));
    }
    for (var j = 0; j < data.byDepartment.length; j++) {
      var row = data.byDepartment[j];
      var width = Math.round(Number(row.total) / max * 100);
      html += '<div class="bar-row">' +
        '<span class="bar-label">' + escapeHtml(row.department) + '</span>' +
        '<span class="bar-track"><span class="bar-fill" style="width:' + width + '%"></span></span>' +
        '<span class="bar-num">' + escapeHtml(row.total) + '</span>' +
        '</div>';
    }
    document.getElementById("deptBars").innerHTML = html !== "" ? html : '<p class="empty-note">No students yet.</p>';
  });
}

// ---------- 2. Live search (students, faculty, courses) ----------
// Builds one table row for each type of record
function buildRow(entity, r) {
  var cells = [];
  var type = "";
  var label = "";
  var editPage = "";

  if (entity === "students") {
    type = "student";
    label = r.name;
    editPage = "admin_student_form.php";
    cells = [r.student_id, r.name, r.email, r.phone, r.gender, r.department, r.cgpa];
  } else if (entity === "faculty") {
    type = "faculty";
    label = r.name;
    editPage = "admin_faculty_form.php";
    cells = [r.faculty_id, r.name, r.email, r.phone, r.department, r.designation];
  } else {
    type = "course";
    label = r.course_code;
    editPage = "admin_course_form.php";
    cells = [r.course_code, r.title, r.credit, r.department, r.faculty_name ? r.faculty_name : "Not assigned"];
  }

  var html = '<tr id="row-' + type + '-' + Number(r.id) + '">';
  for (var i = 0; i < cells.length; i++) {
    html += "<td>" + escapeHtml(cells[i]) + "</td>";
  }
  html += '<td class="actions">' +
    '<a href="' + editPage + '?id=' + Number(r.id) + '" class="btn-mini btn-ok">Edit</a> ' +
    '<button type="button" class="btn-mini btn-bad" data-label="' + escapeHtml(label) + '" ' +
    'onclick="deleteItem(\'' + type + '\', ' + Number(r.id) + ', this)">Delete</button>' +
    "</td></tr>";
  return html;
}

function liveSearch(entity, keyword) {
  var url = AJAX_URL + "?action=search_" + entity + "&q=" + encodeURIComponent(keyword.trim());
  sendAjax("GET", url, null, function (data) {
    if (!data.success) {
      showAjaxMessage(data.message || "Search failed.", false);
      return;
    }
    var html = "";
    for (var i = 0; i < data.rows.length; i++) {
      html += buildRow(entity, data.rows[i]);
    }
    document.getElementById("resultBody").innerHTML = html;
    updateCount(data.count);
  });
}

// ---------- 3. Delete without reloading the page ----------
function deleteItem(type, id, button) {
  var label = button.getAttribute("data-label");
  if (!confirm("Delete " + label + "? This cannot be undone.")) {
    return;
  }
  button.disabled = true;
  var body = "action=delete&entity=" + encodeURIComponent(type) + "&id=" + encodeURIComponent(id);
  sendAjax("POST", AJAX_URL, body, function (data) {
    if (data.success) {
      var row = document.getElementById("row-" + type + "-" + id);
      if (row) {
        row.parentNode.removeChild(row);
      }
      updateCount(document.getElementById("resultBody").rows.length);
    } else {
      button.disabled = false;
    }
    showAjaxMessage(data.message, data.success);
  });
}

// ---------- Small page helpers ----------
function updateCount(count) {
  document.getElementById("resultCount").innerHTML = count + " found";
  document.getElementById("emptyNote").style.display = (count === 0) ? "" : "none";
}

function showAjaxMessage(message, ok) {
  var box = document.getElementById("ajaxMessage");
  box.className = "form-alert " + (ok ? "form-alert-success" : "form-alert-error");
  box.innerHTML = (ok ? "✓ " : "⚠ ") + escapeHtml(message);
  box.style.display = "";
}

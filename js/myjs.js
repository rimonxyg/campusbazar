function searchStudent() {
    const key = document.getElementById("searchkey").value.trim();
    const box = document.getElementById("result");

    if (key === "") {
        box.innerHTML = "";
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open("GET", "../control/searchstudent_control.php?searchkey=" + encodeURIComponent(key), true);

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                try {
                    const res = JSON.parse(xhr.responseText);

                    if (res.status === "empty") {
                        box.innerHTML = "<p>" + res.message + "</p>";
                        return;
                    }

                    let html = "<table class='form-table'><tr>"
                             + "<th>Name</th><th>Email</th><th>AIUB ID</th>"
                             + "<th>Department</th><th>Semester</th><th>Photo</th>"
                             + "</tr>";

                    res.data.forEach(function (row) {
                        html += "<tr>"
                              + "<td>" + esc(row.student_name) + "</td>"
                              + "<td>" + esc(row.student_email) + "</td>"
                              + "<td>" + esc(row.aiub_id) + "</td>"
                              + "<td>" + esc(row.department) + "</td>"
                              + "<td>" + esc(row.current_semester) + "</td>"
                              + "<td><img src='" + esc(row.filename) + "' width='60' height='60' style='border-radius:50%;object-fit:cover;'></td>"
                              + "</tr>";
                    });
                    html += "</table>";
                    box.innerHTML = html;

                } catch (e) {
                    box.innerHTML = "<p>Invalid response from server.</p>";
                }
            } else {
                box.innerHTML = "<p>Server error: " + xhr.status + "</p>";
            }
        }
    };
    xhr.send();
}

/* Basic HTML escape helper */
function esc(s) {
    if (s === null || s === undefined) return "";
    return String(s)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;");
}

# CampusBazar — Admin Module Progress Tracker

**Owner:** M. Hasibul Khan ([@ehacker76](https://github.com/ehacker76))
**Branch:** `feature/hasib-admin` (never pushed to `main`; merge only after approval)
**Last updated:** 2026-12-20 (Phase 4.1: strict MVC split checked against sir's rules)

---

## Overall completion: ~90%

The admin panel now covers every Final Lab requirement for the admin part. What is left is group work (linking the admin portal from the shared home page / navbar) and testing on XAMPP Apache.

| Phase | Description | Status |
|---|---|---|
| 0 | Admin registration form (`admin.php`, PHP validation) | ✅ Done (already on `main`) |
| 1 | Admin dashboard UI with demo data | ✅ Done (replaced in Phase 4) |
| 2 | Admin login + session protection + roles | ✅ Done |
| 2.5 | Teacher's folder style (view/control/model) | ✅ Done (renamed in Phase 4) |
| 3 | Admin table in MySQL, My Account (photo upload), Add Admin | ✅ Done (moved into Phase 4 layout) |
| 4 | **Final Lab:** MVC folders, Student / Faculty / Course CRUD (12 operations), AJAX + JSON, session + cookie, PHP + JS validation | ✅ Done & tested in the cloud |
| 5 | Link admin portal from the shared home page / navbar (group files, ask team first), README | ⏳ Pending |

---

## ✅ Final Lab requirement checklist (admin part)
| Requirement | Where | Status |
|---|---|---|
| HTML / CSS | `views/*.php`, `assets/css/admin.css` + team CSS | ✅ |
| JavaScript validation | `assets/js/admin_validation.js` (6 forms) | ✅ |
| PHP validation | every controller in `controllers/` | ✅ |
| MySQL | `database/campusbazar.sql` (admin, students, faculty, courses) | ✅ |
| MVC | `models/`, `views/`, `controllers/`, `config/`, `assets/css`, `assets/js` | ✅ |
| Session | login, `requireAdmin()` on every page, logout with `session_destroy()` | ✅ |
| Cookie | "Remember my email" (30 days) on the login page | ✅ |
| Block unauthorized access | pages redirect to login; AJAX returns 401 JSON; Add Admin only for Super Admin | ✅ |
| AJAX + JSON | live search (students, faculty, courses), live dashboard stats (every 10 s), delete without reload | ✅ |

### 12 database operations
| | Add | View / Search | Edit | Delete |
|---|---|---|---|---|
| Student | ✅ | ✅ (AJAX live search) | ✅ | ✅ (AJAX) |
| Faculty | ✅ | ✅ (AJAX live search) | ✅ | ✅ (AJAX) |
| Course | ✅ | ✅ (AJAX live search) | ✅ | ✅ (AJAX) |

Extra: admin login (read), My Account update + photo upload, Add Admin (insert with `password_hash()`).

---

## 📄 Admin files (current layout)
| File | Purpose |
|---|---|
| `database/campusbazar.sql` | DB `campusbazar`: `admin`, `students`, `faculty`, `courses` + demo data |
| `config/database.php` | Database settings only (host, user, password, DB name) |
| `models/Database.php` | `Database` class: `openConn()`, `lastError()`, `closeConn()` |
| `models/AdminModel.php` | admin login, read, update, insert, count |
| `models/StudentModel.php` | student insert, search, get, update, delete, count, count by department |
| `models/FacultyModel.php` | faculty CRUD + dropdown list |
| `models/CourseModel.php` | course CRUD (JOIN with faculty for the teacher's name) |
| `controllers/admin_auth.php` | session start, `requireAdmin()`, `requireAdminJson()`, lists (departments, roles…) |
| `controllers/admin_login_controller.php` | login validation, `password_verify()`, remember-email cookie |
| `controllers/admin_logout_controller.php` | logout |
| `controllers/admin_dashboard_controller.php` | dashboard guard |
| `controllers/admin_student_controller.php` | student list + add/edit validation |
| `controllers/admin_faculty_controller.php` | faculty list + add/edit validation |
| `controllers/admin_course_controller.php` | course list + add/edit validation |
| `controllers/admin_account_controller.php` | My Account read/update + photo upload |
| `controllers/admin_register_controller.php` | Add Admin (Super Admin only) |
| `controllers/admin_ajax_controller.php` | JSON API: stats, live search, delete |
| `views/admin_login.php` | login page |
| `views/admin_header.php`, `views/admin_footer.php` | shared layout (header, sidebar, scripts) |
| `views/admin_dashboard.php` | live statistics |
| `views/admin_students.php`, `views/admin_student_form.php` | student list / add + edit |
| `views/admin_faculty.php`, `views/admin_faculty_form.php` | faculty list / add + edit |
| `views/admin_courses.php`, `views/admin_course_form.php` | course list / add + edit |
| `views/admin_account.php`, `views/admin_register.php` | My Account, Add Admin |
| `assets/css/admin.css` | admin panel styles |
| `assets/js/admin_validation.js` | client-side validation |
| `assets/js/admin_ajax.js` | XMLHttpRequest + JSON |
| `uploads/admins/.gitignore` | keeps uploaded photos out of Git |

## 🧱 Strict MVC split (Phase 4.1, sir's rules)
- **Model** (`models/`): the DB connection (`Database.php`) and every SQL query. Models now return plain PHP arrays, so no other layer touches mysqli.
- **Controller** (`controllers/`): form handling, PHP validation, sessions/cookies, redirects. It calls the models and prepares every variable the view needs (`$adminName`, `$adminRole`, `$adminMenu`, `$notFoundMsg`, lists as arrays).
- **View** (`views/`): HTML + CSS + JS and `echo`/`foreach` to show data. No SQL, no `$_SESSION`, `$_GET`, `$_POST` or `$_COOKIE`, no validation.
- Fixed in 4.1: the header view read `$_SESSION` and built the menu; list views looped over mysqli results and read `$_GET["notfound"]`; controllers read `$conn->error` directly; the DB connection lived in `config/`.

## ✏️ Modified / removed files (Phase 4)
- Removed my old files: `view/`, `control/`, `model/`, `js/admin_login.js`, `js/admin_account.js`, `js/admin_register.js`, `css/admin/dashboard.css`, `campusbazar_admin.sql` (their code moved into the new folders)
- Removed the old demo users / listings / reports dashboard; it is replaced by Students / Faculty / Courses from the database
- No teammate's file was changed (`index.php`, `login.php`, `admin.php`, `css/base.css`, `css/forms.css`, `css/navbar.css`, `css/admin/admin.css` untouched)

---

## 🧪 Testing results (Phase 4)
Tested in the cloud on PHP 8.3.6 + MariaDB 10.11 (`php -S`), fresh import of `database/campusbazar.sql`.

**curl (server side): 53/53 pass**
- Every page without login → redirect to login; AJAX without login → 401 JSON
- Login: empty fields, short password, wrong password, `' OR '1'='1` all rejected; login by email works
- Remember-me cookie set, email + checkbox filled in after logout; logging in without it deletes the cookie
- Student: 7 field errors, add, duplicate ID/email blocked, list, AJAX search (match and no match), edit form filled, update, delete by GET refused, AJAX delete, deleting twice fails
- Faculty: 6 field errors, add (ID uppercased), search, update, delete (its courses keep existing with "Not assigned")
- Course: 5 field errors, add with faculty, search shows faculty name, update without faculty, delete
- Wrong entity / unknown action → JSON error
- My Account: duplicate email blocked, update saved, `.php` upload rejected, PNG upload saved
- Add Admin: 7 errors, new admin saved with `$2y$` hash; Order Manager blocked and has no menu link
- Logout locks every page again

**Browser (headless Chromium): 16/16 pass**
- JS validation stops the form and sends nothing (login, student, faculty, course, account, Add Admin)
- Dashboard numbers and department bars load by AJAX
- Typing in the search box filters the table live; "No … found" shows on no match
- Delete asks for confirmation, removes the row without reloading; Cancel keeps the row
- No JavaScript errors in the console

| Environment | Result |
|---|---|
| Cloud (PHP 8.3 + MariaDB) | ✅ 69/69 checks pass (run again after the 4.1 MVC change: still 69/69) |
| Your PC (XAMPP PHP 8.0 + MySQL) | ❌ Not tested yet |
| XAMPP Apache (htdocs) | ❌ Not tested yet |

Bug found and fixed during testing: the search box had `id="liveSearch"`, the same name as the JS function, so the browser called the input instead of the function. Renamed the box to `searchBox`.

## 👤 Demo admin accounts (test data only)
| Admin ID | Email | Role | Password |
|---|---|---|---|
| ADM-2026-01 | admin@campusbazar.test | Super Admin | Admin@123 |
| ADM-2026-02 | listings@campusbazar.test | Product Manager | Admin@123 |
| ADM-2026-03 | orders@campusbazar.test | Order Manager | Admin@123 |

## 🐞 Known bugs and blockers
- **Needs MySQL running** in XAMPP and `database/campusbazar.sql` imported, otherwise pages show a connection message.
- If the old `campusbazar` database from Phase 3 exists, the import keeps it and adds the new tables (`CREATE TABLE IF NOT EXISTS`). Drop it first for a clean start.
- The shared home page / navbar does not link to `views/admin_login.php` yet (group files; needs the team's OK).

---

## 🔗 Git status
| Item | Value |
|---|---|
| Latest Git commit | see commit log below |
| GitHub push status | Phases 1–2.5 ✅ pushed; Phase 3 + 4 ⏳ not pushed yet (waiting for HASIB's OK) |
| Branch URL | https://github.com/rimonxyg/campusbazar/tree/feature/hasib-admin |
| Pull Request URL | Not opened yet (will open only when HASIB approves) |

## 👀 How to preview
1. Start **MySQL** in the XAMPP Control Panel, open phpMyAdmin → Import → `database/campusbazar.sql`
2. In the project folder run `C:\xampp\php\php.exe -S localhost:8000`

| Page | URL |
|---|---|
| Admin Login | http://localhost:8000/views/admin_login.php |
| Dashboard | http://localhost:8000/views/admin_dashboard.php |
| Students | http://localhost:8000/views/admin_students.php |
| Faculty | http://localhost:8000/views/admin_faculty.php |
| Courses | http://localhost:8000/views/admin_courses.php |
| My Account | http://localhost:8000/views/admin_account.php |
| Add Admin | http://localhost:8000/views/admin_register.php |

---

## 📜 Commit log
| Phase | Commit | Pushed |
|---|---|---|
| 1 | `09d2116` Add admin dashboard with user, listing and report moderation (demo data) | ✅ Pushed |
| 2 | `ff11bfd` Add admin login, logout and role-based access to admin dashboard | ✅ Pushed |
| 2.5 | `b14d865` Restructure admin module into view/control/model folders (teacher's style) | ✅ Pushed |
| 3 | Admin database, My Account and Add Admin | ⏳ Not pushed yet |
| 4 | Final Lab admin panel (4 commits: database + models, controllers, views + assets, cleanup + tracker) | ⏳ Not pushed yet |
| 4.1 | Strict MVC split (models return arrays, no session/GET in views) | ⏳ Not pushed yet |

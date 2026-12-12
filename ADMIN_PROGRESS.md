# CampusBazar — Admin Module Progress Tracker

**Owner:** M. Hasibul Khan ([@ehacker76](https://github.com/ehacker76))
**Branch:** `feature/hasib-admin` (never pushed to `main`; merge only after approval)
**Last updated:** 2026-12-12 (Phase 2.5: restructured in the teacher's view / control / model style)

---

## Overall completion: ~60%

Rough estimate based on the phase list below (Phases 0–2 of 5 done). The dashboard works with demo data only; nothing is saved to a database yet.

| Phase | Description | Status |
|---|---|---|
| 0 | Admin registration form (`admin.php`, PHP validation) | ✅ Done (already on `main`) |
| 1 | Admin dashboard UI + actions with demo data (session) | ✅ Done & tested |
| 2 | Admin login + session protection + role-based access (separate admin login, shared `login.php` not touched) | ✅ Done & tested |
| 2.5 | Restructure admin files into `view/`, `control/`, `model/`, `js/` (teacher's style) + JS validation + mysqli model class (not used yet) | ✅ Done & tested |
| 3 | MySQL database: users, listings, reports tables + connect dashboard | ⏳ Pending (waiting for team DB decision) |
| 4 | Save admin registration to DB (hashed password) | ⏳ Pending |
| 5 | Final polish, link dashboard from navbar/login, README update | ⏳ Pending |

---

## ✅ Completed tasks
- Admin dashboard page with sidebar and 4 sections: Overview, User Management, Listing Moderation, Reports & Disputes
- Overview: stat cards, "Users by Role" bar chart (pure CSS), "Needs Your Attention" links
- User Management: Verify / Reject pending users, Suspend / Activate users
- Listing Moderation: Approve / Flag / Remove listings (with course code)
- Reports & Disputes: Resolve / Dismiss / Reopen
- Search box + status filter on every table (GET form)
- Server-side PHP validation of every action (entity, action, ID), success/error alerts in the same style as the other pages
- All output escaped with `htmlspecialchars()`
- Responsive layout (sidebar stacks under 900px)
- Follows team conventions: same header markup, `base.css` + `navbar.css` + `forms.css`, admin styles under `css/admin/`

### Phase 2
- `admin_auth.php`: shared session helper, 3 demo admin accounts, password stored only as a `password_hash()` hash
- `admin_login.php`: separate admin login (Admin ID or email + password), server-side validation, `password_verify()`, `session_regenerate_id()`
- `admin_logout.php`: clears admin session and returns to login
- `admin_dashboard.php` now requires login (redirects to `admin_login.php?required=1`)
- Role-based access: Super Admin = all tabs; Product Manager = Overview + Listings; Order Manager = Overview + Reports. Blocked tabs and blocked POST actions show an error
- "Needs Your Attention" only shows links the role can open; Logout goes to `admin_logout.php`

### Phase 2.5 (teacher's code style)
- Admin files moved into the teacher's folder layout: pages in `view/`, logic in `control/`, data in `model/`, client validation in `js/`
- Each view page includes its control file on the first line (`<?php include "../control/..._control.php"; ?>`)
- Controls use `isset($_POST["submit"])`, `trim($_POST[..] ?? "")`, one error variable per field (`$loginIdError`, `$passwordError`) and `$hasError`, `header("Location: ../view/...")` after success
- Login form posts to itself (`action=""`, `novalidate`), errors shown in a `<span>` next to each field
- `js/admin_login.js`: `myVal()` on `onsubmit`, errors written with `innerHTML` (PHP still validates everything again)
- `model/admin_db.php`: `AdminDB` class with `openConn()` (`new mysqli("localhost","root","","campusbazar")`), methods taking `$conn, $table`, `closeConn()`. **Not used yet**: the dashboard still runs on session demo data until the team database exists
- Old root files (`admin_dashboard.php`, `admin_login.php`, `admin_logout.php`, `admin_auth.php`) removed; teammates' files not moved or changed

## 🔨 Currently working on
- Nothing in progress. Waiting for HASIB's review of Phase 2.5.

## ⏳ Pending tasks
- Later (needs team agreement): send Admin role from the shared `login.php` to `admin_login.php`
- Phase 3: MySQL tables + switch controls from `model/admin_demo_data.php` to `model/admin_db.php` (needs agreement with team so every module uses the same DB)
- Phase 4: store admin registrations in DB with `password_hash()`
- Phase 5: add "Admin Dashboard" link in the navbar/footer, update README

---

## 📄 Admin module files (current layout)
| File | Purpose |
|---|---|
| `view/admin_login.php` | Admin login page |
| `view/admin_dashboard.php` | Admin dashboard (4 sections, actions, filters) |
| `control/admin_auth.php` | Session start, login check (`requireAdmin()`) |
| `control/admin_login_control.php` | Login validation and session login |
| `control/admin_dashboard_control.php` | Role-based sections, admin actions, filters, stats |
| `control/admin_logout_control.php` | Logout |
| `model/admin_demo_data.php` | Demo admins, demo users/listings/reports (session), `findAdmin()`, `updateStatus()` |
| `model/admin_db.php` | `AdminDB` mysqli class for later (not used yet) |
| `js/admin_login.js` | `myVal()` client-side validation for admin login |
| `css/admin/dashboard.css` | Dashboard styles |
| `ADMIN_PROGRESS.md` | This tracker |

## ✏️ Modified / removed files
- Phase 2.5 removed the old root admin files: `admin_dashboard.php`, `admin_login.php`, `admin_logout.php`, `admin_auth.php` (all were mine; their code now lives in `view/`, `control/`, `model/`)
- No teammate's file was moved or changed (`login.php`, `admin.php`, `index.php` etc. untouched)

---

## 🧪 Testing results (Phase 1)
Tested on PHP 8.3.6 built-in server (`php -S`), with curl and headless Chromium screenshots.

| Test | Result |
|---|---|
| All 4 tabs load (HTTP 200); unknown tab falls back to Overview | ✅ Pass |
| Verify / Reject / Suspend / Activate user | ✅ Pass |
| Approve / Flag / Remove listing | ✅ Pass |
| Resolve / Dismiss / Reopen report | ✅ Pass |
| Invalid action → "Invalid action selected." | ✅ Pass |
| Invalid entity → "Invalid item type." | ✅ Pass |
| Non-numeric ID → "Invalid item ID." | ✅ Pass |
| Unknown ID → "Item #999 was not found." | ✅ Pass |
| Search (name) and status filter return correct rows | ✅ Pass |
| "No records match" message on empty result | ✅ Pass |
| `<script>` in search box is escaped | ✅ Pass |
| "Reset demo data" restores original data | ✅ Pass |
| PHP warnings/notices in server log | ✅ None |
| XAMPP PHP 8.0.30 on Windows (`php -S`): `php -l` clean, all 4 tabs + CSS return HTTP 200, no warnings | ✅ Pass |
| XAMPP Apache (htdocs) | ❌ Not tested yet |

## 🧪 Testing results (Phase 2)
Tested on XAMPP PHP 8.0.30 (`php -S localhost:8000`) with curl + cookie jar. `php -l` clean on all 4 `admin_*.php` files.

| Test | Result |
|---|---|
| Dashboard without login → 302 to `admin_login.php?required=1` (+ message shown) | ✅ Pass |
| Wrong password → "Invalid Admin ID/email or password." | ✅ Pass |
| Empty ID / short password → field errors | ✅ Pass |
| ADM-2026-01 / Admin@123 → 302 to dashboard, 4 menu tabs, name shown | ✅ Pass |
| Login page while logged in → redirect to dashboard | ✅ Pass |
| listings@campusbazar.test → only Overview + Listing Moderation; todo shows only listing links | ✅ Pass |
| Product Manager `?tab=users` → "cannot open that section" (Overview shown) | ✅ Pass |
| Product Manager POST approve user 5 → "not allowed to do this"; approve listing 101 works | ✅ Pass |
| ADM-2026-03 resolves report 501; remove listing 101 → "not allowed" | ✅ Pass |
| Logout → 302 to `admin_login.php?logout=1` + message; dashboard locked again | ✅ Pass |
| PHP warnings/notices | ✅ None |
| XAMPP Apache (htdocs) | ❌ Not tested yet |

## 🧪 Testing results (Phase 2.5, new folder layout)
Tested on PHP 8.3.6 built-in server with curl (cookie jar) and headless Chromium.

| Test | Result |
|---|---|
| Dashboard without login → 302 to `view/admin_login.php?required=1` | ✅ Pass |
| Login: empty fields, short password, wrong password, unknown ID → correct field/login errors | ✅ Pass |
| Sticky Admin ID escaped; POST without `submit` does not log in | ✅ Pass |
| Super Admin login → dashboard with 4 sections; CSS/JS paths (`../css`, `../js`) load (HTTP 200) | ✅ Pass |
| All 10 admin actions (verify/reject/suspend/activate, approve/flag/remove, resolve/dismiss/reopen) | ✅ Pass |
| Action result kept in session; invalid type/action/ID/unknown ID → errors | ✅ Pass |
| Search, `<script>` escaping, Reset demo data | ✅ Pass |
| Logout → `view/admin_login.php?logout=1`, dashboard locked again | ✅ Pass |
| Product Manager / Order Manager role limits (view + POST) | ✅ Pass |
| JS `myVal()`: empty submit shows both errors and sends no request; valid login goes through | ✅ Pass |
| PHP warnings/notices | ✅ None |
| Total automated checks | 40/40 pass + browser JS check |
| Phase 2.5 on your PC (XAMPP PHP) | ✅ Pass (XAMPP PHP 8.0.30, php -S) |
| XAMPP Apache (htdocs) | ❌ Not tested yet |

## 👤 Demo admin accounts (test data only)
| Admin ID | Email | Role | Password |
|---|---|---|---|
| ADM-2026-01 | admin@campusbazar.test | Super Admin | Admin@123 |
| ADM-2026-02 | listings@campusbazar.test | Product Manager | Admin@123 |
| ADM-2026-03 | orders@campusbazar.test | Order Manager | Admin@123 |

## 🐞 Known bugs and blockers
- **Demo data only:** changes are kept in the PHP session and disappear when the browser session ends. No database exists in the project yet.
- **Blocker for Phase 3:** the team has not decided on a database / table structure.
- Demo accounts only: `admin.php` registration does not create a login account yet (needs DB, Phase 4).
- Shared `login.php` does not send admins to `admin_login.php` yet (left untouched on purpose).

---

## 🔗 Git status
| Item | Value |
|---|---|
| Latest Git commit | `b14d865` |
| GitHub push status | Phases 1–2 ✅ pushed; Phase 2.5 see commit log |
| Branch URL | https://github.com/rimonxyg/campusbazar/tree/feature/hasib-admin |
| Pull Request URL | Not opened yet (will open only when HASIB approves) |

## 👀 How to preview
1. `git fetch origin && git checkout feature/hasib-admin`
2. **PHP built-in server:** in the project folder run `C:\xampp\php\php.exe -S localhost:8000`
   **or XAMPP Apache:** put the folder in `C:\xampp\htdocs\campusbazar` and start Apache

| Page | PHP server URL | XAMPP Apache URL |
|---|---|---|
| Admin Login | http://localhost:8000/view/admin_login.php | http://localhost/campusbazar/view/admin_login.php |
| Admin Dashboard | http://localhost:8000/view/admin_dashboard.php | http://localhost/campusbazar/view/admin_dashboard.php |
| Users tab | http://localhost:8000/view/admin_dashboard.php?tab=users | http://localhost/campusbazar/view/admin_dashboard.php?tab=users |
| Listings tab | http://localhost:8000/view/admin_dashboard.php?tab=listings | http://localhost/campusbazar/view/admin_dashboard.php?tab=listings |
| Reports tab | http://localhost:8000/view/admin_dashboard.php?tab=reports | http://localhost/campusbazar/view/admin_dashboard.php?tab=reports |

---|---|---|
| Admin Login | http://localhost/campusbazar/admin_login.php | http://localhost:8000/admin_login.php |
| Admin Dashboard | http://localhost/campusbazar/admin_dashboard.php | http://localhost:8000/admin_dashboard.php |
| Users tab | http://localhost/campusbazar/admin_dashboard.php?tab=users | http://localhost:8000/admin_dashboard.php?tab=users |
| Listings tab | http://localhost/campusbazar/admin_dashboard.php?tab=listings | http://localhost:8000/admin_dashboard.php?tab=listings |
| Reports tab | http://localhost/campusbazar/admin_dashboard.php?tab=reports | http://localhost:8000/admin_dashboard.php?tab=reports |

---

## 📜 Commit log
| Phase | Commit | Pushed |
|---|---|---|
| 1 | `09d2116` Add admin dashboard with user, listing and report moderation (demo data) | ✅ Pushed |
| 2 | `ff11bfd` Add admin login, logout and role-based access to admin dashboard | ✅ Pushed |
| 2.5 | `b14d865` Restructure admin module into view/control/model folders (teacher's style) | ✅ Pushed |

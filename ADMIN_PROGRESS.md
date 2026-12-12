# CampusBazar — Admin Module Progress Tracker

**Owner:** M. Hasibul Khan ([@ehacker76](https://github.com/ehacker76))
**Branch:** `feature/hasib-admin` (never pushed to `main`; merge only after approval)
**Last updated:** 2026-12-12 (Phase 1)

---

## Overall completion: ~40%

Rough estimate based on the phase list below (Phase 1 done out of 5 planned phases, with Phase 1 being the largest UI piece). The dashboard works with demo data only; nothing is saved to a database yet.

| Phase | Description | Status |
|---|---|---|
| 0 | Admin registration form (`admin.php`, PHP validation) | ✅ Done (already on `main`) |
| 1 | Admin dashboard UI + actions with demo data (session) | ✅ Done & tested |
| 2 | Admin login + session protection (only logged-in admins can open the dashboard) | ⏳ Pending |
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
- Follows team conventions: same header markup, `base.css` + `navbar.css` + `forms.css`, admin styles under `css/admin/`, no JavaScript

## 🔨 Currently working on
- Nothing in progress. Waiting for HASIB's review of Phase 1.

## ⏳ Pending tasks
- Phase 2: admin login check with `session_start()` / `$_SESSION` and redirect from `login.php` when role = Admin
- Phase 3: MySQL schema + `db.php` connection (needs agreement with team so every module uses the same DB)
- Phase 4: store admin registrations in DB with `password_hash()`
- Phase 5: add "Admin Dashboard" link in the navbar/footer, update README

---

## 📄 Newly created files
| File | Purpose |
|---|---|
| `admin_dashboard.php` | Admin dashboard (all 4 sections, actions, filters) |
| `css/admin/dashboard.css` | Dashboard styles |
| `ADMIN_PROGRESS.md` | This tracker |

## ✏️ Modified files
- None. No existing team file was changed.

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
| Tested in XAMPP on Windows | ❌ Not tested yet |

## 🐞 Known bugs and blockers
- **Not a real login yet:** anyone who knows the URL can open `admin_dashboard.php` (fixed in Phase 2).
- **Demo data only:** changes are kept in the PHP session and disappear when the browser session ends. No database exists in the project yet.
- **Blocker for Phase 3:** the team has not decided on a database / table structure.
- `Logout` button currently only links to `login.php`.
- **Blocker for pushing:** the Claude GitHub App is not installed on `rimonxyg/campusbazar`, so the branch could not be pushed from the cloud session.

---

## 🔗 Git status
| Item | Value |
|---|---|
| Latest Git commit | `8d50b09` (local only) |
| GitHub push status | ❌ Push failed (HTTP 403): Claude GitHub App has no access to `rimonxyg/campusbazar` |
| Branch URL | https://github.com/rimonxyg/campusbazar/tree/feature/hasib-admin |
| Pull Request URL | Not opened yet (will open only when HASIB approves) |

## 👀 How to preview
1. `git fetch origin && git checkout feature/hasib-admin`
2. **XAMPP:** copy the folder into `C:\xampp\htdocs\campusbazar`, start Apache, open `http://localhost/campusbazar/admin_dashboard.php`
   **or PHP built-in server:** run `php -S localhost:8000` in the project folder, open `http://localhost:8000/admin_dashboard.php`

| Page | XAMPP URL | PHP server URL |
|---|---|---|
| Admin Dashboard | http://localhost/campusbazar/admin_dashboard.php | http://localhost:8000/admin_dashboard.php |
| Users tab | http://localhost/campusbazar/admin_dashboard.php?tab=users | http://localhost:8000/admin_dashboard.php?tab=users |
| Listings tab | http://localhost/campusbazar/admin_dashboard.php?tab=listings | http://localhost:8000/admin_dashboard.php?tab=listings |
| Reports tab | http://localhost/campusbazar/admin_dashboard.php?tab=reports | http://localhost:8000/admin_dashboard.php?tab=reports |

---

## 📜 Commit log
| Phase | Commit | Pushed |
|---|---|---|
| 1 | `8d50b09` Add admin dashboard with user, listing and report moderation (demo data) | ❌ Not pushed (403, no GitHub access) |

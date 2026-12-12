<?php
// ============================================================
// CampusBazar — Admin demo data (model)
// Used until the team database is ready. Data is kept in
// $_SESSION so admin actions persist while testing.
// Later: replace these functions with AdminDB (admin_db.php) calls.
// ============================================================

// Demo admin accounts. Password for all: Admin@123 (stored only as a hash)
$DEMO_ADMINS = [
    "ADM-2026-01" => ["name" => "M. Hasibul Khan",   "email" => "admin@campusbazar.test",    "role" => "Super Admin"],
    "ADM-2026-02" => ["name" => "Listing Moderator", "email" => "listings@campusbazar.test", "role" => "Product Manager"],
    "ADM-2026-03" => ["name" => "Dispute Manager",   "email" => "orders@campusbazar.test",   "role" => "Order Manager"],
];
$DEMO_PASSWORD_HASH = '$2y$10$mmAjA8iL021h3MZFHktVVutt8eW7UbiM9kWhvTxiaJInK6havB5dG';

// Which dashboard sections each admin role may open
$ROLE_TABS = [
    "Super Admin"     => ["overview", "users", "listings", "reports"],
    "Product Manager" => ["overview", "listings"],
    "Order Manager"   => ["overview", "reports"],
];

// Find an admin by Admin ID or email. Returns [id, data] or null.
function findAdmin($loginId)
{
    global $DEMO_ADMINS;
    foreach ($DEMO_ADMINS as $id => $admin) {
        if (strcasecmp($id, $loginId) === 0 || strcasecmp($admin["email"], $loginId) === 0) {
            return [$id, $admin];
        }
    }
    return null;
}

// Fill the session with demo users, listings and reports (once, or on reset)
function seedDemoData($reset)
{
    if (isset($_SESSION["cb_admin_seeded"]) && !$reset) {
        return;
    }
    $_SESSION["cb_users"] = [
        ["id" => 1, "name" => "Tanvir Ahmed",     "role" => "Student", "uid" => "22-47811-1", "email" => "tanvir@student.aiub.edu", "joined" => "2026-11-02", "status" => "Active"],
        ["id" => 2, "name" => "Nusrat Jahan",     "role" => "Alumni",  "uid" => "18-36120-2", "email" => "nusrat.j@gmail.com",      "joined" => "2026-11-20", "status" => "Pending"],
        ["id" => 3, "name" => "Dr. Kamal Hossain","role" => "Teacher", "uid" => "T-1042",     "email" => "kamal@aiub.edu",          "joined" => "2026-10-28", "status" => "Active"],
        ["id" => 4, "name" => "Rafiul Islam",     "role" => "Student", "uid" => "23-51234-3", "email" => "rafiul@student.aiub.edu", "joined" => "2026-12-01", "status" => "Pending"],
        ["id" => 5, "name" => "Sadia Rahman",     "role" => "Alumni",  "uid" => "17-33456-1", "email" => "sadia.r@yahoo.com",       "joined" => "2026-12-05", "status" => "Pending"],
        ["id" => 6, "name" => "Mahin Chowdhury",  "role" => "Student", "uid" => "21-44012-2", "email" => "mahin@student.aiub.edu",  "joined" => "2026-09-14", "status" => "Suspended"],
        ["id" => 7, "name" => "Farhana Akter",    "role" => "Teacher", "uid" => "T-1107",     "email" => "farhana@aiub.edu",        "joined" => "2026-11-11", "status" => "Active"],
    ];
    $_SESSION["cb_listings"] = [
        ["id" => 101, "title" => "Data Structures (Cormen) 3rd Ed.",  "course" => "CSE 2103", "seller" => "Tanvir Ahmed",    "price" => 650,  "type" => "Textbook",        "status" => "Pending"],
        ["id" => 102, "title" => "EEE Semester 5 Full Bundle",        "course" => "EEE 3101", "seller" => "Sadia Rahman",    "price" => 2400, "type" => "Semester Bundle", "status" => "Pending"],
        ["id" => 103, "title" => "Scientific Calculator fx-991ES",    "course" => "MAT 1102", "seller" => "Rafiul Islam",    "price" => 900,  "type" => "Lab Instrument",  "status" => "Approved"],
        ["id" => 104, "title" => "Compiler Design Handwritten Notes", "course" => "CSE 4105", "seller" => "Mahin Chowdhury", "price" => 150,  "type" => "Lecture Notes",   "status" => "Flagged"],
        ["id" => 105, "title" => "Physics Lab Kit (used)",            "course" => "PHY 1101", "seller" => "Nusrat Jahan",    "price" => 1200, "type" => "Lab Instrument",  "status" => "Approved"],
    ];
    $_SESSION["cb_reports"] = [
        ["id" => 501, "subject" => "Seller did not show up at meetup", "reporter" => "Rafiul Islam", "against" => "Mahin Chowdhury", "date" => "2026-12-08", "priority" => "High",   "status" => "Open"],
        ["id" => 502, "subject" => "Notes are photocopied, not original", "reporter" => "Tanvir Ahmed", "against" => "Mahin Chowdhury", "date" => "2026-12-09", "priority" => "Medium", "status" => "Open"],
        ["id" => 503, "subject" => "Wrong edition delivered",          "reporter" => "Farhana Akter","against" => "Tanvir Ahmed",    "date" => "2026-11-30", "priority" => "Low",    "status" => "Resolved"],
    ];
    $_SESSION["cb_admin_seeded"] = true;
}

// Change the status of one row (user / listing / report). Returns the row label or null.
function updateStatus($table, $id, $newStatus)
{
    foreach ($_SESSION[$table] as $i => $row) {
        if ($row["id"] == $id) {
            $_SESSION[$table][$i]["status"] = $newStatus;
            if (isset($row["name"])) {
                return $row["name"];
            }
            if (isset($row["title"])) {
                return $row["title"];
            }
            return $row["subject"];
        }
    }
    return null;
}

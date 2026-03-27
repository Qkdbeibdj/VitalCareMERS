# Maritime Medical Electronic Record System (MERS)
### Version 1.0 · PHP 8 + MySQL · No Framework

---

## 📁 Complete Folder Structure

```
mers/                                   ← Project root (place inside htdocs)
│
├── app/                                ← All PHP logic (NOT web-accessible)
│   ├── config/
│   │   └── config.php                 ← DB credentials, constants, app URL
│   │
│   ├── core/                          ← Core framework classes
│   │   ├── Bootstrap.php              ← Single file that loads everything
│   │   ├── Database.php               ← PDO singleton — use db() anywhere
│   │   ├── Auth.php                   ← Login, logout, session guards, CSRF
│   │   ├── AuditLog.php               ← Writes actions to audit_logs table
│   │   └── Flash.php                  ← One-time session flash messages
│   │
│   ├── models/                        ← One model class per database table
│   │   ├── UserModel.php              ← users table
│   │   ├── StudentModel.php           ← students table
│   │   ├── MedicalModel.php           ← medical_records table
│   │   └── CertificateModel.php       ← certificates table
│   │
│   ├── helpers/                       ← Pure utility functions
│   │   ├── HtmlHelper.php             ← e(), resultBadge(), certBadge(), csrfInput()
│   │   ├── DateHelper.php             ← fmtDate(), fmtDateTime()
│   │   └── FileHelper.php             ← saveCertificateUpload()
│   │
│   └── views/
│       └── layouts/                   ← Reusable page wrappers
│           ├── admin_header.php       ← Admin sidebar + topbar (opening tags)
│           ├── admin_footer.php       ← Admin scripts + closing tags
│           ├── student_header.php     ← Student sidebar + topbar
│           └── student_footer.php     ← Student closing tags
│
├── assets/                            ← Static files served to browser
│   ├── css/
│   │   ├── main.css                   ← All shared styles (sidebar, cards, tables)
│   │   └── login.css                  ← Login page specific styles
│   └── js/
│       └── app.js                     ← Sidebar toggle, DataTables, helpers
│
├── public/                            ← WEB ROOT — htdocs points here (or subfolder)
│   ├── index.php                      ← Login page
│   ├── logout.php                     ← Logout handler
│   │
│   ├── admin/                         ← Admin-only pages (redirect if not admin)
│   │   ├── dashboard.php              ← Stats overview + recent activity
│   │   ├── students.php               ← Add / edit / delete students
│   │   ├── import_students.php        ← Bulk CSV upload
│   │   ├── medical_records.php        ← Encode / edit / delete test results
│   │   ├── certificates.php           ← Approve / upload / release certificates
│   │   ├── reports.php                ← Full student × test matrix report
│   │   ├── export_report.php          ← CSV download of full report
│   │   └── audit_logs.php             ← System audit trail viewer
│   │
│   └── student/                       ← Student-only pages (redirect if not student)
│       ├── dashboard.php              ← Test checklist + eligibility status
│       ├── my_records.php             ← Read-only test history
│       ├── certificate_request.php    ← Submit request + track status + download
│       └── my_account.php             ← Change password
│
├── database/
│   └── maritime_mers.sql              ← Full schema + seed data (import in phpMyAdmin)
│
├── storage/                           ← All server-side stored files
│   ├── uploads/
│   │   ├── certificates/              ← Uploaded certificate files (PDF/images)
│   │   └── attachments/               ← Other uploaded attachments
│   ├── exports/                       ← Generated export files
│   └── logs/                          ← Application logs (if any)
│
└── README.md                          ← This file
```

---

## ⚙️ Requirements

| Requirement | Minimum Version |
|-------------|----------------|
| PHP         | 8.0            |
| MySQL       | 5.7 or MariaDB 10.3 |
| Apache      | 2.4 (mod_rewrite) |
| XAMPP       | 8.0+           |

---

## 🗄️ phpMyAdmin Setup (Step by Step)

### Step 1 — Start XAMPP
1. Open **XAMPP Control Panel**
2. Click **Start** next to **Apache**
3. Click **Start** next to **MySQL**

### Step 2 — Open phpMyAdmin
Open your browser → go to `http://localhost/phpmyadmin`

### Step 3 — Create the Database
1. Click **"New"** in the left sidebar
2. Database name: `maritime_mers`
3. Collation: `utf8mb4_unicode_ci`
4. Click **"Create"**

### Step 4 — Import the SQL Schema
1. Click on **`maritime_mers`** in the left sidebar
2. Click the **"Import"** tab at the top
3. Click **"Choose File"** → select `database/maritime_mers.sql`
4. Click **"Go"** at the bottom
5. You should see: *"Import has been successfully finished"*

---

## 🔧 Configuration

Open **`app/config/config.php`** and set:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // your MySQL username
define('DB_PASS', '');           // your MySQL password (blank for XAMPP default)
define('DB_NAME', 'maritime_mers');

// Must match where your project lives in htdocs:
define('APP_URL', 'http://localhost/mers/public');
```

---

## 📂 Place Files in XAMPP

Copy the entire `mers/` folder to:
- **Windows XAMPP** → `C:/xampp/htdocs/mers/`
- **WAMP** → `C:/wamp64/www/mers/`
- **Linux** → `/var/www/html/mers/`

Then visit: `http://localhost/mers/public/`

---

## 🔐 Default Login Credentials

| Role    | Email                  | Password      |
|---------|------------------------|---------------|
| Admin   | admin@maritime.edu     | Admin@2024    |
| Student | juan@maritime.edu      | Student@2024  |

> ⚠️ Change these immediately after setup!

---

## 📋 Required Medical Tests (Business Logic)

A student must pass **ALL 5** tests to be eligible for a certificate:

1. General Check-up
2. Blood Test
3. Drug Test
4. Hearing Test
5. Chest X-ray

---

## 📤 CSV Import Format

Column order (row 1 is header, skipped automatically):

| # | Column        | Required | Example               |
|---|---------------|----------|-----------------------|
| 1 | student_code  | Yes      | 2024-00002            |
| 2 | last_name     | Yes      | Santos                |
| 3 | first_name    | Yes      | Maria                 |
| 4 | middle_name   | No       | Cruz                  |
| 5 | gender        | Yes      | Female                |
| 6 | birthdate     | Yes      | 2003-08-20            |
| 7 | email         | Yes      | maria@maritime.edu    |
| 8 | course        | Yes      | BS Marine Engineering |
| 9 | year_level    | No       | 1                     |
|10 | section       | No       | B                     |
|11 | contact_no    | No       | 09187654321           |

Download the template directly from the Import page inside the admin panel.

---

## 🔒 Security Features

- Passwords hashed with **bcrypt** (cost 12)
- **CSRF tokens** on every form (`_token` field)
- **Session timeout** after 1 hour
- **Role-based guards** on every page (`requireAdmin()` / `requireStudent()`)
- **Audit trail** — every add/edit/delete is logged with user + IP
- PDO **prepared statements** — no SQL injection

---

## 🛠️ Troubleshooting

| Problem | Solution |
|---------|---------|
| Blank page | Enable PHP errors in `php.ini`: `display_errors = On` |
| DB connection failed | Check `config.php` credentials; ensure MySQL is running |
| File upload fails | Make `storage/uploads/certificates/` writable: `chmod 775` |
| CSS not loading | Verify `APP_URL` in `config.php` exactly matches your URL |
| "CSRF token mismatch" | Clear browser cookies/session and try again |
| DataTables not loading | Check browser console for jQuery/CDN errors |

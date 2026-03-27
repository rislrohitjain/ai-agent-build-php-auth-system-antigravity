# AI Agent Build - Core PHP Auth System
**Lead Architect & Visionary:** Rohit Jain

This is a lightweight, high-performance authentication system built entirely using strictly Core PHP, PDO, and Bootstrap 5 without relying on heavy external frameworks (like Laravel or Symphony).

## 🚀 Features
- **Role-Based Access Control (RBAC)**: Strict separation between standard Users and the `SuperAdmin` (User ID 1).
- **Stateless JWT API Endpoints**: A dedicated zero-dependency JSON Web Token engine for mobile and decoupled frontend authentication (`/api/login.php`).
- **Admin Analytics Dashboard**: A sleek graphical interface deployed natively on `profile.php`, utilizing Chart.js to visually map registration velocities over a 7-day period.
- **Full CRUD Management**: A dedicated backend portal (`admin_users.php`) for the SuperAdmin to securely Create, Read, Update, and Delete system credentials via strict interactive Modals.
- **Reporting & Data Export**: Integrated MySQL Stored Procedures piped perfectly into secure HTML `[Export Excel]` download streams targeting native PHP stream logic.
- **Secure File Uploads**: Rigorously hard-coded Profile picture engine boasting strict MIME verification (`getimagesize()`) and size limitations preventing remote code executions (RCE).
- **Automated Security Checkpoints**: BCRYPT password hash layers, `htmlspecialchars()` strict string escaping, and full PDO prepared statements destroying any capacity for SQL injections.

## 🛠️ Technology Stack
- **Language**: PHP 8.1+ (Raw PHP, zero Composer/Vendor dependencies)
- **Database**: MySQL 8.0+
- **Frontend Architecture**: Bootstrap 5.3 CDN, Chart.js, Bootstrap Icons
- **Security Formats**: `PASSWORD_BCRYPT` (Cost 12+), IIS/Apache specific Web Config overrides.

## 👩‍💻 Agent Skill Orchestration
This repository was entirely constructed from zero to production by specialized AI Agents operating exactly like a live corporate software delivery team:
* **`@ba`**: Formulated the Business Logic & User Stories defining Admin vs Local User constraints.
* **`@dba`**: Provisioned the MySQL architecture (`schema.sql`) and wrote advanced Stored Procedures natively onto the database.
* **`@api`**: Authored the completely isolated JSON response REST nodes.
* **`@designer`**: Wired the interactive Bootstrap data grids and crafted HTML popup windows.
* **`@dev`**: Constructed the core PHP engine seamlessly tying the layout, Database, and logic loops together.
* **`@tester`**: Automated a headless Browser Subagent to click through the web server to simulate human UI validation, test JWT issuance flows, and upload static pictures securely.
* **`@git`**: Formulated Repository pipelines, wrote semantic commit logs, constructed the `.gitignore` rules, and pushed code streams strictly to specific remote origins.
* **`@report`**: Developed the native Excel `php://output` fast-download pathways without busting memory.
* **`@finance` & `@devops`**: Formulated explicit live server Operating Procedures (SOPs) restricting server bandwidth costs and handling Zero-Day IIS ACL configurations.

## 🖥️ Live Environment Installation
1. Transfer the application files cleanly into an IIS `wwwroot` or Nginx `public_html` block.
2. Edit `db.php` to insert your explicit remote SQL credentials.
3. Import the initial table structures from `database/schema.sql` into the SQL target.
4. Execute `seed.php` via a browser temporarily to build the SuperAdmin record and 10 tester profiles. *Immediately delete `seed.php`.*
5. Set recursive IIS ACL permissions (`icacls`) to exclusively permit Web Server user writes solely inside the `/uploads/` bucket.

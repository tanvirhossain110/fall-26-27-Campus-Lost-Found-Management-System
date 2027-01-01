CAMPUS LOST & FOUND MANAGEMENT SYSTEM
CSC 3215 Web Technologies - PHP + MySQL

REQUIREMENTS
- XAMPP with Apache, MySQL and PHP 8+
- MySQLi extension enabled

INSTALLATION
1. Extract the campus_lost_found folder into C:\xampp\htdocs.
2. Start Apache and MySQL in XAMPP Control Panel.
3. Open http://localhost/phpmyadmin.
4. Import the single file: database/campus_lost_found.sql.
5. Open http://localhost/campus_lost_found/.

DATABASE
- The project has one SQL file only.
- For a fresh installation, import campus_lost_found.sql once.
- If an older database already exists and contains project data, export a backup first. The schema is designed for a fresh project setup; old table structures may need to be recreated before import.

ADMIN DEMO ACCOUNT
Email: admin@campus.edu
Password: admin123
Role: Admin
Mobile: 01700000000

Student, Faculty, Officer and Verifier accounts can register. Signup requires full name, email, mobile number and password. Admin accounts are created by the administrator.

ROLE FEATURES
Student / Faculty:
- Lost Item Report and Found Item Post (add, view, edit, delete, search)
- Search & Claim Request with ownership proof
- Lost Item Matching
- Digital Claim Pass with print option
- My Profile: edit name, email and mobile; change password

Lost & Found Officer:
- Manage Found Items
- Collection Appointments
- Item Storage Allocation
- Item Handover using the officer-issued Collection Appointment Claim Pass Code
- Handover History
- Found Item Report with date, category and status filters
- My Profile

Claim Verification Officer:
- Claim Evidence Review
- Ownership Verification Checklist
- Multiple Claim Comparison
- Ownership Verification Decision with reason
- Claim Decision Report
- Disputed Claim Investigation
- My Profile

Admin:
- User Management and Role Management
- Category Management and Campus Location Management
- Reports & Analytics
- Lost Item Location Analysis
- Category-wise Statistics
- Unclaimed Item Report
- System Activity Log
- My Profile

MVC AND COURSE TOPICS
- index.php is the front controller.
- controllers handle requests, models contain database work, and views display pages.
- Models and controllers use small PHP classes where the lecture examples use OOP.
- All database access uses MySQLi procedural functions and prepared statements.
- Forms use server-side validation. Sessions maintain login state and a cookie remembers only the email address.
- Passwords use password_hash() and password_verify().
- CSRF tokens protect POST forms. htmlspecialchars() is used when outputting user data.
- The activity log uses PHP file handling in storage/logs/activity.log.
- api/found-items.php returns JSON and is used by fetch() for AJAX found-item search.

TESTING
Run PHP syntax checks on the project files. Then test the workflows in XAMPP after importing the SQL file. The project archive has not been tested against your local XAMPP database, so confirm the database connection settings in config/database.php if your MySQL password is different.


SHARING THE DATABASE WITH A GROUPMATE
------------------------------------
The default configuration connects to the local XAMPP database on localhost. Importing the SQL file on another computer creates a separate copy; it does not keep two computers synchronized.

For live shared updates, both computers must connect to the same MySQL database hosted on a server that permits connections from both computers. Configure the same CAMPUS_DB_HOST, CAMPUS_DB_PORT, CAMPUS_DB_NAME, CAMPUS_DB_USER and CAMPUS_DB_PASS values for both installations. Never publish the database password in a public repository.

To give a groupmate a copy of the current records, export the existing campus_lost_found database from phpMyAdmin with both Structure and Data selected, then send that exported SQL file. The included database/campus_lost_found.sql is the project schema/setup file and cannot contain records currently stored only in your local XAMPP database.


COLLECTION PASS CODE WORKFLOW
1. The verifier approves a claimant's claim.
2. In Manage Found Items, each item receives an automatic FND-000001 style Unique ID.
3. In Collection Appointments, the officer selects the approved found item by its Unique ID, enters the claimant's name, visit date/time, and creates a unique Claim Pass Code.
4. At Item Handover, the officer enters the same Claim Pass Code and receiver name.
5. The system matches the code to the appointment, checks the linked found item has exactly one approved claim, and completes the handover. The claim and found-item status then change to Collected.

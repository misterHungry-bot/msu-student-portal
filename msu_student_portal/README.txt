MSU STUDENT PORTAL — SETUP GUIDE
================================

FEATURES
- Home page with supplied MSU campus image
- Student services page
- Student registration
- Student login/logout
- Weekly timetable
- Admin timetable management (add, edit, delete)
- MySQL database with password hashing and prepared statements

IMPORTANT SUBJECT EXCLUSION
CMT10503 — Basic of Linear Algebra and Calculus — is intentionally excluded from the sample timetable. The admin form also blocks adding this subject code.

REQUIREMENTS
- XAMPP (Apache + MySQL)
- PHP 8.0+ recommended
- MySQL / MariaDB
- VS Code or another code editor

INSTALLATION
1. Copy the complete "msu_student_portal" folder into:
   C:\xampp\htdocs\
2. Open XAMPP Control Panel.
3. Start Apache and MySQL.
4. Open http://localhost/phpmyadmin
5. Select the Import tab, choose database.sql from this folder and click Import.
   (The SQL creates the msu_student_portal database and sample timetable.)
6. Open this address once:
   http://localhost/msu_student_portal/setup_admin.php
7. The page creates the first administrator account. Immediately delete
   setup_admin.php from the project folder after it runs.
8. Open the website:
   http://localhost/msu_student_portal/

ADMIN LOGIN
Email: admin@msu.local
Password: Admin123!
Change this password before using the project beyond a classroom demonstration.
After login, choose "Manage Timetable" in the navigation.

STUDENT ACCOUNT
Choose Register, enter a student ID, full name, email and password (minimum 8 characters), then sign in.

DATABASE CONFIGURATION
Default XAMPP settings are used in includes/db.php:
Host: 127.0.0.1
Database: msu_student_portal
Username: root
Password: (blank)
If your MySQL root account has a password, update $pass in includes/db.php.

TIMETABLE NOTES
The sample schedule was transcribed from the timetable image provided. Some entries in the image are small, so verify room names, lecturer spellings and exact class times against your official timetable before submission. The timetable is sample data and may be edited by the administrator.

SECURITY / PROJECT SCOPE
This is an introductory classroom project, not a production university system. Use HTTPS, stronger account recovery, persistent remember-me tokens, role-management controls, audit logs and additional security review before any real deployment.


UPDATED NAVIGATION
The root website opens the login page for visitors who are not signed in. After a student signs in, the Home link in the navigation opens the full Home page. Students can then move between Home, Services and View Timetable.


LOGIN FLOW (UPDATED)
1. Open http://localhost/msu_student_portal/
2. Visitors who are not signed in are sent to the Login page.
3. After a student signs in, the portal opens the Home page.
4. Admin accounts open the timetable management page after sign-in.
5. Log out returns to the Login page.

IMPORTANT: Replace your existing C:\xampp\htdocs\msu_student_portal folder with this new folder. Keep the folder name exactly msu_student_portal. The database does not need to be imported again if it is already set up.

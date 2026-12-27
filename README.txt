STUDENT REGISTRATION SYSTEM SETUP GUIDE
======================================

FILES INCLUDED
--------------
1. index.php      - Student registration form
2. register.php   - Form processor
3. config.php     - Database connection settings
4. schema.sql     - Database and table creation script

--------------------------------------
1. HOW TO IMPORT schema.sql USING phpMyAdmin
--------------------------------------
1. Start Apache and MySQL in XAMPP/WAMP/MAMP.
2. Open your browser and go to: http://localhost/phpmyadmin
3. Click the Import tab.
4. Click Choose File and select schema.sql.
5. Click Go.
6. The database student_registration_system and table registrations will be created.

--------------------------------------
2. HOW TO IMPORT USING MYSQL COMMAND LINE
--------------------------------------
1. Open Command Prompt or Terminal.
2. Navigate to your MySQL bin folder if necessary.
3. Run this command:

   mysql -u root -p < schema.sql

4. When prompted for password, press Enter if your root password is empty.

--------------------------------------
3. HOW TO CONFIGURE DATABASE CREDENTIALS
--------------------------------------
Open config.php and confirm these values:

   $host = "localhost";
   $username = "root";
   $password = "";
   $database = "student_registration_system";

If your MySQL setup uses a different username or password, change them there.

--------------------------------------
4. HOW TO RUN USING XAMPP / WAMP / MAMP
--------------------------------------
1. Copy the project folder into your local web server folder:
   - XAMPP: htdocs
   - WAMP: www
   - MAMP: htdocs

   Example:
   C:\xampp\htdocs\student_registration_system\

2. Start Apache and MySQL.
3. Open your browser.
4. Visit:

   http://localhost/student_registration_system/

or

   http://localhost/student_registration_system/index.php

--------------------------------------
5. HOW TO TEST THE SYSTEM
--------------------------------------
1. Open the registration page in your browser.
2. Fill in all personal details.
3. Enter all 5 course names and codes.
4. Click Submit Registration.
5. If the insert is successful, a success message will appear.
6. If something is wrong, an error message will appear.
7. If the same Student ID is used twice, the system will show an error because Student ID must be unique.

--------------------------------------
6. NOTES
--------------------------------------
- The system uses prepared statements for security.
- All fields are required.
- The backend is written in simple PHP using MySQLi.

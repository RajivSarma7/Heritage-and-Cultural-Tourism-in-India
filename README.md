Simple Heritage and Cultural Management System (Beginner-level)
Setup:
1. Place this folder in your XAMPP htdocs (or point Apache document root to it).
2. Import the SQL file `db.sql` into MySQL (use phpMyAdmin or mysql CLI). Default DB name: heritage_db
3. Update `config.php` with your MySQL username/password.
4. Start XAMPP (Apache + MySQL). Visit http://localhost/heritage_project/ in your browser.

Includes:
- register/login
- tours -> packages -> booking (select guide/transport)
- simple payment UI & DB update
- user home shows previous tours

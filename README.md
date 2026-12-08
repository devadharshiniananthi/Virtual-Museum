# Virtual Museum Web App

## Requirements
- XAMPP (Apache + MySQL)
- PHP 7.4+ / MySQL 5.7+
- Browser

## Setup Instructions
1. Copy `virtualmuseum` folder into `C:\xampp\htdocs\`
2. Start Apache and MySQL in XAMPP
3. Open phpMyAdmin: http://localhost/phpmyadmin
4. Import `database/virtualmuseum.sql` to create the database
5. Update `config.php` with your database credentials:
   ```php
   $servername = "localhost";
   $username = "root";
   $password = "";
   $dbname = "virtualmuseum";
# Lost & Found Platform (f-lost)

A community platform for reporting lost people, cars and mobiles, built with native PHP and MySQL.

## Features
- Categorized posts (people, cars, mobiles)
- Comments on posts
- User registration/login
- Admin panel for managing users and posts

## Tech Stack
- PHP (native, no framework)
- MySQL
- HTML / CSS / JavaScript / Bootstrap

## Run Locally (XAMPP)
1. Install [XAMPP](https://www.apachefriends.org/) and start Apache + MySQL.
2. Copy this folder into `xampp/htdocs/`.
3. Create a MySQL database named `lost` (or your own name) in phpMyAdmin.
4. Import `lost.sql` (schema only — sample data was removed).
5. Copy each `connect.example.php` / `connection_db.example.php` to `connect.php` / `connection_db.php` in the same folder and set your database name and credentials.
6. Open `http://localhost/f-lost/` in your browser.

## About This Project
Built by Abdalla Elsalhy between 2019 and 2022 as an independent/graduation-era project. It ran locally with XAMPP/EasyPHP and was never deployed online; it is shared here as a portfolio piece showing end-to-end PHP/MySQL development: database design, authentication, CRUD, and admin dashboards.

# CineScope — Movie Review Platform

A PHP and MySQL movie discovery and review website built for the Web Technologies laboratory.

## Features
- Responsive home page and movie catalogue
- Search by title/director and filter by genre
- Movie detail pages with average ratings and reviews
- Student/member registration and login
- One review per user per movie (users can update their review)
- Personal watchlist
- Admin dashboard to add movies and view catalogue statistics
- CSV-free, database-backed PHP/MySQL application

## Run locally (Windows + XAMPP)
1. Copy `04_CineScope` into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from XAMPP.
3. Open phpMyAdmin and import `database/schema.sql`.
4. Check `config.php` database credentials (default XAMPP root / blank password).
5. Visit `http://localhost/04_CineScope/setup_admin.php` and create the first admin (password minimum 10 characters).
6. Delete `setup_admin.php` immediately after admin creation.
7. Open `http://localhost/04_CineScope/`.

## Notes
- The SQL file inserts three sample movie entries. Replace or extend them through the admin dashboard.
- Poster URLs are optional. For classroom screenshots, use permitted poster assets or neutral placeholders; do not hotlink copyrighted posters without permission.
- Use fictional test accounts and sample reviews for demonstrations.
- Before public deployment, change database credentials, enable HTTPS, and configure secure production settings.
- This project has been generated as a starter implementation. Test every workflow in XAMPP before submission.

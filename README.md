# Little Star School

A PHP-based school management system for administration, teachers, and students.

## Structure

- `admin/` - Admin dashboard and management pages
- `teacher/` - Teacher dashboard and attendance/marks pages
- `student/` - Student dashboard and results pages
- `assets/` - CSS and JavaScript assets
- `includes/` - Authentication and database connection utilities

## Setup

1. Place the project in your web server root (e.g. `htdocs` for XAMPP).
2. Import `database.sql` into MySQL.
3. Configure `includes/db.php` with your database credentials.
4. Open the app in your browser (e.g. `http://localhost/LittleStarSchool`).

## Notes

- Use `login.php` to access the portal.
- Admin features are under `admin/`.
- Teacher and student portals have separate directories.

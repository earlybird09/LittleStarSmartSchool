<?php
require 'includes/db.php';

$admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
$conn->query("UPDATE admins SET password = '$admin_pass'");

$teacher_pass = password_hash('teacher123', PASSWORD_DEFAULT);
$conn->query("UPDATE teachers SET password = '$teacher_pass'");

$student_pass = password_hash('student123', PASSWORD_DEFAULT);
$conn->query("UPDATE students SET password = '$student_pass'");

echo "Passwords updated successfully!";
?>

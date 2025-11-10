<?php
require_once '../lib/session_check.php'; require_role('faculty'); require_once '../lib/database.php';
$db = new Database(); $faculty_id = $_SESSION['user']['faculty_id'];
$courses = $db->conn->query("SELECT c.* FROM courses c JOIN faculty_courses fc ON fc.course_id=c.id WHERE fc.faculty_id={$faculty_id}");
?>
<!doctype html><html><head><meta charset="utf-8"><title>Select Course</title>
<link rel="stylesheet" href="/css/style.css"></head><body>
<div class="container">
<h3>Select Course to Mark Attendance</h3>
<form method="get" action="take_attendance.php">
<div class="form-row"
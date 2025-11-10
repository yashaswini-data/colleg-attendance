<?php
// Run this file once to create DB and sample data if you prefer via PHP instead of importing the SQL file.
// Make sure MySQL user has privileges.
$mysqli = new mysqli('localhost','root','');
if ($mysqli->connect_error) { die('Connect error: '.$mysqli->connect_error); }
$sql = file_get_contents(__DIR__ . '/../sql/college_attendance_schema.sql');
if (!$sql) { die('SQL file missing.'); }
foreach (array_filter(array_map('trim', explode(";", $sql))) as $stmt) {
if ($stmt) { $mysqli->query($stmt); }
}
echo "Database and tables created (or already existed).\n";
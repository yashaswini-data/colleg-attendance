<?php
require_once("../lib/database.php");
session_start();

$db = new Database();
$course_id = $_POST['course_id'];
$statuses = $_POST['status'];
$date = date('Y-m-d');
$marked_by = $_SESSION['faculty_id'];

foreach($statuses as $sid => $status) {
    $sql = "INSERT INTO attendance (student_id, course_id, attendance_date, status, marked_by)
            VALUES ($sid, $course_id, '$date', '$status', $marked_by)";
    $db->conn->query($sql);
}

echo "<script>alert('Attendance Recorded Successfully!'); window.location.href='dashboard.php';</script>";
?>

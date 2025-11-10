<?php
session_start();
require_once '../lib/database.php';
require_once '../lib/session_check.php';
require_role('student');

$db = new Database();
$conn = $db->getConnection();

// 🔹 Adjust based on how your session stores student info
$student_id = isset($_SESSION['student_id']) ? $_SESSION['student_id'] : $_SESSION['user']['student_id'];

$result = $conn->query("
    SELECT c.id, c.course_name
    FROM courses c
    JOIN enrollments e ON e.course_id = c.id
    WHERE e.student_id = $student_id
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h1>Welcome Student</h1>

<nav>
    <a href="student_view_attendance.php">View Attendance Summary</a> |
    <a href="student_detailed_history.php">View Detailed Attendance</a> |
    <a href="../logout.php">Logout</a>
</nav>

<h2>Your Courses</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>Course ID</th>
        <th>Course Name</th>
    </tr>
    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['course_name']}</td>
                 </tr>";
        }
    } else {
        echo "<tr><td colspan='2'>No courses found for your enrollment.</td></tr>";
    }
    ?>
</table>
</body>
</html>

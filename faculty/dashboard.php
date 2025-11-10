<?php
session_start();
require_once("../lib/database.php");
require_once("../lib/session_check.php");
require_role('faculty');

$db = new Database();
$conn = $db->getConnection();

$faculty_id = $_SESSION['faculty_id'];

// Fetch courses assigned to this faculty
$courses = $conn->query("SELECT * FROM courses WHERE faculty_id = $faculty_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Welcome, <?php echo $_SESSION['username']; ?></h1>
    <nav>
        <a href="take_attendance.php">Take Attendance</a> |
        <a href="reports.php">Reports</a> |
        <a href="../logout.php">Logout</a>
    </nav>

    <h2>Your Courses</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Course ID</th>
            <th>Course Name</th>
        </tr>
        <?php if ($courses && $courses->num_rows > 0): ?>
            <?php while ($row = $courses->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['course_name']; ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="2">No courses assigned.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>


<?php
session_start();
require_once("../lib/database.php");
require_once("../lib/session_check.php");
require_role('faculty');

$db = new Database();
$conn = $db->getConnection();
$faculty_id = $_SESSION['faculty_id'];

$courses = $conn->query("SELECT * FROM courses WHERE faculty_id = $faculty_id");

if (isset($_POST['course_id'])) {
    $course_id = $_POST['course_id'];
    $attendance = $conn->query("
        SELECT s.name AS student_name,
               COUNT(a.id) AS total_classes,
               SUM(CASE WHEN a.status = 'P' THEN 1 ELSE 0 END) AS present_classes
        FROM attendance a
        JOIN students s ON s.id = a.student_id
        WHERE a.course_id = $course_id
        GROUP BY s.id
    ");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Reports</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h1>Generate Attendance Reports</h1>

<form method="POST">
    <label>Select Course:</label>
    <select name="course_id" required>
        <option value="">-- Select Course --</option>
        <?php while ($c = $courses->fetch_assoc()): ?>
            <option value="<?php echo $c['id']; ?>"><?php echo $c['course_name']; ?></option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Generate Report</button>
</form>

<?php if (isset($attendance)): ?>
    <table border="1" cellpadding="10">
        <tr>
            <th>Student Name</th>
            <th>Total Classes</th>
            <th>Present</th>
            <th>Attendance %</th>
        </tr>
        <?php while ($row = $attendance->fetch_assoc()):
            $percent = ($row['total_classes'] > 0)
                ? round(($row['present_classes'] / $row['total_classes']) * 100, 2)
                : 0; ?>
            <tr>
                <td><?php echo $row['student_name']; ?></td>
                <td><?php echo $row['total_classes']; ?></td>
                <td><?php echo $row['present_classes']; ?></td>
                <td><?php echo $percent; ?>%</td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php endif; ?>

<a href="dashboard.php">Back to Dashboard</a>
</body>
</html>

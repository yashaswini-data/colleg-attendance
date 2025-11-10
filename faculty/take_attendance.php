<?php
session_start();
require_once("../lib/database.php");

if (!isset($_SESSION['faculty_id'])) {
    header("Location: faculty_login.php");
    exit();
}

$db = new Database();
$conn = $db->getConnection();
$faculty_id = $_SESSION['faculty_id'];

// Fetch courses linked to this faculty
$courses = $conn->query("SELECT * FROM courses WHERE faculty_id = $faculty_id");

if (isset($_POST['course_id'])) {
    $course_id = $_POST['course_id'];
    // Fetch students (for now all students — you can later filter by course if needed)
    $students = $conn->query("SELECT * FROM students");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Attendance</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Take Attendance</h1>
    <form method="POST">
        <label>Select Course:</label>
        <select name="course_id" required>
            <option value="">-- Select --</option>
            <?php while ($c = $courses->fetch_assoc()): ?>
                <option value="<?php echo $c['id']; ?>"><?php echo $c['course_name']; ?></option>
            <?php endwhile; ?>
        </select>
        <button type="submit">Load Students</button>
    </form>

    <?php if (isset($students)): ?>
        <form method="POST" action="process_attendance.php">
            <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
            <table border="1" cellpadding="10">
                <tr>
                    <th>Student Name</th>
                    <th>Status (P/A)</th>
                </tr>
                <?php while ($s = $students->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $s['name']; ?></td>
                    <td>
                        <select name="attendance[<?php echo $s['id']; ?>]">
                            <option value="P">Present</option>
                            <option value="A">Absent</option>
                        </select>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
            <button type="submit">Submit Attendance</button>
        </form>
    <?php endif; ?>
</body>
</html>

<?php
require_once '../lib/database.php';
require_once '../lib/session_check.php';
require_role('student');

$db = new Database();
$conn = $db->getConnection();
$student_id = $_SESSION['student_id'];

$courses = $conn->query("
    SELECT c.id, c.course_name
    FROM courses c
    JOIN enrollments e ON e.course_id = c.id
    WHERE e.student_id = $student_id
");

$records = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = intval($_POST['course_id']);
    $records = $conn->query("
        SELECT attendance_date AS date, status
FROM attendance
WHERE student_id = $student_id AND course_id = $course_id
ORDER BY attendance_date DESC

    ");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Detailed Attendance History</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
  <h1>📅 Detailed Attendance History</h1>

  <form method="POST">
    <label>Select Course:</label>
    <select name="course_id" required>
      <option value="">-- Select Course --</option>
      <?php while ($c = $courses->fetch_assoc()): ?>
        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['course_name']) ?></option>
      <?php endwhile; ?>
    </select>
    <button type="submit" class="btn">View</button>
  </form>

  <table>
    <tr><th>Date</th><th>Status</th></tr>
    <?php if ($records && $records->num_rows > 0): ?>
      <?php while ($r = $records->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($r['date']) ?></td>
          <td><?= htmlspecialchars($r['status']) ?></td>
        </tr>
      <?php endwhile; ?>
    <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
      <tr><td colspan="2">No records found.</td></tr>
    <?php endif; ?>
  </table>

  <a href="student_dashboard.php" class="btn-orange">⬅ Back to Dashboard</a>
</div>
</body>
</html>

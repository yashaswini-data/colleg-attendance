<?php
require_once '../lib/database.php';
require_once '../lib/session_check.php';
require_role('student');

$db = new Database();
$conn = $db->getConnection();
$student_id = $_SESSION['student_id'];

$sql = "
SELECT c.id, c.course_name,
       COUNT(a.id) AS total_classes,
       SUM(CASE WHEN a.status = 'P' THEN 1 ELSE 0 END) AS present_count,
       SUM(CASE WHEN a.status = 'A' THEN 1 ELSE 0 END) AS absent_count
FROM courses c
JOIN enrollments e ON e.course_id = c.id
LEFT JOIN attendance a ON a.course_id = c.id AND a.student_id = e.student_id
WHERE e.student_id = $student_id
GROUP BY c.id, c.course_name
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Attendance Summary</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
  <h1>📊 Attendance Summary</h1>

  <table>
    <tr>
      <th>Course Name</th>
      <th>Total Classes</th>
      <th>Present</th>
      <th>Absent</th>
      <th>Percentage</th>
    </tr>

    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): 
        $percentage = ($row['total_classes'] > 0) ? round(($row['present_count'] / $row['total_classes']) * 100, 2) : 0;
      ?>
        <tr>
          <td><?= htmlspecialchars($row['course_name']) ?></td>
          <td><?= $row['total_classes'] ?></td>
          <td><?= $row['present_count'] ?></td>
          <td><?= $row['absent_count'] ?></td>
          <td><?= $percentage ?>%</td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="5">No attendance records found.</td></tr>
    <?php endif; ?>
  </table>

  <a href="student_dashboard.php" class="btn">⬅ Back to Dashboard</a>
</div>
</body>
</html>

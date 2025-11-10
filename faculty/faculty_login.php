<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Faculty Login - College Attendance</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
  <h1>👨‍🏫 Faculty Login</h1>
  <form action="process_login.php" method="POST">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>
    
    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>
    
    <button type="submit" class="btn-orange">Login</button>
  </form>
  <br>
  <a href="../index.php" class="btn">⬅ Back to Home</a>
</div>

</body>
</html>

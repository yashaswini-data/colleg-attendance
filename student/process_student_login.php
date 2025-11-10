<?php
session_start();
require_once("../lib/database.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $db = new Database();
    $conn = $db->getConnection();

    // Match with students table
    $sql = "SELECT * FROM students WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Set session data
        $_SESSION['user_type'] = 'student';
        $_SESSION['student_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];

        header("Location: student_dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid Student Username or Password!'); window.location.href='student_login.php';</script>";
    }
}
?>

<?php
session_start();
require_once("../lib/database.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $db = new Database();
    $conn = $db->getConnection();

    // Match with faculty table
    $sql = "SELECT * FROM faculty WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Set session data
        $_SESSION['user_type'] = 'faculty';
        $_SESSION['faculty_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];

        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid Faculty Username or Password!'); window.location.href='faculty_login.php';</script>";
    }
}
?>

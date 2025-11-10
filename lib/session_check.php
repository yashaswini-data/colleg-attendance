<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function check_session() {
    if (!isset($_SESSION['user_type'])) {
        header("Location: ../index.php");
        exit();
    }
}

function require_role($role) {
    if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== $role) {
        header("Location: ../index.php");
        exit();
    }
}
?>

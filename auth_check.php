<?php
session_start();
if (empty($_SESSION['logged_in'])) {
    header("Location: /student_information/auth/login.php");
    exit;
}
?>

<?php
session_start();
include 'db.php';

// Check if logged in as student
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student'){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'"));
$student = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM students WHERE user_id='$user_id'"));
?>

<link rel="stylesheet" href="style.css">
<h2>Student Dashboard</h2>
Name: <?php echo $user['name']; ?><br>
Student ID: <?php echo $student['student_id']; ?><br>

<a href="syllabus.php">Syllabus</a><br>
<a href="marks.php">Marks</a><br>
<a href="attendance.php">Attendance</a><br>
<a href="logout.php">Logout</a>
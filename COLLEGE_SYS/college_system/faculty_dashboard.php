<?php
session_start();
include 'db.php';

// Check if logged in as faculty
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'faculty'){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'"));
$faculty = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM faculty WHERE user_id='$user_id'"));
?>

<link rel="stylesheet" href="style.css">
<h2>Faculty Dashboard</h2>
Name: <?php echo $user['name']; ?><br>
Employee ID: <?php echo $faculty['employee_id']; ?><br>

<a href="view_students.php">View Students</a><br>
<a href="update_marks.php">Update Marks</a><br>
<a href="update_attendance.php">Update Attendance</a><br>
<a href="logout.php">Logout</a>
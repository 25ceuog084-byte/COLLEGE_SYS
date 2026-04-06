<link rel="stylesheet" href="style.css">
<?php
include 'db.php';

if(isset($_POST['save'])){
    $student_id = $_POST['student_id'];
    $percentage = $_POST['percentage'];
    mysqli_query($conn,"INSERT INTO attendance (student_id, percentage) VALUES ('$student_id','$percentage')");
    echo "Attendance updated!";
}
?>

<h2>Update Attendance</h2>
<form method="POST">
    Student ID: <input type="text" name="student_id" required><br>
    Attendance %: <input type="number" name="percentage" required><br>
    <button name="save">Save</button>
</form>
<a href="faculty_dashboard.php">Back to Dashboard</a>
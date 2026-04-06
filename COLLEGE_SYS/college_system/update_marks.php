<link rel="stylesheet" href="style.css">
<?php
include 'db.php';

if(isset($_POST['save'])){
    $student_id = $_POST['student_id'];
    $marks = $_POST['marks'];
    mysqli_query($conn,"INSERT INTO marks (student_id, marks) VALUES ('$student_id','$marks')");
    echo "Marks updated!";
}
?>

<h2>Update Marks</h2>
<form method="POST">
    Student ID: <input type="text" name="student_id" required><br>
    Marks: <input type="number" name="marks" required><br>
    <button name="save">Save</button>
</form>
<a href="faculty_dashboard.php">Back to Dashboard</a>
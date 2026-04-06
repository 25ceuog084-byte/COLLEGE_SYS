<link rel="stylesheet" href="style.css">
<?php
include 'db.php';
$result = mysqli_query($conn,"SELECT * FROM students");

echo "<h2>All Students</h2>";
while($row = mysqli_fetch_assoc($result)){
    echo "Student ID: ".$row['student_id']."<br>";
}
?>
<a href="faculty_dashboard.php">Back to Dashboard</a>
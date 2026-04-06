<?php
include 'db.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Insert user into users table
    mysqli_query($conn, "INSERT INTO users (name,email,password,role) 
        VALUES ('$name','$email','$password','$role')");
    $user_id = mysqli_insert_id($conn);

    // Generate ID based on role
    if($role == 'student'){
        $student_id = "STU".rand(1000,9999);
        mysqli_query($conn, "INSERT INTO students (user_id,student_id)
            VALUES ('$user_id','$student_id')");
    } else {
        $employee_id = "EMP".rand(1000,9999);
        mysqli_query($conn, "INSERT INTO faculty (user_id,employee_id)
            VALUES ('$user_id','$employee_id')");
    }

    echo "Registered Successfully!";
}
?>

<link rel="stylesheet" href="style.css">
<h2>Register</h2>
<form method="POST">
    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    Role: 
        <input type="radio" name="role" value="student" required>Student
        <input type="radio" name="role" value="faculty" required>Faculty<br>
    <button name="register">Register</button>
</form>
<a href="login.php">Login Here</a>
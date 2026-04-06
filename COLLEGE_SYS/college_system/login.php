<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $query = mysqli_query($conn,"SELECT * FROM users 
        WHERE email='$email' AND password='$password' AND role='$role'");

    if(mysqli_num_rows($query) > 0){
        $user = mysqli_fetch_assoc($query);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $role;

        if($role == 'student'){
            header("Location: student_dashboard.php");
        } else {
            header("Location: faculty_dashboard.php");
        }
    } else {
        echo "Invalid Credentials!";
    }
}
?>

<link rel="stylesheet" href="style.css">
<h2>Login</h2>
<form method="POST">
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    Role: 
        <input type="radio" name="role" value="student" required>Student
        <input type="radio" name="role" value="faculty" required>Faculty<br>
    <button name="login">Login</button>
</form>
<a href="register.php">Register Here</a><br>
<a href="forgot.php">Forgot Password?</a>
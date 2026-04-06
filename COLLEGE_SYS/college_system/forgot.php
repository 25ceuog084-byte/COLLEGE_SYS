<link rel="stylesheet" href="style.css">
<h2>Forgot Password</h2>
<form method="POST">
    Enter Email: <input type="email" name="email" required><br>
    <button name="reset">Reset Password</button>
</form>

<?php
if(isset($_POST['reset'])){
    // Demo message only
    echo "Password reset link sent to your email (Demo only)";
}
?>
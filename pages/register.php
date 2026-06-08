<?php
session_start();
$msg = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    
    // In real app, save to database here
    // This is demo only
    $_SESSION["loggedin"] = true;
    $_SESSION["name"] = $name;
    $_SESSION["id"] = rand(1, 1000);
    header("location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - AI Study</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 400px; margin-top: 80px;">
        <div class="card">
            <h2 style="text-align: center; margin-bottom: 20px;">Create Account</h2>
            <form action="" method="post">
                <div style="margin-bottom: 15px;">
                    <label>Full Name</label><br>
                    <input type="text" name="name" required style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label>Email</label><br>
                    <input type="email" name="email" required style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label>Password</label><br>
                    <input type="password" name="password" required style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label>Confirm Password</label><br>
                    <input type="password" name="confirm_password" required style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
            </form>
            <p style="text-align: center; margin-top: 15px;">Already have an account? <a href="login.php" style="color: var(--primary);">Login</a></p>
        </div>
    </div>
</body>
</html>
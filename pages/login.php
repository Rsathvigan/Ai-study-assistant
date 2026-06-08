<?php 
$error = "";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    // Simple demo login - in real app use database
    if($_POST["email"] == "student@test.com" && $_POST["password"] == "123456"){
        session_start();
        $_SESSION["loggedin"] = true;
        $_SESSION["name"] = "Student";
        $_SESSION["id"] = 1;
        header("location: dashboard.php");
    } else {
        $error = "Invalid credentials. Try: student@test.com / 123456";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - AI Study</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 400px; margin-top: 100px;">
        <div class="card">
            <h2 style="text-align: center; margin-bottom: 20px;">Welcome Back</h2>
            <?php if($error): ?>
                <p style="color: red; text-align: center; margin-bottom: 15px;"><?php echo $error; ?></p>
            <?php endif; ?>
            <form action="" method="post">
                <div style="margin-bottom: 15px;">
                    <input type="email" name="email" placeholder="Email Address" required style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <input type="password" name="password" placeholder="Password" required style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
            </form>
            <p style="text-align: center; margin-top: 15px;">Don't have an account? <a href="register.php" style="color: var(--primary);">Register</a></p>
            <div style="background: #f0f0f0; padding: 10px; margin-top: 15px; font-size: 0.9rem;">
                <strong>Demo Login:</strong><br>
                Email: student@test.com<br>
                Password: 123456
            </div>
        </div>
    </div>
</body>
</html>
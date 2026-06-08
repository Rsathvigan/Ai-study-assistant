<?php 
session_start();
if(!isset($_SESSION["loggedin"])){ header("location: login.php"); exit; }

// Demo user data
$user = [
    "name" => $_SESSION["name"],
    "email" => "student@university.edu",
    "join_date" => "2024-01-01",
    "total_notes" => 12,
    "total_quizzes" => 8,
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile - AI Study</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .profile-header { text-align: center; padding: 40px; background: var(--white); border-radius: 16px; box-shadow: var(--shadow); }
        .profile-pic { width: 150px; height: 150px; border-radius: 50%; background: var(--primary); color: white; font-size: 4rem; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="brand"><i class="fas fa-graduation-cap"></i> AI Study</div>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="notes.php">Notes</a>
            <a href="chat.php">AI Chat</a>
            <a href="planner.php">Planner</a>
            <button id="theme-toggle"><i class="fas fa-moon"></i></button>
        </div>
    </nav>

    <div class="container" style="margin-top: 40px;">
        <div class="profile-header">
            <div class="profile-pic">
                <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
            </div>
            <h1><?php echo $user['name']; ?></h1>
            <p style="color: var(--text-light);"><?php echo $user['email']; ?></p>
            <p style="margin-top: 10px;">Member since: <?php echo $user['join_date']; ?></p>
            <button class="btn btn-outline" style="margin-top: 15px;">Change Profile Photo</button>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 30px;">
            <div class="card">
                <h3>Account Settings</h3>
                <form>
                    <div style="margin-bottom: 15px;">
                        <label>Full Name</label>
                        <input type="text" value="<?php echo $user['name']; ?>" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label>Email</label>
                        <input type="email" value="<?php echo $user['email']; ?>" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label>New Password</label>
                        <input type="password" placeholder="Enter new password" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;">
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div>

            <div class="card">
                <h3>Activity Summary</h3>
                <div style="margin-top: 20px;">
                    <div style="display: flex; justify-content: space-between; padding: 15px; border-bottom: 1px solid var(--border);">
                        <span><i class="fas fa-file-alt"></i> Notes Uploaded</span>
                        <strong><?php echo $user['total_notes']; ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 15px; border-bottom: 1px solid var(--border);">
                        <span><i class="fas fa-question-circle"></i> Quizzes Taken</span>
                        <strong><?php echo $user['total_quizzes']; ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 15px; border-bottom: 1px solid var(--border);">
                        <span><i class="fas fa-fire"></i> Study Streak</span>
                        <strong>7 Days</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 15px;">
                        <span><i class="fas fa-trophy"></i> Average Score</span>
                        <strong>85%</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>
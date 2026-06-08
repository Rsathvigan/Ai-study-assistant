<?php 
session_start();
if(!isset($_SESSION["loggedin"])){
    header("location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - AI Study</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="brand"><i class="fas fa-graduation-cap"></i> AI Study</div>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="notes.php">Notes</a>
            <a href="chat.php">AI Chat</a>
            <a href="planner.php">Planner</a>
            <a href="logout.php" class="btn btn-outline">Logout</a>
            <button id="theme-toggle"><i class="fas fa-moon"></i></button>
        </div>
    </nav>

    <div class="container" style="margin-top: 40px;">
        <h1>Welcome back, <?php echo $_SESSION["name"]; ?>! 👋</h1>
        
        <!-- Stats Cards -->
        <div class="dash-grid" style="margin-top: 30px;">
            <div class="stat-card">
                <i class="fas fa-file-alt" style="color: var(--primary);"></i>
                <h2>12</h2>
                <p>Notes Uploaded</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-tasks" style="color: var(--accent);"></i>
                <h2>5</h2>
                <p>Pending Tasks</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-chart-line" style="color: var(--success);"></i>
                <h2>85%</h2>
                <p>Avg Quiz Score</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-fire" style="color: var(--danger);"></i>
                <h2>7</h2>
                <p>Day Streak</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <h2 style="margin-top: 40px;">Quick Actions</h2>
        <div class="dash-grid">
            <a href="chat.php" class="card" style="text-align: center;">
                <i class="fas fa-robot fa-2x" style="color: var(--primary);"></i>
                <h3>Ask AI</h3>
                <p>Get instant help</p>
            </a>
            <a href="notes.php" class="card" style="text-align: center;">
                <i class="fas fa-upload fa-2x" style="color: var(--success);"></i>
                <h3>Upload Notes</h3>
                <p>Add new material</p>
            </a>
            <a href="quiz.php" class="card" style="text-align: center;">
                <i class="fas fa-question-circle fa-2x" style="color: var(--accent);"></i>
                <h3>Take Quiz</h3>
                <p>Test yourself</p>
            </a>
            <a href="flashcards.php" class="card" style="text-align: center;">
                <i class="fas fa-cards fa-2x" style="color: var(--warning);"></i>
                <h3>Flashcards</h3>
flashcards.php<?php 
session_start();
if(!isset($_SESSION["loggedin"])){ header("location: login.php"); exit; }

$tasks = [
    ["task" => "Complete Math Assignment", "due" => "2024-01-20 14:00", "status" => "pending"],
    ["task" => "Study for Physics Quiz", "due" => "2024-01-22 09:00", "status" => "pending"],
    ["task" => "Read History Chapter 5", "due" => "2024-01-18 18:00", "status" => "completed"],
];

if(isset($_POST["add_task"])){
    $tasks[] = [
        "task" => $_POST["task"], 
        "due" => $_POST["due_date"], 
        "status" => "pending"
    ];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Study Planner - AI Study</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .task-item { display: flex; justify-content: space-between; align-items: center; padding: 15px; border-bottom: 1px solid var(--border); }
        .task-item:last-child { border-bottom: none; }
        .task-actions { display: flex; gap: 10px; }
        .pending-badge { background: var(--warning); color: white; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; }
        .completed-badge { background: var(--success); color: white; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="brand"><i class="fas fa-graduation-cap"></i> AI Study</div>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="notes.php">Notes</a>
            <a href="chat.php">AI Chat</a>
            <a href="planner.php" style="color: var(--primary);">Planner</a>
            <button id="theme-toggle"><i class="fas fa-moon"></i></button>
        </div>
    </nav>

    <div class="container" style="margin-top: 40px;">
        <h1><i class="fas fa-calendar-alt"></i> Study Planner</h1>
        
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px; margin-top: 30px;">
            <!-- Add Task Form -->
            <div class="card">
                <h3>Add New Task</h3>
                <form action="" method="post">
                    <div style="margin-bottom: 15px;">
                        <input type="text" name="task" placeholder="Task / Subject" required style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <input type="datetime-local" name="due_date" required style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;">
                    </div>
                    <button type="submit" name="add_task" class="btn btn-primary" style="width: 100%;">Add Task</button>
                </form>

                <div class="card" style="margin-top: 20px; background: var(--light);">
                    <h3>Weekly Goal</h3>
                    <div style="margin-top: 15px;">
                        <p>Study Hours: <strong>12 / 20 hrs</strong></p>
                        <div style="background: var(--border); height: 10px; border-radius: 5px; margin-top: 5px;">
                            <div style="background: var(--primary); width: 60%; height: 100%; border-radius: 5px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Task List -->
            <div class="card">
                <h3>My Tasks</h3>
                <div style="margin-top: 15px;">
                    <?php foreach($tasks as $task): ?>
                    <div class="task-item">
                        <div>
                            <h4 style="<?php echo $task['status']=='completed'?'text-decoration: line-through; color: var(--text-light);':''; ?>">
                                <?php echo $task['task']; ?>
                            </h4>
                            <p style="font-size: 0.9rem; color: var(--text-light);">
                                <i class="fas fa-clock"></i> Due: <?php echo $task['due']; ?>
                            </p>
                        </div>
                        <div class="task-actions">
                            <?php if($task['status'] == 'pending'): ?>
                            <a href="#" class="btn btn-success" style="padding: 8px 15px;"><i class="fas fa-check"></i></a>
                            <?php else: ?>
                            <span class="completed-badge">Done</span>
                            <?php endif; ?>
                            <a href="#" class="btn btn-danger" style="padding: 8px 15px;"><i class="fas fa-trash"></i></a>
                        </div>
                    </div>
                    <?
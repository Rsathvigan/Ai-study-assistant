<?php 
session_start();
if(!isset($_SESSION["loggedin"])){ header("location: login.php"); exit; }

// Simple AI simulation
$chat_history = [
    ["user" => "What is Artificial Intelligence?", "ai" => "Artificial Intelligence is the simulation of human intelligence by machines."],
    ["user" => "How do I study effectively?", "ai" => "Try the Pomodoro technique: 25 minutes study, 5 minutes break!"],
];

if($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["message"])){
    $user_msg = $_POST["message"];
    $ai_msg = "That's an interesting question about '$user_msg'. I'm your AI assistant. In a real implementation, this would connect to an NLP API like OpenAI.";
    $chat_history[] = ["user" => $user_msg, "ai" => $ai_msg];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>AI Chat - AI Study</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .chat-container { height: 500px; display: flex; flex-direction: column; }
        .chat-messages { flex: 1; overflow-y: auto; padding: 15px; background: var(--light); border-radius: 12px; margin-bottom: 15px; }
        .message { padding: 12px 16px; border-radius: 12px; margin-bottom: 12px; max-width: 75%; }
        .user-msg { background: var(--primary); color: white; margin-left: auto; }
        .ai-msg { background: var(--white); color: var(--text); }
        .chat-form { display: flex; gap: 10px; }
        .chat-form input { flex: 1; padding: 15px; border: 1px solid var(--border); border-radius: 30px; }
        .chat-form button { padding: 15px 30px; border-radius: 30px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="brand"><i class="fas fa-graduation-cap"></i> AI Study</div>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="notes.php">Notes</a>
            <a href="chat.php" style="color: var(--primary);">AI Chat</a>
            <a href="planner.php">Planner</a>
            <button id="theme-toggle"><i class="fas fa-moon"></i></button>
        </div>
    </nav>

    <div class="container" style="margin-top: 40px;">
        <div class="card">
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                <div style="width: 50px; height: 50px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                    <i class="fas fa-robot"></i>
                </div>
                <div>
                    <h2>AI Study Assistant</h2>
                    <p style="color: var(--success);">● Online</p>
                </div>
            </div>
            
            <div class="chat-container">
                <div class="chat-messages">
                    <?php foreach($chat_history as $chat): ?>
                        <div class="message user-msg"><strong>You:</strong> <?php echo $chat['user']; ?></div>
                        <div class="message ai-msg"><strong>AI:</strong> <?php echo $chat['ai']; ?></div>
                    <?php endforeach; ?>
                </div>
                <form class="chat-form" method="post">
                    <input type="text" name="message" placeholder="Type your question here..." required>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send</button>
                </form>
            </div>
        </div>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>
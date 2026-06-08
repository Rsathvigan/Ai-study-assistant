<?php 
session_start();
if(!isset($_SESSION["loggedin"])){ header("location: login.php"); exit; }

$cards = [
    ["front" => "What is Python?", "back" => "A high-level programming language"],
    ["front" => "What is AI?", "back" => "Artificial Intelligence - machine simulation of human intelligence"],
    ["front" => "What is HTML?", "back" => "HyperText Markup Language"],
    ["front" => "What is CSS?", "back" => "Cascading Style Sheets"],
];

if(isset($_POST["add_card"])){
    $cards[] = ["front" => $_POST["front"], "back" => $_POST["back"]];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Flashcards - AI Study</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .flashcard { 
            background: var(--white); 
            padding: 40px; 
            border-radius: 16px; 
            box-shadow: var(--shadow); 
            min-height: 300px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            cursor: pointer;
            transition: 0.5s;
            transform-style: preserve-3d;
        }
        .flashcard:hover { transform: scale(1.02); }
        .flashcard-front, .flashcard-back {
            backface-visibility: hidden;
        }
        .flashcard-back { 
            display: none; 
        }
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
        <h1><i class="fas fa-cards"></i> Flashcards</h1>
        
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px; margin-top: 30px;">
            <!-- Add Card -->
            <div class="card">
                <h3>Create New Card</h3>
                <form action="" method="post">
                    <div style="margin-bottom: 15px;">
                        <label>Front (Question)</label>
                        <textarea name="front" required style="width: 100%; height: 80px; padding: 12px; border: 1px solid var(--border); border-radius: 8px; margin-top: 5px;"></textarea>
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label>Back (Answer)</label>
                        <textarea name="back" required style="width: 100%; height: 80px; padding: 12px; border: 1px solid var(--border); border-radius: 8px; margin-top: 5px;"></textarea>
                    </div>
                    <button type="submit" name="add_card" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-plus"></i> Add Card
                    </button>
                </form>

                <div class="card" style="margin-top: 20px; background: var(--light);">
                    <h3>Stats</h3>
                    <p>Total Cards: <strong><?php echo count($cards); ?></strong></p>
                    <p>Mastered: <strong>12</strong></p>
                    <p>Need Review: <strong><?php echo count($cards)-12; ?></strong></p>
                </div>
            </div>

            <!-- Cards Display -->
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3>Study Set (<?php echo count($cards); ?> cards)</h3>
                    <div>
                        <button class="btn btn-outline"><i class="fas fa-random"></i> Shuffle</button>
                        <button class="btn btn-primary"><i class="fas fa-play"></i> Start</button>
                    </div>
                </div>

                <div class="flashcard" onclick="this.classList.toggle('flipped')">
                    <div class="flashcard-front">
                        <h2><?php echo $cards[0]['front']; ?></h2>
                        <p style="margin-top: 20px; color: var(--text-light);">Click to reveal answer</p>
                    </div>
                    <div class="flashcard-back">
                        <h2><?php echo $cards[0]['back']; ?></h2>
                    </div>
                </div>

                <div style="display: flex; justify-content: center; gap: 15px; margin-top: 20px;">
                    <button class="btn btn-danger"><i class="fas fa-times"></i> Don't Know</button>
                    <button class="btn btn-success"><i class="fas fa-check"></i> Know It</button>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>
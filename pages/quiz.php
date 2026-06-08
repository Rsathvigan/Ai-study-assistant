<?php 
session_start();
if(!isset($_SESSION["loggedin"])){ header("location: login.php"); exit; }

// Demo quiz data
$quizzes = [
    ["subject" => "Computer Science", "title" => "AI Basics", "questions" => 10, "score" => 85, "date" => "2024-01-15"],
    ["subject" => "Mathematics", "title" => "Calculus", "questions" => 15, "score" => 92, "date" => "2024-01-14"],
    ["subject" => "Physics", "title" => "Mechanics", "questions" => 20, "score" => 78, "date" => "2024-01-13"],
];

$questions = [
    ["q" => "What is AI?", "a" => "Artificial Intelligence"],
    ["q" => "What does CPU stand for?", "a" => "Central Processing Unit"],
    ["q" => "What is the capital of France?", "a" => "Paris"],
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quiz - AI Study</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .quiz-card { background: var(--white); padding: 20px; border-radius: 12px; margin-bottom: 15px; box-shadow: var(--shadow); }
        .question-box { background: var(--white); padding: 30px; border-radius: 12px; box-shadow: var(--shadow); margin-bottom: 20px; }
        .option { padding: 15px; border: 2px solid var(--border); border-radius: 8px; margin-bottom: 10px; cursor: pointer; transition: 0.3s; }
        .option:hover { border-color: var(--primary); background: rgba(67, 97, 238, 0.1); }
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
        <h1><i class="fas fa-question-circle"></i> Quiz Generator</h1>
        
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px; margin-top: 30px;">
            <!-- Start Quiz -->
            <div>
                <div class="quiz-card">
                    <h3>Start New Quiz</h3>
                    <form>
                        <div style="margin-bottom: 15px;">
                            <label>Select Subject</label>
                            <select style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; margin-top: 5px;">
                                <option>Computer Science</option>
                                <option>Mathematics</option>
                                <option>Physics</option>
                                <option>History</option>
                            </select>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label>Number of Questions</label>
                            <select style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; margin-top: 5px;">
                                <option>5 Questions</option>
                                <option>10 Questions</option>
                                <option>20 Questions</option>
                            </select>
                        </div>
                        <button type="button" class="btn btn-primary" style="width: 100%;" onclick="alert('Generating Quiz...')">
                            <i class="fas fa-plus"></i> Generate Quiz
                        </button>
                    </form>
                </div>

                <div class="quiz-card">
                    <h3>Quiz History</h3>
                    <?php foreach($quizzes as $quiz): ?>
                    <div style="padding: 15px; border-bottom: 1px solid var(--border);">
                        <h4><?php echo $quiz['title']; ?></h4>
                        <p style="font-size: 0.9rem; color: var(--text-light);">
                            <?php echo $quiz['subject']; ?> • <?php echo $quiz['questions']; ?> Questions
                        </p>
                        <div style="margin-top: 10px;">
                            <span style="background: var(--success); color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold;">
                                <?php echo $quiz['score']; ?>%
                            </span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Sample Question -->
            <div>
                <div class="question-box">
                    <span class="badge">Question 1 of 10</span>
                    <h2 style="margin: 15px 0;">What does HTML stand for?</h2>
                    
                    <div class="option">A. Hyper Text Markup Language</div>
                    <div class="option">B. High Tech Modern Language</div>
                    <div class="option">C. Home Tool Markup Language</div>
                    <div class="option">D. Hyperlink Text Management Language</div>
                    
                    <button class="btn btn-primary" style="margin-top: 15px;">Submit Answer</button>
                </div>

                <div class="quiz-card">
                    <h3><i class="fas fa-lightbulb"></i> Tip</h3>
                    <p>Use the AI Chat to help explain difficult topics before taking the quiz!</p>
                    <a href="chat.php" class="btn btn-outline" style="margin-top: 10px;">Ask AI Helper</a>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>
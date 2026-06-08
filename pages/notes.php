<?php 
session_start();
if(!isset($_SESSION["loggedin"])){ header("location: login.php"); exit; }

// Demo notes data
$notes = [
    ["title" => "Introduction to AI", "subject" => "Computer Science", "date" => "2024-01-15"],
    ["title" => "Calculus Notes", "subject" => "Mathematics", "date" => "2024-01-14"],
    ["title" => "History Essay", "subject" => "History", "date" => "2024-01-13"],
    ["title" => "Physics Formulas", "subject" => "Physics", "date" => "2024-01-12"],
];

if(isset($_POST["upload"])){
    $notes[] = [
        "title" => $_POST["title"], 
        "subject" => $_POST["subject"], 
        "date" => date("Y-m-d")
    ];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Notes - AI Study</title>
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
            <a href="logout.php">Logout</a>
            <button id="theme-toggle"><i class="fas fa-moon"></i></button>
        </div>
    </nav>

    <div class="container" style="margin-top: 40px;">
        <h1><i class="fas fa-file-alt"></i> My Notes</h1>
        
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px; margin-top: 30px;">
            <!-- Upload Form -->
            <div class="card">
                <h3>Upload New Note</h3>
                <form action="" method="post">
                    <div style="margin-bottom: 15px;">
                        <input type="text" name="title" placeholder="Note Title" required style="width: 100%; padding: 10px; border: 1px solid var(--border); border-radius: 8px;">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <input type="text" name="subject" placeholder="Subject" required style="width: 100%; padding: 10px; border: 1px solid var(--border); border-radius: 8px;">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <textarea name="content" placeholder="Or paste content here..." style="width: 100%; height: 100px; padding: 10px; border: 1px solid var(--border); border-radius: 8px;"></textarea>
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px;">Upload File (PDF/Doc)</label>
                        <input type="file" style="width: 100%; padding: 10px; border: 1px solid var(--border); border-radius: 8px;">
                    </div>
                    <button type="submit" name="upload" class="btn btn-primary" style="width: 100%;"><i class="fas fa-upload"></i> Upload</button>
                </form>
            </div>

            <!-- Notes List -->
            <div class="card">
                <h3>Saved Notes (<?php echo count($notes); ?>)</h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <tr style="border-bottom: 2px solid var(--border);">
                        <th style="padding: 12px; text-align: left;">Title</th>
                        <th style="padding: 12px; text-align: left;">Subject</th>
                        <th style="padding: 12px; text-align: left;">Date</th>
                        <th style="padding: 12px;">Action</th>
                    </tr>
                    <?php foreach($notes as $note): ?>
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 12px;"><?php echo $note['title']; ?></td>
                        <td style="padding: 12px;"><span class="badge"><?php echo $note['subject']; ?></span></td>
                        <td style="padding: 12px; color: var(--text-light);"><?php echo $note['date']; ?></td>
                        <td style="padding: 12px;">
                            <a href="#" style="color: var(--primary); margin-right: 10px;"><i class="fas fa-eye"></i></a>
                            <a href="#" style="color: var(--danger);"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>
<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Lonjezo Online Academy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <div style="font-weight: bold;">LONJEZO ONLINE ACADEMY</div>
        <div>
            <span>Hello, <?php echo htmlspecialchars($_SESSION['name']); ?></span> | 
            <a href="logout.php" style="color: var(--gold);">Logout</a>
        </div>
    </nav>

    <div style="text-align: center; padding: 100px 20px;">
        <h1 style="color: var(--navy);">Welcome to the Learning Management System</h1>
        <p>Access your modules, assignments, and grades below.</p>
        <br><br>
        <a href="/moodle" class="btn-gold">ACCESS E-LEARNING (MOODLE)</a>
    </div>
</body>
</html>

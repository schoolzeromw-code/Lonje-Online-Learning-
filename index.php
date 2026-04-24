<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lonjezo Online Academy | Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-container">
        <div class="card">
            <img src="lonjezo_logo.png" class="logo" alt="Academy Logo">
            <h2 style="color: var(--navy);">STUDENT PORTAL</h2>
            <p style="color: var(--gold); font-weight: bold; font-size: 0.8rem; letter-spacing: 2px;">
                LEARN • GROW • SUCCEED
            </p>
            
            <form action="login.php" method="POST">
                <input type="text" name="reg_number" placeholder="Registration Number" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn-navy">LOGIN TO SYSTEM</button>
            </form>
        </div>
    </div>
</body>
</html>

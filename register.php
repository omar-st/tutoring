<?php
session_start();
require 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $grade = $_POST['grade'];
    $subjects = $_POST['subjects'];

    if (empty($username) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        // Check if username already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = "Username is already taken.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (username, password, grade, subjects) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$username, $password, $grade, $subjects])) {
                $success = "Account created! <a href='login.php'>Log in here</a>.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rising Star✩</title>
    <link rel="stylesheet" type="text/css" href="style.css"/>
    <style> 
    @import url('https://fonts.googleapis.com/css2?family=Bellota:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&family=Emilys+Candy&display=swap');
    </style>
</head>

<body>
    <nav>
        <ul>
            <li><a href="index.html#home">🏠</a></li>
            <li><a href="index.html#mission" title="📝">Mission</a></li>
            <li><a href="subjects.html" title="📝">Subject Areas</a></li>
            <li><a href="history.html" title="📝">History</a></li>
            <li><a href="gallery.html" title="📝">Photo Gallery</a></li>
            <li><a href="register.php" title="📝">Sign Up</a></li>
        </ul>
    </nav>
    <header>
        <h1>Student Registration</h1>
    </header> 

<main>
    <article>
        <form class="auth" method="POST" action="">
            <h2>Register</h2>
            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <?php if ($success): ?>
                <p class="success"><?= $success ?></p>
            <?php endif; ?>
            
            <label>Name</label>
            <input type="text" name="username" required>
            
            <label>Password</label>
            <input type="password" name="password" required>

            <label>Current grade</label>
            <input type="text" name="grade">

            <label>What subjects are you focused on?</label>
            <input type="text" name="subjects">
            
            <button type="submit">Create Account</button>

            <div class="link">
                Already have an account? <a href="login.php">Sign In</a>
            </div>
        </form>
    </article>
</main>
    <footer id="foot">
        <h3><a href="https://mit-license.org/" target="_blank" title="MIT Open Source" style="text-decoration: none; color: inherit;">
            &emsp;&copy;</a>&emsp; Rising Star ✩ Tutoring Service</h3>
        <div>
            <span><a href="https://github.com/omar-st/" title="Portfolio">Digital Portfolio 🌍</a></span>
            <span id="address"><i>Marrast Hill</i>,&emsp; Tempe,&emsp; St George's,&emsp; <b class="emily">Grenada</b></span>
            <span class="emily"><b>1 (473) 407-6121</b></span>
        </div>
    </footer>  
</body>
</html>

<?php
session_start();
require 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Fetch user from database
    $stmt = $pdo->prepare("SELECT id, username, password, grade, subjects FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Direct plain-text comparison
    if ($user && $password === $user['password']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['grade'] = $user['grade'];
        $_SESSION['subjects'] = $user['subjects'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password. <a href='register.php'>Register here.</a>";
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
            <h2>Login</h2>
            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            
            <label>Username</label>
            <input type="text" name="username" required>
            
            <label>Password</label>
            <input type="password" name="password" required>
            
            <button type="submit">Sign In</button>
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

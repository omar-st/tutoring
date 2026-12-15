<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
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
        <article style="background-color: #aaf">
            <h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
            <p>You have successfully logged in.</p>
            <h2>Your grade is <?= htmlspecialchars($_SESSION['grade']) ?? 'not set' ?> and you are currently studying </h2>
            <h2><i><?= htmlspecialchars($_SESSION['subjects']) ?? 'not set' ?></i></h2>
            <a href="?logout=true">Logout</a>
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

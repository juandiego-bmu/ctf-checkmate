<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: /dashboard.php?id=" . $_SESSION['user_id']);
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $db = new SQLite3('/var/www/html/db/chessclub.db');
    $stmt = $db->prepare('SELECT id, username, password_hash, role FROM users WHERE username = :username');
    $stmt->bindValue(':username', $username, SQLITE3_TEXT);
    $result = $stmt->execute();
    $user = $result->fetchArray(SQLITE3_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("Location: /dashboard.php?id=" . $user['id']);
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Grandmaster Chess Club</title>
    <link rel="stylesheet" href="/static/style.css">
</head>
<body>
    <nav>
        <div class="nav-brand">&#9822; Grandmaster Chess Club</div>
        <div class="nav-links">
            <a href="/">Home</a>
            <a href="/players.php">Players</a>
            <a href="/tournament.php">Bracket</a>
            <a href="/login.php">Login</a>
        </div>
    </nav>

    <div class="form-container">
        <h2>&#9818; Player Login</h2>
        <?php if ($error): ?>
            <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" action="/login.php">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-full">Login</button>
        </form>
    </div>

    <footer>
        <p>&copy; 2026 Grandmaster Chess Club. All rights reserved.</p>
    </footer>
</body>
</html>

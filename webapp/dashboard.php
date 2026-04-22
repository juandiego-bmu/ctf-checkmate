<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit;
}

$id = $_GET['id'] ?? $_SESSION['user_id'];

$db = new SQLite3('/var/www/html/db/chessclub.db');
$stmt = $db->prepare('SELECT id, username, role, rating, bio, private_notes FROM users WHERE id = :id');
$stmt->bindValue(':id', $id, SQLITE3_INTEGER);
$result = $stmt->execute();
$profile = $result->fetchArray(SQLITE3_ASSOC);

if (!$profile) {
    echo "Player not found.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Grandmaster Chess Club</title>
    <link rel="stylesheet" href="/static/style.css">
</head>
<body>
    <nav>
        <div class="nav-brand">&#9822; Grandmaster Chess Club</div>
        <div class="nav-links">
            <a href="/">Home</a>
            <a href="/players.php">Players</a>
            <a href="/tournament.php">Bracket</a>
            <a href="/dashboard.php?id=<?php echo $_SESSION['user_id']; ?>">Dashboard</a>
            <a href="/logout.php">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="profile-card">
            <h2>&#9812; Player Profile</h2>

            <div class="profile-field">
                <span class="label">Username</span>
                <span class="value"><?php echo htmlspecialchars($profile['username']); ?></span>
            </div>
            <div class="profile-field">
                <span class="label">Role</span>
                <span class="value"><?php echo htmlspecialchars($profile['role']); ?></span>
            </div>
            <div class="profile-field">
                <span class="label">Rating</span>
                <span class="value"><?php echo htmlspecialchars($profile['rating']); ?></span>
            </div>
            <div class="profile-field">
                <span class="label">Bio</span>
                <span class="value"><?php echo htmlspecialchars($profile['bio']); ?></span>
            </div>

            <?php if (!empty($profile['private_notes'])): ?>
            <h3 style="color: #16a34a; margin-top: 1.5rem;">Private Notes</h3>
            <div class="private-notes">
                <?php echo htmlspecialchars($profile['private_notes']); ?>
            </div>
            <?php endif; ?>

            <h3 style="color: #16a34a; margin-top: 1.5rem;">Profile Picture</h3>
            <p style="color: #666; margin-top: 0.5rem;">Upload is available for admin users only.</p>
            <!-- TODO: re-enable upload for all users after security review
            <form action="/upload.php" method="POST" enctype="multipart/form-data">
                <input type="file" name="avatar" accept="image/*">
                <button type="submit" class="btn">Upload</button>
            </form>
            -->
            <button class="btn btn-disabled" disabled>Upload (Admin Only)</button>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Grandmaster Chess Club. All rights reserved.</p>
    </footer>
</body>
</html>

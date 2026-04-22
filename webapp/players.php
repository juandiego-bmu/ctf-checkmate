<?php
$db = new SQLite3('/var/www/html/db/chessclub.db');
$results = $db->query('SELECT username, rating, bio FROM users ORDER BY rating DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Players - Grandmaster Chess Club</title>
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

    <div class="container">
        <h2 style="color: #16a34a; margin-bottom: 1.5rem;">&#9816; Club Members</h2>
        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Player</th>
                    <th>Rating</th>
                    <th>Bio</th>
                </tr>
            </thead>
            <tbody>
                <?php $rank = 1; while ($row = $results->fetchArray(SQLITE3_ASSOC)): ?>
                <tr>
                    <td><?php echo $rank++; ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['rating']); ?></td>
                    <td><?php echo htmlspecialchars($row['bio']); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <footer>
        <p>&copy; 2026 Grandmaster Chess Club. All rights reserved.</p>
    </footer>
</body>
</html>

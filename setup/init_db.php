<?php
$db_dir = '/var/www/html/db';
if (!is_dir($db_dir)) {
    mkdir($db_dir, 0755, true);
}

$db = new SQLite3($db_dir . '/chessclub.db');

$db->exec('CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT "player",
    rating INTEGER NOT NULL DEFAULT 1200,
    bio TEXT DEFAULT "",
    private_notes TEXT DEFAULT ""
)');

$opts = ['cost' => 10];
$magnus_hash = password_hash('Kn1ght_t0_e4!', PASSWORD_BCRYPT, $opts);
$elena_hash = password_hash('X#9kL$mP2vR!qW7nZ&jY4cA8bD', PASSWORD_BCRYPT, $opts);
$bobby_hash = password_hash('chess123', PASSWORD_BCRYPT, $opts);

$stmt = $db->prepare('INSERT OR IGNORE INTO users (username, password_hash, role, rating, bio, private_notes) VALUES (:u, :p, :r, :rat, :bio, :notes)');

$users = [
    [
        'username' => 'magnus',
        'hash' => $magnus_hash,
        'role' => 'admin',
        'rating' => 2150,
        'bio' => 'Club president and founder. 20 years of competitive play.',
        'notes' => 'Note to self: SSH password is the same as my website password. Must change it later. Current password: Kn1ght_t0_e4!'
    ],
    [
        'username' => 'elena',
        'hash' => $elena_hash,
        'role' => 'player',
        'rating' => 1890,
        'bio' => 'Rising star. Specializes in the Sicilian Defense.',
        'notes' => ''
    ],
    [
        'username' => 'bobby',
        'hash' => $bobby_hash,
        'role' => 'player',
        'rating' => 1450,
        'bio' => 'Casual player. Loves blitz games.',
        'notes' => 'Need to practice endgames more.'
    ]
];

foreach ($users as $u) {
    $stmt->bindValue(':u', $u['username'], SQLITE3_TEXT);
    $stmt->bindValue(':p', $u['hash'], SQLITE3_TEXT);
    $stmt->bindValue(':r', $u['role'], SQLITE3_TEXT);
    $stmt->bindValue(':rat', $u['rating'], SQLITE3_INTEGER);
    $stmt->bindValue(':bio', $u['bio'], SQLITE3_TEXT);
    $stmt->bindValue(':notes', $u['notes'], SQLITE3_TEXT);
    $stmt->execute();
    $stmt->reset();
}

echo "Database initialized.\n";

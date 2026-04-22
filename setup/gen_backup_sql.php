<?php
$db = new SQLite3('/var/www/html/db/chessclub.db');
$results = $db->query('SELECT id, username, password_hash, role FROM users');

$output = "-- Grandmaster Chess Club Database Backup\n";
$output .= "-- Generated: 2026-03-15\n";
$output .= "-- WARNING: This file should NOT be publicly accessible!\n\n";
$output .= "CREATE TABLE users (\n";
$output .= "    id INTEGER PRIMARY KEY AUTOINCREMENT,\n";
$output .= "    username TEXT NOT NULL UNIQUE,\n";
$output .= "    password_hash TEXT NOT NULL,\n";
$output .= "    role TEXT NOT NULL DEFAULT 'player',\n";
$output .= "    rating INTEGER NOT NULL DEFAULT 1200,\n";
$output .= "    bio TEXT DEFAULT '',\n";
$output .= "    private_notes TEXT DEFAULT ''\n";
$output .= ");\n\n";

while ($row = $results->fetchArray(SQLITE3_ASSOC)) {
    $output .= sprintf(
        "INSERT INTO users (id, username, password_hash, role) VALUES (%d, '%s', '%s', '%s');\n",
        $row['id'],
        $row['username'],
        $row['password_hash'],
        $row['role']
    );
}

$backup_dir = '/var/www/html/backup';
if (!is_dir($backup_dir)) {
    mkdir($backup_dir, 0755, true);
}

file_put_contents($backup_dir . '/db_backup.sql', $output);
echo "Backup SQL file generated.\n";

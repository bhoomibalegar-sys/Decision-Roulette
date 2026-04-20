
Action: file_editor create /app/decision-roulette/db.php --file-text "<?php
/**
 * db.php
 * ------
 * Sets up (and creates if missing) a SQLite database
 * and returns a PDO connection we can reuse anywhere.
 */

$dbFile = __DIR__ . '/data/roulette.sqlite';

try {
    // PDO = PHP Data Objects (a clean way to talk to any DB)
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create the history table if it doesn't exist yet
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS history (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            options    TEXT NOT NULL,
            winner     TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
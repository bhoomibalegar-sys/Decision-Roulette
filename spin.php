
Action: file_editor create /app/decision-roulette/spin.php --file-text "<?php
/**
 * spin.php
 * --------
 * Backend endpoint called by JavaScript (via fetch).
 * 1. Receives the list of options
 * 2. Picks a random winner
 * 3. Saves the decision to the DB
 * 4. Returns the winner as JSON
 */
require_once 'db.php';
header('Content-Type: application/json');

// Read JSON body sent from JS
$input   = json_decode(file_get_contents('php://input'), true);
$options = $input['options'] ?? [];

// --- Validation ---
if (!is_array($options) || count($options) < 2 || count($options) > 10) {
    http_response_code(400);
    echo json_encode(['error' => 'Please provide between 2 and 10 options.']);
    exit;
}

// Clean up (trim whitespace, remove empties)
$options = array_values(array_filter(array_map('trim', $options)));

// --- The core magic: pick a random one ---
$winner = $options[array_rand($options)];

// --- Save to DB ---
$stmt = $pdo->prepare(
    "INSERT INTO history (options, winner) VALUES (:opts, :winner)"
);
$stmt->execute([
    ':opts'   => implode(', ', $options),  // store as comma-separated text
    ':winner' => $winner,
]);

// --- Respond ---
echo json_encode([
    'winner'  => $winner,
    'options' => $options,
]);
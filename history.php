
Action: file_editor create /app/decision-roulette/history.php --file-text "<?php
/**
 * history.php
 * -----------
 * Shows all past decisions (most recent first).
 * Also allows clearing history.
 */
require_once 'db.php';

// Handle "clear history" click (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear'])) {
    $pdo->exec("DELETE FROM history");
    header('Location: history.php');
    exit;
}

// Fetch all records, newest first
$rows = $pdo->query(
    "SELECT * FROM history ORDER BY created_at DESC"
)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>📜 History — Decision Roulette</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>📜 Past Decisions</h1>
        <div>
            <a href="index.php" class="btn btn-primary">← Back</a>
            <?php if ($rows): ?>
                <form method="POST" class="d-inline"
                      onsubmit="return confirm('Clear all history?');">
                    <button name="clear" value="1" class="btn btn-danger">
                        Clear All
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($rows)): ?>
        <div class="alert alert-info">
            No decisions yet. Go spin the roulette!
        </div>
    <?php else: ?>
        <table class="table table-striped table-hover shadow-sm bg-white">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>When</th>
                    <th>Options</th>
                    <th>🏆 Winner</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($row['created_at']) ?></td>
                        <td><?= htmlspecialchars($row['options']) ?></td>
                        <td class="fw-bold text-success">
                            <?= htmlspecialchars($row['winner']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>
"
Observation: Create successful: /app/decision-roulette/history.php
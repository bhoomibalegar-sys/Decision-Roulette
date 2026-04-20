<?php
include 'db.php';

// Get history
$history = $pdo->query("SELECT * FROM history ORDER BY created_at DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Decision Roulette</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        textarea { width: 100%; height: 200px; }
        button { padding: 10px 20px; font-size: 16px; }
        .winner { font-size: 24px; color: green; margin: 20px 0; }
        .history { margin-top: 40px; }
        .history table { border-collapse: collapse; width: 100%; }
        .history th, .history td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h1>Decision Roulette</h1>
    <form id="rouletteForm">
        <label for="options">Enter your options (one per line):</label><br>
        <textarea name="options" id="options" placeholder="Option 1&#10;Option 2&#10;Option 3"></textarea><br>
        <button type="submit">Spin the Wheel!</button>
    </form>

    <div id="result"></div>

    <div class="history">
        <h2>Recent History</h2>
        <table>
            <tr>
                <th>Options</th>
                <th>Winner</th>
                <th>Date</th>
            </tr>
            <?php foreach ($history as $row): ?>
                <tr>
                    <td><?php echo nl2br(htmlspecialchars($row['options'])); ?></td>
                    <td><?php echo htmlspecialchars($row['winner']); ?></td>
                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <script>
        document.getElementById('rouletteForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const optionsText = document.getElementById('options').value;
            const options = optionsText.split('\n').map(opt => opt.trim()).filter(opt => opt.length > 0);
            
            if (options.length < 2) {
                alert('Please enter at least 2 options.');
                return;
            }

            fetch('spin.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ options })
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    alert(data.error);
                } else {
                    document.getElementById('result').innerHTML = '<div class="winner">Winner: ' + data.winner + '</div>';
                    // Reload page to update history
                    setTimeout(() => location.reload(), 1000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred.');
            });
        });
    </script>
</body>
</html></content>
<parameter name="filePath">/Users/bhoomibalegar/Desktop/decision-roulette/index.php
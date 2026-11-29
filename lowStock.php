<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Low Stock | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="portal.css">
</head>
<body>
    <h1>Low Stock</h1>
    <p><a href="index.php">Home</a> |
       <a href="index.php?action=viewInventory">Inventory</a></p>

    <form action="index.php" method="get">
        <input type="hidden" name="action" value="lowStock">
        <label for="threshold">Maximum units in stock</label>
        <input id="threshold" name="threshold" type="number"
               min="0" max="2147483647"
               value="<?= $threshold === false ? '' : $threshold ?>" required>
        <button type="submit">Check Stock</button>
    </form>

    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php elseif ($lowStock === []): ?>
        <p>No medications match this threshold.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <thead>
                <tr><th>Medication</th><th>Dosage</th><th>Units in Stock</th></tr>
            </thead>
            <tbody>
                <?php foreach ($lowStock as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['medicationName'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['dosage'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= (int) $row['quantityAvailable'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
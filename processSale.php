<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Process Sale | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="portal.css">
</head>
<body>
    <header>
        <h1>Process Sale</h1>
        <nav>
            <a href="index.php">Home</a> |
            <a href="index.php?action=addPrescription">Add Prescription</a> |
            <a href="index.php?action=viewPrescription">View Prescriptions</a> |
            <a href="index.php?action=viewInventory">Inventory</a>
        </nav>
    </header>

    <main>
        <?php if ($saleCompleted): ?>
            <p role="status">Sale recorded successfully.</p>
        <?php elseif ($error !== ''): ?>
            <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="post" action="index.php?action=processSale">
            <p>
                <label for="prescription_id">Prescription ID</label>
                <input id="prescription_id" name="prescription_id" type="number"
                       min="1" max="2147483647" required>
            </p>
            <p>
                <label for="quantity_sold">Quantity sold</label>
                <input id="quantity_sold" name="quantity_sold" type="number"
                       min="1" max="2147483647" required>
            </p>
            <button type="submit">Process Sale</button>
        </form>
    </main>
</body>
</html>
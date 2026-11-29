<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Patient History | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="portal.css">
</head>
<body>
    <h1>Patient History</h1>
    <p><a href="index.php">Home</a> |
       <a href="index.php?action=viewPrescription">View Prescriptions</a></p>

    <form action="index.php" method="get">
        <input type="hidden" name="action" value="patientHistory">
        <label for="patientId">Patient ID</label>
        <input id="patientId" name="patientId" type="number" min="1"
               max="2147483647" value="<?= is_int($patientId) ? $patientId : '' ?>" required>
        <button type="submit">View History</button>
    </form>

    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php elseif ($patientId !== null && $history === []): ?>
        <p>No prescriptions found for this patient ID.</p>
    <?php elseif ($history !== []): ?>
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>ID</th><th>Medication</th><th>Date</th>
                    <th>Instructions</th><th>Quantity</th><th>Refills</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($history as $row): ?>
                    <tr>
                        <td><?= (int) $row['prescriptionId'] ?></td>
                        <td><?= htmlspecialchars($row['medicationName'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['prescribedDate'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['dosageInstructions'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= (int) $row['quantity'] ?></td>
                        <td><?= (int) $row['refillCount'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
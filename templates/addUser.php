<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Add User | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="portal.css">
</head>
<body>
    <h1>Add User</h1>
    <p><a href="index.php">Home</a></p>

    <?php if ($created): ?>
        <p>User added successfully.</p>
    <?php elseif ($error !== ''): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form action="index.php?action=addUser" method="post">
        <p>
            <label for="user_name">Username</label>
            <input id="user_name" name="user_name" maxlength="100" required>
        </p>
        <p>
            <label for="contact_info">Contact information</label>
            <input id="contact_info" name="contact_info" maxlength="255" required>
        </p>
        <p>
            <label for="user_type">User type</label>
            <select id="user_type" name="user_type">
                <option value="patient">Patient</option>
                <option value="pharmacist">Pharmacist</option>
            </select>
        </p>
        <button type="submit">Add User</button>
    </form>
</body>
</html>
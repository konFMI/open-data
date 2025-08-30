<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
    <div class="form-container">
        <h2>Регистрация</h2>

        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="/register">
            <label>Потребителско име:</label>
            <input type="text" name="username" required>

            <label>Имейл:</label>
            <input type="email" name="email" required>

            <label>Парола:</label>
            <input type="password" name="password" required>

            <button type="submit">Регистрирай се</button>
        </form>
    </div>
</body>
</html>

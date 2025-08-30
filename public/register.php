<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
    <div class="register-form">
        <h2>Регистрация</h2>
        <form action="register.php" method="POST">
            <label for="username">Потребителско име:</label>
            <input type="text" id="username" name="username" required>

            <label for="email">Имейл:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Парола:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Регистрирай се</button>
        </form>
    </div>
</body>
</html>

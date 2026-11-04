<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вітаємо</title>
</head>
<body>
    <h1>Вітаємо, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h1>
    <p>Ви успішно авторизувалися в системі</p>
    <a href="logout.php">Вийти з акаунта</a>
</body>
</html>
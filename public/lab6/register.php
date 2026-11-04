<?php
require_once "db.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($username == "" || $email == "" || $password == "") {
        $message = "Заповніть усі поля";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare(
            "INSERT INTO users (username, email, password) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $username, $email, $hashed_password);

        if ($stmt->execute()) {
            $message = "Реєстрація успішна!";
        } else {
            $message = "Помилка: користувач із таким ім'ям або email вже існує";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Реєстрація</title>
</head>
<body>
    <h1>Реєстрація</h1>
    <form method="POST" action="register.php">
        <label>Ім'я користувача:</label><br>
        <input type="text" name="username" required>
        <br><br>

        <label>Електронна пошта:</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>Пароль:</label><br>
        <input type="password" name="password" required>
        <br><br>
        <button type="submit">Зареєструватися</button>
    </form>
    <p><?php echo htmlspecialchars($message); ?></p>
    <a href="login.php">Уже маєте акаунт? Увійти</a>
    <br><br>
    <a href="index.php">На головну</a>
</body>
</html>
<?php
session_start();
require_once "db.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $stmt = $conn->prepare(
        "SELECT id, username, password FROM users WHERE username = ?"
    );
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user["password"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            header("Location: welcome.php");
            exit();
        } else {
            $message = "Неправильний пароль";
        }
    } else {
        $message = "Користувача не знайдено";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Авторизація</title>
</head>
<body>
    <h1>Авторизація</h1>
    <form method="POST" action="login.php">
        <label>Ім'я користувача:</label><br>
        <input type="text" name="username" required>
        <br><br>

        <label>Пароль:</label><br>
        <input type="password" name="password" required>
        <br><br>
        <button type="submit">Увійти</button>
    </form>
    <p><?php echo htmlspecialchars($message); ?></p>
    <a href="register.php">Реєстрація</a>
    <br><br>
    <a href="index.php">На головну</a>
</body>
</html>
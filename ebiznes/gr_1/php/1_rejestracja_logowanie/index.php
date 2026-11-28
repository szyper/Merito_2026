<?php
    session_start();
    require_once "config.php";

    if (isset($_POST["login"])) {
        $email = $_POST["email"];
        $password = $_POST["password"];

        $sql = "SELECT * FROM `users` WHERE email = '$email';";

        $result = $conn->query($sql);

        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['firstName'] = $user['firstName'];

            header("Location: dashboard.php");
            exit;
        } else {
            echo "Błędny login lub hasło!";
        }
    }

?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logowanie</title>
</head>
<body>
    <h1>Logowanie</h1>

    <form method="post">
        Email:<br>
        <input type="email" name="email"><br><br>

        Hasło:<br>
        <input type="password" name="password"><br><br>

        <button type="submit" name="login">Zaloguj się</button>
    </form>
    <p>
        Nie masz konta?
        <a href="register.php">Zarejestruj się</a>
    </p>
</body>
</html>
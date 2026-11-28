<?php
    session_start();
    require_once "config.php";


    if (isset($_POST['login'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM `users` WHERE email = 't@o2.pl';";

        $result = $conn->query($sql);

        $user = $result->fetch_assoc();

        // echo $user['password'];

        if ($user && password_verify($password, $user['password'])) {
            header("Location: dashboard.php");
        } else {
            echo "Błędny login lub hasło!";
        }

    }

    // print_r($_POST);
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
        Email<br>
        <input type="email" name="email" required><br><br>

        Hasło:<br>
        <input type="text" name="password" required><br><br>

        <button type="submit" name="login">Zaloguj się</button>
    </form>

    <p>
        Nie masz konta?
        <a href="register.php">Zarejestruj się</a>
    </p>
</body>
</html>
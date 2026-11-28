<?php
    require_once "config.php";

    if (isset($_POST['register'])) {
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $email = $_POST['email'];
        $city_id = $_POST['city_id'];
        $password = $_POST['password'];
        $hash = password_hash($password, PASSWORD_ARGON2ID);
        $birthday = $_POST['birthday'];

        // echo "$password<br>";
        // echo $hash;

        $sql = "INSERT INTO `users` (`id`, `city_id`, `firstName`, `lastName`, `password`, `email`, `birthday`, `created_at`) VALUES (NULL, '$city_id', '$firstName', '$lastName', '$hash', '$email', '$birthday', current_timestamp());";

        if ($conn->query($sql)) {
            echo "Konto zostało utworzone";
        } else {
            echo "Błąd rejestracji!";
        }
    }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rejestracja</title>
</head>
<body>
    <h1>Rejestracja</h1>

    <form method="post">
        Imię:<br>
        <input type="text" name="firstName"><br><br>

        Nazwisko:<br>
        <input type="text" name="lastName"><br><br>

        Email:<br>
        <input type="email" name="email"><br><br>

        Miasto:<br>
        <select name="city_id">
            <option value="1">Poznań</option>
            <option value="2">Gniezno</option>
        </select><br><br>

        Hasło:<br>
        <input type="password" name="password"><br><br>

        Data urodzenia:<br>
        <input type="date" name="birthday"><br><br>

        <button type="submit" name="register">Zarejestruj się</button>
    </form>

    <p>
        Masz już konto?
        <a href="index.php">Zaloguj się</a>
    </p>
</body>
</html>
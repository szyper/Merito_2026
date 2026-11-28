<?php
    require_once "classes/Student.php";
		require_once "classes/Teacher.php";
		require_once "classes/classroom.php";
		require_once "classes/classTeacher.php";


    $student1 = new Student("Jan", 18, "ZSK");
    $student2 = new Student("Anna", 17, "ZSŁ");

		$classroom = new Classroom("ZSK");

		$classroom->addStudent($student1);
		$classroom->addStudent($student2);

		echo $classroom->getHtml();
		$teacher1 = new Teacher("Jan", 18, "Informatyka");

		$classTeacher = new ClassTeacher(
						"Jan Kowalski",
						44,
						"Programowanie",
						"4Ti");

		echo $classTeacher->getInfo();

		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			if ($_POST['form_type'] == "student") {
				$name = $_POST["name"];
				$age = $_POST["age"];
				$school = $_POST["school"];

				$newStudent = new Student($name, $age, $school);
			}

			if ($_POST['form_type'] == "teacher") {
				$name = $_POST["name"];
				$age = $_POST["age"];
				$subject = $_POST["subject"];

				$newTeacher = new Teacher($name, $age, $subject);
			}

		}

?>
<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PHP - OOP</title>
</head>
<link rel="stylesheet" href="./style.css">
<body>

<h3>Dodaj studenta</h3>
<!--	DODANIE NOWEGO STUDENTA	-->
	<form method="POST">
		<input type="hidden" name="form_type" value="student">

		<label for="name">Imię:</label>
		<input type="text" name="name" id="name" autofocus>

		<label for="age">Wiek:</label>
		<input type="number" name="age" id="age">

		<label for="school">Szkoła:</label>
		<input type="text" name="school" id="school">

		<button type="submit">Dodaj ucznia</button>
	</form>

<h3>Dodaj nauczyciela</h3>
<!--	DODANIE NOWEGO NAUCZYCIELA	-->
<form method="POST">
	<input type="hidden" name="form_type" value="teacher">

	<label for="name">Imię:</label>
	<input type="text" name="name" id="name" autofocus>

	<label for="age">Wiek:</label>
	<input type="number" name="age" id="age">

	<label for="subject">Przedmiot:</label>
	<input type="text" name="subject" id="subject">

	<button type="submit">Dodaj nauczyciela</button>
</form>

    <h1>Uczniowie</h1>
    <h2>Informacje o użytkownikach</h2>

    <?php
        echo "<h3>Studenci: </h3>".$student1->getInfo()."<br>";
        echo $student2->getInfo()."<hr>";

				echo "Wykładowcy: ".$teacher1->getInfo()."<hr>";

    ?>

    <h2>Informacje HTML - HEREDOC</h2>

    <?php
        echo $student1->getHtml();
        echo $student2->getHtml();

				if (isset($newStudent)) {
					echo $newStudent->getHtml();
				}

		    if (isset($newTeacher)) {
			    echo $newTeacher->getHtml();
		    }
    ?>
</body>
</html>


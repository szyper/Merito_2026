<?php
    require_once "Student.php";
    require_once "teacher.php";
    class Classroom {
        private string $name;
        private array $students = [];
        private ?Teacher $teacher = null;

        public function __construct(string $name) {
            $this->name = $name;
        }

        public function addStudent(Student $student) {
            $this->students[] = $student;
        }

        public function setTeacher(Teacher $teacher): void {
            $this->teacher = $teacher;
        }

        public function getHtml(): string {
            $html = "<h2>Klasa: {$this->name}</h2>";

            foreach ($this->students as $student) {
                $html .= $student->getHtml();
            }

            return $html;
        }
    }
using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace _2_interfejsy
{
    internal class Program
    {
        class Student : IComparable<Student>, IEquatable<Student>
        {
            public string Name { get; }
            public int Age { get; }

            public Student(string name, int age)
            {
                Name = name;
                Age = age;
            }

            public int CompareTo(Student other)
            {
                if (other is null)
                {
                    return 1;
                }
                return Age.CompareTo(other.Age);
            }

            public bool Equals(Student other)
            {
                if (other is null)
                {
                    return false;
                }

                return Name == other.Name && Age == other.Age;
            }

        }
            static void Main(string[] args)
        {
            var students = new List<Student>()
            {
                new Student("Franek", 4),
                new Student("Anna", 24),
                new Student("Paweł", 14)
            };

            foreach (var student in students) 
            {
                Console.WriteLine($"{student.Name}, {student.Age}");
            }

            students.Sort();
            Console.WriteLine();

            foreach (var student in students)
            {
                Console.WriteLine($"{student.Name}, {student.Age}");
            }

            var first = new Student("Anna", 22);
            var another = new Student("Anna", 22);

            Console.WriteLine(first.Equals(another));

            var uniqueStudents = new HashSet<Student>()
            {
                new Student("Anna", 22),
                new Student("Anna", 22),
                new Student("Franek", 4)
            };

            Console.WriteLine($"Liczba studentów w HashSet: {uniqueStudents.Count}"); //3

        }
    }
}

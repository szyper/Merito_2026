using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace ConsoleApp1
{
    internal class Program
    {
        class Person
        {
            public string Name { get; set; }
            public int Age { get; private set; }

            public Person() { }
            public Person(string name, int age) { 
                Name = name;
                Age = age;
            }
        }
        static void Main(string[] args)
        {
            Person p1 = new Person("Jan", 22);
            Console.WriteLine(p1.Age);
            

           
        }
    }
}

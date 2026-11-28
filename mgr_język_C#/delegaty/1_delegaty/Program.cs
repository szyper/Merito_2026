namespace _1_delegaty
{
    internal class Program
    {
        public delegate float Operation(float x, float y);

        public static float Add(float x, float y)
        {
            return x + y;
        }

        public static float Subtract(float x, float y) 
        {
            return x - y;
        }

        public static float Multiply(float x, float y) 
        {
            return x * y;
        }  

        public static float Divide(float x, float y)
        {
            return x / y;
        }

        public static void DisplayResult(Operation op, float x, float y)
        {
            float result;

            if (op.Method.Name == "Divide" && y == 0)
            {
                Console.WriteLine("Dzielenie przez 0!!!");
                result = 0;
            } else
            {
                try
                {
                    result = op(x, y);
                    Console.WriteLine("Wynik operacji {0} na liczbach {1} i {2} wynosi {3}", op.Method.Name, x, y, result);
                }
                catch(Exception e)
                {
                    Console.WriteLine(e.Message);
                    result = 0;
                }
            }
        }
        static void Main(string[] args)
        {
            float a = GetFloatFromUser("Podaj pierwszą liczbę: ");
            float b = GetFloatFromUser("Podaj drugą liczbę: ");

            Operation adding = new Operation(Add);
            Operation subtracting = new Operation(Subtract);
            Operation multiplying = new Operation(Multiply);
            Operation dividing = new Operation(Divide);

            DisplayResult(adding, a, b);
            DisplayResult(subtracting, a, b);
            DisplayResult(multiplying, a, b);
            DisplayResult(dividing, a, b);

            Console.ReadKey();
        }

        private static float GetFloatFromUser(string prompt)
        {
            Console.Write(prompt);
            float number;

            bool isValid = float.TryParse(Console.ReadLine(), out number) && number >= 0;

            while (!isValid)
            {
                Console.WriteLine("nieprawidłowe dane. Podaj liczbę zmiennoprzecinkową nieujemną:");
                isValid = float.TryParse(Console.ReadLine(), out number) && number >= 0;
            }

            return number;
        }
    }
}

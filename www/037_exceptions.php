<?php

// *****************************************************************************************************************************************
// ********************************************************* Обработка исключений: *********************************************************
// *****************************************************************************************************************************************

// try ... catch ... finally
// try ... catch
// try ... finally
// блоков catch может быть несколько
// блоки catch с более конкретными типами исключений должны идти в начале, а с более общими типа - в конце:

try {
    $result = 5 / 0;
    echo $result;
} catch (DivisionByZeroError $zerr) {
    // обработка исключения деления на ноль
    echo "Деления на ноль:<br>";
    echo $zerr . "<br>";
} catch (ArithmeticError $aerr) {
    // обработка исключения арифметической ошибки
    echo "Арифметическая ошибка:<br>";
    echo $aerr . "<br>";
} catch (Throwable $ex) {
    // обработка любого не обработанного ранее исключения
    echo "Какая-то ошибка при выполнении программы:<br>";
    echo $ex . "<br>";
} finally {
    echo "<hr>Конец работы программы <hr>";
}


// интерфейс Throwable предоставляет ряд методов, которые позволяют получить информацию о возникшем исключении:
// getMessage(): возвращает сообщение об ошибке
// getCode(): возвращает код исключения
// getFile(): возвращает название файла, в котором возникла ошибка
// getLine(): возвращает номер строки, в которой возникла ошибка
// getTrace(): возвращает трассировку стека
// getTraceAsString(): возвращает трассировку стека в виде строки

try {
    $result = 5 / 0;
    echo $result;
} catch (DivisionByZeroError $ex) {
    echo "getMessage(): "       . $ex->getMessage()         . "<br>";
    echo "getCode():"           . $ex->getCode()            . "<br>";
    echo "getFile(): "          . $ex->getFile()            . "<br>";
    echo "getLine(): "          . $ex->getLine()            . "<br>";
    echo "getTraceAsString(): " . $ex->getTraceAsString()   . "<hr>";
}


// throw - генерация своих исключений
class Person
{
    private string $name;
    private int $age;

    function __construct(string $name, int $age)
    {
        if ($age < 0) {
            throw new Exception("Person: Недействительный возраст"); // базовый класс исключения
        } elseif ($age > 120) {
            throw new PersonInvalidAgeException($age); // свой класс исключений (определен далее)
        }
        $this->name = $name;
        $this->age = $age;
    }

    function printInfo()
    {
        echo "Name: $this->name<br>Age: $this->age";
    }
}

try {
    $tom = new Person("Tom", -105);
    $tom->printInfo();
} catch (Exception $ex) {
    echo $ex->getMessage() . "<hr>";
}


// создание своих классов исключений
class PersonInvalidAgeException extends Exception
{
    function __construct(int $age)
    {
        $this -> message = "Недействительный возраст: $age. Возраст должен быть в диапазоне от 0 до 120";
    }
}

try {
    $bob = new Person("Bob", 205);
    $bob->printInfo();
} catch (Exception $ex) {
    echo $ex->getMessage() . "<hr>";
}



?>
<?php

// *****************************************************************************************************************************************
// ******************************************************** Статические методы и свойства: *************************************************
// *****************************************************************************************************************************************

// static   - создаются один раз для всего класса и относятся ко всему классу (для нестатических - создается отдельная копия для каждого объекта)
// self     - ключевое слово, для обращения к статическим свойствам и методам внутри класса
// в статических методах можно обращаться только к статическим свойствам и методам


class Person
{
    public string $name;
    public int $age;
    static $retirenmentAge = 65;
    private int $id;
    private static $counter = 0;

    function __construct(string $name, int $age)
    {
        $this->name = $name;
        $this->age = $age;

        self::$counter++;
        $this->id = self::$counter;
    }

    static function getCounter()
    {
        return self::$counter;
    }

     static function printPerson(object $person)
    {
        echo "Имя: $person->name ; Возраст: $person->age<hr>";
        // echo $this->name; // так нельзя в статическом методе
        // echo self::$retirenmentAge; // так можно
    }

    function getId()
    {
        return $this->id;
    }

    function sayHello()
    {
        echo "Привет, меня зовут $this->name<hr>";
    }

    function checkAge()
    {
        if ($this->age >= self::$retirenmentAge)
            echo "Пора на пенсию<hr>";
        else
            echo $this->name . " до пенсии еще " . (Person::$retirenmentAge - $this->age) . " лет<hr>";
    }
}

// для обращении к статическим методам и свойствам используется имя класса и оператор :: вместо операции доступа ->

$tom = new Person("Tom", 36);
$bob = new Person("Bob", 43);
$kim = new Person("Kim", 23);

// вызов нестатического метода
$tom->sayHello();
 
// вызов статического метода
Person::printPerson($kim);

// обращение к статическому свойству 
echo "Пенсионный возраст: " . Person::$retirenmentAge . "<hr>";

$tom->checkAge();

echo "$tom->name имеет id: " . $tom->getId() . "<br>";
echo "$bob->name имеет id: " . $bob->getId() . "<br>";
echo "Всего пользователей: " .  Person::getCounter() . "<br>";

?>
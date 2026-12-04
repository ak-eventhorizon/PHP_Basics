<?php

// *****************************************************************************************************************************************
// ***************************************************** Копирование объектов классов: *****************************************************
// *****************************************************************************************************************************************

// при присваивании объекта класса другой переменной создается новая ссылка на тот же объект
// clone - используется, если требуется, чтобы после копирования переменные представляли независимые друг от друга объекты
// при применении оператора clone все свойства, которые представляют примитивные типы и массивы, копируются в новый объект

class Person
{
    public string $name;

    function __construct(string $name)
    {
        $this->name = $name;
    }
}

$a = new Person("A");
$b = clone $a;      // копируем объект из $a в переменную $b
$b->name = "B";     // меняем имя объекта $b
echo $a->name . "<br>";      // A
echo $b->name . "<br>";      // B



// если в объекте есть свойство, которое представляет другой объект, то при клонировании будет скопирована ссылка на этот объект
// __clone - такой метод необходимо определить в классе, чтобы он вызывался для клонирования вложенных объектов

class Company
{
    public string $name;

    function __construct(string $name)
    {
        $this->name = $name;
    }
}

class Employee
{
    public string $name;
    public object $company;

    function __construct(string $name, object $company)
    {
        $this->name = $name;
        $this->company = $company;
    }

    function __clone()
    {
        $this->company = clone $this->company; // клонируем объекты класса
    }
}

$microsoft = new Company("Microsoft");
$tom = new Employee("Tom", $microsoft);

$bob = clone $tom;
$bob->name = "Bob";
echo $tom->company->name . "<br>";      // Microsoft
echo $bob->company->name . "<br>";      // Microsoft (это уже другой объект с таким же именем)
$bob->company->name = "Google";         // изменяем у Боба название компании
echo $tom->company->name . "<br>";      // Microsoft -- у Тома ссылка на компанию не изменилась
echo $bob->company->name . "<br>";      // Google



?>
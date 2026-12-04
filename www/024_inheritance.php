<?php

// *****************************************************************************************************************************************
// ***************************************************************** Наследование: *********************************************************
// *****************************************************************************************************************************************

// позволяет классу взять функционал из уже имеющегося класса и при необходимости переопределить его
// в PHP можно унаследовать класс только от одного класса, множественное наследование не поддерживается

// extends      - оператор для реализации наследования
// parent::     - вызов методов родительского класса в наследниках
// final        - запрещает переопределение методов класса в наследниках или наследование от класса в целом

class Person
{
    public string $name;
    
    function __construct(string $name)
    {
        $this->name = $name;
    }
    
    final function displayInfo() // final - не позволит переопределить этот метод в наследниках
    {
        echo "Имя: $this->name<hr>";
    }
}

class Employee extends Person
{
    public string $company;

    function __construct(string $name, string $company)
    {
        parent::__construct($name);
        $this->company = $company;
    }

    function displayInfoEmployee()
    {
        parent::displayInfo();
        echo "Работает в $this->company<hr>";
    }
}

$tom = new Employee("Tom", "Microsoft");
$tom->displayInfoEmployee();


// instanceof  - позволяет проверить принадлежность объекта определенному классу

class Manager {}

echo $tom instanceof Person     ? "true<br>" : "false<br>";    // true
echo $tom instanceof Employee   ? "true<br>" : "false<br>";    // true
echo $tom instanceof Manager    ? "true<br>" : "false<br>";    // false



?>
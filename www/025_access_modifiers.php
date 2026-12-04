<?php

// *****************************************************************************************************************************************
// ************************************************************* Модификаторы доступа: *****************************************************
// *****************************************************************************************************************************************

// private      - свойства и методы с данным модификатором доступны только из текущего класса
// protected    - свойства и методы с данным модификатором доступны из текущего класса, а также из классов-наследников
// public       - свойства и методы с данным модификатором доступны из внешнего кода и из любой части программы
//              - если свойство или метод не имеют модификатора - это аналог public

class Person
{
    private $privateA       = "private";
    protected $protectedA   = "protected";
    public  $publicA        = "public";

    private function getPrivateMethod()
    {
        echo "private method <br />";
    }

    protected function getProtectedMethod()
    {
        echo "protected method <br />";
    }

    public function getPublicMethod()
    {
        echo "public method <br />";
    }

    function test()
    {
        $this->getPrivateMethod();
        $this->getProtectedMethod();
        $this->getPublicMethod();

        echo "$this->privateA <br />";
        echo "$this->protectedA <br />";
        echo "$this->publicA <br />";
    }
}

class Employee extends Person
{
    function test()
    {
        // echo $this->privateA;        // нельзя, так как private в классе-родителе
        echo $this->protectedA;
        echo $this->publicA;
        // $this->getPrivateMethod();   // нельзя, так как private в классе-родителе
        $this->getProtectedMethod();
        $this->getPublicMethod();
    }
}

$person = new Person("Mike");

// $person->getPrivateMethod();     // недоступно, так как private
// $person->getProtectedMethod();   // недоступно, так как protected
$person->getPublicMethod(); 
// echo $person->privateA;          // недоступно, так как private
// echo $person->protectedA;        // недоступно, так как protected
echo $person->publicA;

echo "<hr>";



// объект может обращаться к свойствам и методам private и protected другого объекта этого же класса
class Account
{
    private string $id;
    private $sum = 0;

    function __construct(string $id, int $sum)
    {
        $this->id = $id;
        $this->sum = $sum;
    }

    function getSumFrom(object $otherAccount, int $money)
    {
        $otherAccount->sum -= $money;
        $this->sum += $money;
    }

    function printSum()
    {
        echo "Счет $this->id -- $this->sum у.е.<br>";
    }
}

$acc1 = new Account("001", 100);
$acc2 = new Account("002", 400);
$acc1->printSum();  // 100
$acc2->printSum();  // 400

$acc1->getSumFrom($acc2, 200);
$acc1->printSum();  // 300
$acc2->printSum();  // 200



?>
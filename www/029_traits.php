<?php

// *****************************************************************************************************************************************
// **************************************************************** Traits: ****************************************************************
// *****************************************************************************************************************************************

// trait - представляют группу методов, которые могут быть добавлены в классы
// use - применение классом трейта
// позволяют определять блоки функционала и многократно повторно использовать его в классах 

trait Printer
{
    public function printHeaderText(string $text)
    {
        echo "<h2>$text<h2>";
    }

    public function printSimpleText(string $text)
    {
        echo "$text<br>";
    }
}

class Message
{
    use Printer;
}

$myMessage = new Message();
$myMessage->printSimpleText("Hello World!");
$myMessage->printHeaderText("Hello PHP 8");


// cледует учитывать, что при наследовании методы трейта переопределяют унаследованные методы с тем же именем

class Data
{
    function print() { echo "Print from Data"; }
}

trait Plotter
{
    function print() { echo "Print from Plotter"; }
}
 
class Tester extends Data
{
    use Plotter;
}

$myTest = new Tester();
$myTest->print();     // Print from Plotter



?>
<?php

// *****************************************************************************************************************************************
// ****************************************************************** Интерфейсы: **********************************************************
// *****************************************************************************************************************************************

// interface    - определяет абстрактный дизайн, которому должен соответствовать применяющий его класс
// implements   - ключевое слово для реализации классом интерфейса

// определяет методы без реализации, гарантирует, что класс имеет определенный функционал, описываемый интерфейсом
// интерфейсы могут содержать лишь сигнатуры методов - названия функций и список параметров
// все методы могут быть только публичными, то есть с модификатором public (или без модификатора вообще)

interface Messenger
{
    public function send(string $message);
    public function receive(string $message);
}


class EmailMessenger implements Messenger
{
    function send(string $msg)
    {
        echo "e-mail send: $msg <hr>";
    }

    function receive(string $msg)
    {
        echo "e-mail receive: $msg <hr>";
    }
}

$outlook = new EmailMessenger();
$outlook->send("Ping");
$outlook->receive("Pong");


// интерфейсы также могут наследоваться от других интерфейсов

interface ExtendedMessenger extends Messenger
{
    public function analize(string $message);
}


// класс может одновременно применять сразу несколько интерфейсов, все интерфейсы перечисляются через запятую после слова implements

interface Camera
{
    public function makeVideo();
    public function makePhoto();
}
 
class Mobile implements Camera, Messenger
{
    function send(string $message) {echo "Отправка сообщения: $message <br>";}
    function receive(string $message) {echo "Получение сообщения: $message <br>";}
    function makeVideo(){echo "Запись видео <br>";}
    function makePhoto(){echo "Съемка фото <br>";}
}
$iphone12 = new Mobile();
$iphone12->makePhoto(); 
$iphone12->send("Предложение"); 
$iphone12->receive("Ответное предложение"); 
$iphone12->makeVideo();

?>
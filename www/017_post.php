<?php

// *****************************************************************************************************************************************
// *************************************************************** Отправка форм: **********************************************************
// *****************************************************************************************************************************************

// одним из основных способов передачи данных веб-сайту является обработка форм


// проверяем, была ли отправлена форма методом POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    handleForm();
}

// обработка данных из формы
function handleForm()
{
    $name   = "не определено";
    $age    = "не определен";

    // if (isset($_POST["name"])) $name = $_POST["name"];  // опасная реализация
    // if (isset($_POST["age"]))  $age = $_POST["age"];    // опасная реализация

    if (isset($_POST["name"])) $name = htmlspecialchars($_POST["name"]);  // безопасная реализация
    if (isset($_POST["age"]))  $age = htmlspecialchars($_POST["age"]);    // безопасная реализация

    echo "Имя: $name <br> Возраст: $age <hr>";

    // получение массива
    if (isset($_POST["users"])) {
        $users = $_POST["users"];
        echo "В массиве " . count($users) . " элементa/ов<br>";
        foreach ($users as $key => $user) echo "[$key] - " . htmlspecialchars($user) . "<br>";
    }

    echo "<hr>";
}



// ********************************************************** Безопасность исполнения: *****************************************************

// если в форму данного примера в поле Имя вписать код:   <script>alert("hi");</script>
// в html разметку будет внедрен код javascript, для избежания этого - используют следующие инструменты:

// htmlentities() - экранирует абсолютно все символы, у которых есть эквивалент в виде HTML-сущностей (применяется редко, увеличивает размер данных, ломает кодировку)

// htmlspecialchars() - экранирует только базовые специальные символы, опасные для XSS-атак (на практике применяется часто)

// strip_tags() - полностью исключает теги HTML

$test_string = "<h3>Пример HTML кода</h3>";
echo                           $test_string                     . "<hr>";
echo "htmlentities - "      . htmlentities($test_string)        . "<hr>";
echo "htmlspecialchars - "  . htmlspecialchars($test_string)    . "<hr>";
echo "strip_tags - "        . strip_tags($test_string)          . "<hr>";


?>




<!DOCTYPE html>
<html>

<head>
    <title>Form</title>
    <meta charset="utf-8" />
</head>

<body>
    <h3>Форма ввода данных</h3>
    <form action="" method="POST">

        <p>Имя: <input type="text" name="name" /></p>
        <p>Возраст: <input type="number" name="age" /></p>

        <!-- набор полей с элементами массива -->
        <p>User 1: <input type="text" name="users[]" /></p>
        <p>User 2: <input type="text" name="users[]" /></p>
        <p>User 3: <input type="text" name="users[]" /></p>

        <input type="submit" value="Отправить">
    </form>
</body>

</html>
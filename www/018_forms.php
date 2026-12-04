<?php

// *****************************************************************************************************************************************
// ********************************************************* Работа с полями ввода форм: ***************************************************
// *****************************************************************************************************************************************


// чекбоксы - на сервер передается массив атрибутов value отмеченных значений
echo "Выбранные чекбоксы:" . "<br>";
if (isset($_POST["technologies"])) {
    $technologies = $_POST["technologies"];
    foreach ($technologies as $item) echo htmlspecialchars($item) . "<br>";
}
echo "<hr>";


// радиобаттоны - на сервер передается значение атрибута value у выбранного переключателя
echo "Выбранный радиобаттон:" . "<br>";
if (isset($_POST["course"])) {
    $course = htmlspecialchars($_POST["course"]);
    echo $course;
}
echo "<hr>";


// список - на сервер передается один или несколько выбранных элементов списка 
echo "Выбранные элементы списка:" . "<br>";
if (isset($_POST["languages"])) {
    $languages = $_POST["languages"];
    foreach ($languages as $item) echo htmlspecialchars($item) . "<br>";
}
echo "<hr>";



?>





<!DOCTYPE html>
<html>

<head>
    <title>Forms</title>
    <meta charset="utf-8" />
</head>

<body>

    <form method="POST">

        <p>Чекбоксы</p>
        <p>ASP.NET: <input type="checkbox" name="technologies[]" value="ASP.NET" /></p>
        <p>PHP: <input type="checkbox" name="technologies[]" value="PHP" /></p>
        <p>Node.js: <input type="checkbox" name="technologies[]" value="Node.js" /></p>

        <p>Радиобаттоны</p>
        <input type="radio" name="course" value="JS" />JS <br>
        <input type="radio" name="course" value="Python" />Python <br>
        <input type="radio" name="course" value="C#" />C# <br>

        <p>Список</p>
        <select name="languages[]" size="4" multiple="multiple">
            <option value="Ruby">Ruby</option>
            <option value="Go">Go</option>
            <option value="Java">Java</option>
            <option value="Rust">Rust</option>
        </select>

        <input type="submit" value="Отправить">

    </form>

</body>

</html>

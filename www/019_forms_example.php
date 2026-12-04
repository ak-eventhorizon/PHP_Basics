<?php

// *****************************************************************************************************************************************
// ****************************************************** Комплексный пример обработки форм: ***********************************************
// *****************************************************************************************************************************************


// проверяем, была ли отправлена форма методом POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    handleForm();
}

function handleForm(){
    if (
        isset($_POST["firstname"]) &&
        isset($_POST["eduform"]) &&
        isset($_POST["comment"]) &&
        isset($_POST["courses"])
    ) {
        $name       = htmlspecialchars($_POST["firstname"]);
        $eduform    = htmlspecialchars($_POST["eduform"]);
        $courses    = $_POST["courses"];
        $hostel     = "нет";
        if (isset($_POST["hostel"])) $hostel = "да";
        $comment    = htmlspecialchars($_POST["comment"]); 
        $output     = "
                    Вас зовут: $name<br />
                    Форма обучения: $eduform<br />
                    Требуется общежитие: $hostel<br />
                    Выбранные курсы:
                    <ul>";
        foreach ($courses as $item)
            $output .= "<li>" . htmlspecialchars($item) . "</li>";
        $output .= "</ul>";
        echo $output;
    } else {
        echo "Введенные данные некорректны";
    }
}


?>




<!DOCTYPE html>
<html>

<head>
    <title>Forms</title>
    <meta charset="utf-8" />
</head>

<body>
    <h2>Анкета</h2>
    <form action="" method="POST">
        <p>Введите имя:<br>
            <input type="text" name="firstname" />
        </p>
        <p>Форма обучения: <br>
            <input type="radio" name="eduform" value="очно" />очно <br>
            <input type="radio" name="eduform" value="заочно" />заочно
        </p>
        <p>Требуется общежитие:<br>
            <input type="checkbox" name="hostel" />Да
        </p>
        <p>Выберите курсы: <br>
            <select name="courses[]" size="5" multiple="multiple">
                <option value="ASP.NET">ASP.NET</option>
                <option value="PHP">PHP</option>
                <option value="Ruby">RUBY</option>
                <option value="Python">Python</option>
                <option value="Java">Java</option>
            </select>
        </p>
        <p>Краткий комментарий: <br>
            <textarea name="comment" maxlength="200"></textarea>
        </p>
        <input type="submit" value="Отправить">
    </form>
</body>

</html>
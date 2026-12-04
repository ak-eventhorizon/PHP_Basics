<?php

// *****************************************************************************************************************************************
// ********************************************************** Отправка файлов на сервер: ***************************************************
// *****************************************************************************************************************************************

// настройки параметров загрузки файлов задаются в файле конфигурации php.ini
// upload_max_filesize  - максимальный размер файла
// upload_tmp_dir       - папка для временный файлов

// для загрузки файлов нужно использовать форму с параметром enctype="multipart/form-data" и массив $_FILES


// проверяем, была ли отправлена форма методом POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    handleForm();
}

function handleForm()
{
    echo "\$_FILES : ";
    print_r($_FILES);

    if ($_FILES && $_FILES["user_file"]["error"] == UPLOAD_ERR_OK) {
        $name = $_FILES["user_file"]["name"];
        move_uploaded_file($_FILES["user_file"]["tmp_name"], $name);
        echo "<br>Файл загружен<hr>";
    } else {
        echo "<br>Файл не загружен<hr>";
    }
}

?>




<!DOCTYPE html>
<html>

<head>
    <title>Files</title>
    <meta charset="utf-8" />
</head>

<body>
    
    <h2>Загрузка файла</h2>
    <form method="POST" enctype="multipart/form-data">
        Выберите файл: <input type="file" name="user_file" size="10" /><br />
        <br />
        <input type="submit" value="Загрузить" />
    </form>
</body>

</html>
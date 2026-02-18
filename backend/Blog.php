<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Создать пост</h1>

    <form method="POST" action="add.php" enctype="multipart/form-data">
        Загаловок <input type="text" name="title"><br>
        Текст <input type="text" name="text"><br>
        Автор <input type="text" name="author"><br>
        Загрузить фото: <input type="file" name="file"><br>
        <button type="submite">Отправить</button>
    </form>
</body>
</html>
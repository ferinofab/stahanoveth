<?php

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    Выбор категорий под категорий и ваще капец
    <?php foreach($categories as $category):?>
        <ul>
            <li>
                категория <?=$category['name']?>
                <ul>
                    <li>
                        подкатегория <?=$category['0']?>
                    </li>
                </ul>
            </li>
        </ul>
    <?php endforeach;?>


</body>
</html>
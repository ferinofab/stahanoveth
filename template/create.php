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
    <h1>Создание</h1>
    <form action="/create/category" method="post">
        <label for="">Категория</label>
        <input type="text" name="name" placeholder="Категория">

        <label for="">Выберите подкатегорию</label>
        <select name="sub_cat" id="">
            <option value=""></option>
            <?php foreach ($categories as $category):?>
                <option value="<?=$category['id']?>"><?=$category['name']?></option>
            <?php endforeach;?>
        </select>
        <input type="submit">
    </form>
</body>
</html>
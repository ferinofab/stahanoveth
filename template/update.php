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
        <h1>Update</h1>

        <form action="">
            <label for="">Категоррия</label>
            <input type="text" value="<?=$find['name']?>" name="name">

            <label for="">Текущая подкатегория</label>
            <select name="" id="">
                <?php foreach ($categories as $category):?>
                    <?php if($category['name'] == $subCategory['name']):?>
                        <option value="<?=$category['id']?>" selected><?=$category['name']?></option>
                    <?php else:?>
                        <option value="<?=$category['id']?>"><?=$category['name']?></option>
                    <?php endif;?>
                <?php endforeach;?>
            </select>
            <input type="submit">
        </form>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $file="stu.xtx";
    $contant=file_get_contents($file);
    echo $contant;
    ?>
</body>
</html>
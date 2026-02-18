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
    $contant="Hello World \n";
    $contant.="Hello World \n";
    $contant.="Hello World \n";
    file_put_contents($file,$contant);
    echo "Data written successfully";
    ?>
</body>
</html>
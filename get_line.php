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
    $handle=fopen("stu.xtx","r");
    echo fgets($handle);
    while(!feof($handle)){
        echo fgets($handle)."<br>";
    }
    
    
    fclose($handle);
    // foreach(file($file) as $line){
    //     echo $line."<br>";
    // }
    
    ?>
</body>
</html>
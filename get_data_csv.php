<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $fname="data.csv";
    $handle=fopen($fname ,'r');
    while(($rw=fgetcsv($handle))!==false){
        echo"<br>";
        echo $rw[0];
        echo $rw[1];
        echo $rw[2];
        echo $rw[3];
        echo "</br>";
    }
    fclose($handle);
    
    ?>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $fname='data.csv';
    $data=[
  ['Name', 'Age','gender','Phone'],
  ['tery','32','male','09876543'],
  ['toy','33','femal','0987543'],
  ['tey','34','male','0987646343'],

    ];
    $handle=fopen($fname,'a');
    foreach($data as $rw){
        fputcsv($handle,$rw);
    }
    fclose($handle);
    echo "data added";
    
    ?>
</body>
</html>
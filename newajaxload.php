<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(function(){
            $("button").click(function(){
                $("#result").load("data.php");
            });
        });
    </script>
</head>
<body>
    <h1>ajex lod</h1>
    <button>laod data</button>
    <p id ="result">data well be here</p>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Score</title>
</head>
<body>
   
    <form action="" method="POST">
        <div class="container">
            <h1>Score Student</h1>
            <div class="list">
                <label>Name</label>
                <input type="text" name="txtName" required><br>

                <label>CSS</label>
                <input type="number" name="txtCss" required><br>

                <label>HTML</label>
                <input type="number" name="txtHtml" required><br>

                <label>JS</label>
                <input type="number" name="txtJs" required><br>

                <label>C++</label>
                <input type="number" name="txtCpp" required><br>

                <input type="submit" name="click" value="Save Score">
            </div>
        </div>
    </form>

    <?php
    $file = "storeDataScore.txt";

    if (isset($_POST["click"])) {
        // Get form data
        $Name = htmlspecialchars($_POST['txtName']);
        $Css = floatval($_POST['txtCss']);
        $Html = floatval($_POST['txtHtml']);
        $Js = floatval($_POST['txtJs']);
        $Cpp = floatval($_POST['txtCpp']);

        // Calculate average
        $average = ($Css + $Html + $Js + $Cpp) / 4;

        // Save to file
        $data = " Name :$Name, <br> CSS :$Css,<br> HTML :$Html,<br> JS :$Js,<br> CPP :$Cpp,<br> AVG : $average\n";
        file_put_contents($file, $data, FILE_APPEND);

        echo "<h2>Data Saved Successfully!</h2>";
    }

    // Display stored scores
    if (file_exists($file)) {
        echo "<h2>Stored Scores</h2>";
        $content = file_get_contents($file);
        echo "<pre>" . nl2br($content) . "</pre>";
    } else {
        echo "<h2>No Scores Found</h2>";
    }
    ?>

</body>
</html>

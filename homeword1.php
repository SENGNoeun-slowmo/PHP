<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Score</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.3/css/bootstrap.min.css" 
        integrity="sha512-SbiR/eusphKoMVVXysTKG/7VseWii+Y3FdHrt0EpKgpToZeemhqHeZeLWLhJutz/2ut2Vw1uQEj2MbRF+TVBUA==" 
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="container mt-4">
        <h1>Student Score Submission</h1>
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" name="name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">HTML</label>
                <input type="number" class="form-control" name="html" required>
            </div>
            <div class="mb-3">
                <label class="form-label">CSS</label>
                <input type="number" class="form-control" name="css" required>
            </div>
            <div class="mb-3">
                <label class="form-label">PHP</label>
                <input type="number" class="form-control" name="php" required>
            </div>
            <div class="mb-3">
                <label class="form-label">JavaScript</label>
                <input type="number" class="form-control" name="js" required>
            </div>
            <div class="mb-3">
                <label class="form-label">C++</label>
                <input type="number" class="form-control" name="cpp" required>
            </div>
            <button type="submit" class="btn btn-primary" name="submit">Submit</button>
        </form>

        <?php
       
        $file = "DataScore.txt";

        if (isset($_POST["submit"])) {
         

           
            $name = $_POST["name"];
            $html = $_POST["html"];
            $css = $_POST["css"];
            $php = $_POST["php"];
            $js = $_POST["js"];
            $cpp = $_POST["cpp"];

            // Validate inputs
            if (!is_numeric($html) || !is_numeric($css) || !is_numeric($php) || !is_numeric($js) || !is_numeric($cpp)) {
                echo "<p class='text-danger'>Error: Please enter valid numeric scores.</p>";
                exit;
            }
           
            // Calculate total and average
            $total = $html + $css + $php + $js + $cpp;
            $average = $total / 5;

            // Determine grade
            if ($average >= 90) {
                $grade = "A";
            } elseif ($average >= 80) {
                $grade = "B";
            } elseif ($average >= 70) {
                $grade = "C";
            } elseif ($average >= 60) {
                $grade = "D";
            } else {
                $grade = "F";
            }

            // Save data to file
            $data = "$name,$html,$css,$php,$js,$cpp,$total,$average,$grade\n";
            file_put_contents($file, $data, FILE_APPEND);
        }

        // Display stored data
        if (file_exists($file)) {
            echo "<h2 class='mt-4'>Stored Scores</h2>
            <table class='table table-bordered'>
                <thead class='table-dark'>
                    <tr>
                        <th>Name</th>
                        <th>HTML</th>
                        <th>CSS</th>
                        <th>PHP</th>
                        <th>JavaScript</th>
                        <th>C++</th>
                        <th>Total</th>
                        <th>AVG</th>
                        <th>Grade</th>
                    </tr>
                </thead>
                <tbody>";

            $content = file($file);
            
            foreach ($content as $line) {
                $data = explode(",", $line);
                echo "<tr>";
                foreach ($data as $cell) {
                    echo "<td>" . htmlspecialchars($cell) . "</td>";
                }
                echo "</tr>";
            }

            echo "</tbody></table>";
        } else {
            echo "<h2>No Scores Found</h2>";
        }
        ?>
    </div>
</body>
</html>

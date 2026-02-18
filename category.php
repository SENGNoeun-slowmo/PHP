<?php
   $cn = new mysqli("localhost", "root", "", "php1");

   if ($cn->connect_error) {
       die("Connection failed: " . $cn->connect_error);
   }

   if (isset($_POST["submit"])) {
       $name = $cn->real_escape_string($_POST["txt-name"]);
       $price = floatval($_POST["txt-price"]); // Ensuring price is a valid number

       $stmt = $cn->prepare("INSERT INTO php (name, price) VALUES (?, ?)");
       $stmt->bind_param("sd", $name, $price);
       $stmt->execute();
       $stmt->close();

       // Redirect to prevent form resubmission
       header("Location: ".$_SERVER['PHP_SELF']);
       exit;
   }

   $outoIg = 1;
   $SQL = "SELECT id FROM php ORDER BY id DESC LIMIT 1";
   $re = $cn->query($SQL);

   if ($re->num_rows > 0) {
       $row = $re->fetch_array();
       $outoIg = $row[0] + 1;
   }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <form action="" method="post">
        <div class="container mt-3 p-3 mb-2 bg-secondary text-white">
            <div class="mb-3">
                <label class="form-label">ID</label>
                <input type="text" class="form-control" name="txt-id" value="<?php echo $outoIg ?>" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" name="txt-name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" class="form-control" name="txt-price" required>
            </div>
            <button type="submit" class="btn btn-primary" name="submit">Submit</button>
        </div>
    </form>

    <div class="container mt-3">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Price</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM php";
                $re = $cn->query($sql);
                while ($row = $re->fetch_array()) {
                ?>
                    <tr>
                        <th scope="row"><?php echo $row[0]; ?></th>
                        <td><?php echo htmlspecialchars($row[1]); ?></td>
                        <td><?php echo number_format($row[2], 2); ?></td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>

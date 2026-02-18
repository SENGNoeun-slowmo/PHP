<?php 
    $cn = new mysqli("localhost", "root", "", "php1");

    if ($cn->connect_error) {
        die("Connection failed: " . $cn->connect_error);
    }

    if (isset($_POST['submit'])) {
        $name = $cn->real_escape_string($_POST['txt-name']);
        $status = $cn->real_escape_string($_POST['txt-status']);
        $price = floatval($_POST['txt-price']);  // Ensuring numeric value

        if (isset($_FILES['txt-photo']) && $_FILES['txt-photo']['error'] === UPLOAD_ERR_OK) {
            $photo = $_FILES['txt-photo'];
            $tmp = $photo['tmp_name'];
            $img_name = basename($photo['name']);

            // Ensure safe file storage
            $target_dir = "img/ $img_name";
            // $target_file = $target_dir . $img_name;

            if (move_uploaded_file($tmp, $target_file)) {
                // Use prepared statement to prevent SQL injection
                $sql = "INSERT INTO add1 (name, status, price, photo) VALUES (?, ?, ?, ?)";
                $stmt = $cn->prepare($sql);
                $stmt->bind_param("ssds", $name, $status, $price, $img_name);

                if ($stmt->execute()) {
                    echo "Record added successfully!";
                } else {
                    echo "Error: " . $stmt->error;
                }

                $stmt->close();
            } else {
                echo "File upload failed!";
            }
        } else {
            echo "Please upload a valid image file.";
        }
    }

    $cn->close();
?>

<?php
$conn = new mysqli("localhost", "root", "", "testphp");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['ajax'])) {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $province = $_POST['province'];
    $district = $_POST['district'];
    $note = $_POST['note'];
    $query = "INSERT INTO students (name, gender, dob, province_id, district_id, note) 
              VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssss", $name, $gender, $dob, $province, $district, $note);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "<p>Student registered successfully!</p>";
    } else {
        echo "<p>Failed to register student.</p>";
    }

    $stmt->close();
}
$provinces = $conn->query("SELECT * FROM provinces");
if (isset($_POST['province_id']) && isset($_POST['ajax'])) {
    $province_id = $_POST['province_id'];
    $query = "SELECT * FROM districts WHERE province_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $province_id);
    $stmt->execute();
    $result = $stmt->get_result();

    echo '<option value="">Select District</option>';
    while ($row = $result->fetch_assoc()) {
        echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
    }

    $stmt->close();
    exit(); 
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h2>Register Student</h2>
    <form id="studentForm" method="POST">
        <label>Name:</label>
        <input type="text" name="name" required><br>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select><br>

        <label>DOB:</label>
        <input type="date" name="dob" required><br>

        <label>Province:</label>
        <select name="province" id="province" required>
            <option value="">Select Province</option>
            <?php while ($row = $provinces->fetch_assoc()) { ?>
                <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
            <?php } ?>
        </select><br>

        <label>District:</label>
        <select name="district" id="district" required>
            <option value="">Select District</option>
        </select><br>

        <label>Note:</label>
        <textarea name="note"></textarea><br>

        <button type="button" id="submitBtn">Register</button>
    </form>

    <div id="message"></div> <!-- Message will be displayed here -->

    <script>
        $(document).ready(function() {
            // Trigger AJAX request when the province is changed
            $("#province").change(function() {
                var province_id = $(this).val();
                if (province_id) {
                    $.ajax({
                        url: "",  // This file is the target for the AJAX request
                        method: "POST",
                        data: { province_id: province_id, ajax: true },
                        success: function(data) {
                            // Update the district dropdown with new options
                            $("#district").html(data);
                        }
                    });
                } else {
                    $("#district").html('<option value="">Select District</option>');
                }
            });

            // Handle form submission via AJAX
            $("#submitBtn").click(function() {
                // Disable the submit button to prevent multiple submissions
                $(this).prop("disabled", true);

                var formData = $("#studentForm").serialize();  // Serialize form data

                $.ajax({
                    url: "",  // This file is the target for the AJAX request
                    method: "POST",
                    data: formData,
                    success: function(response) {
                        // Display the response from the server (success or failure message)
                        $("#message").html(response);
                        // Re-enable the submit button after a successful submission
                        $("#submitBtn").prop("disabled", false);
                    },
                    error: function() {
                        $("#message").html("<p>Something went wrong. Please try again.</p>");
                        // Re-enable the submit button in case of an error
                        $("#submitBtn").prop("disabled", false);
                    }
                });
            });
        });
    </script>
</body>
</html>

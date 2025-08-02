<?php
include 'db.php';

// ✅ DO NOT TOUCH THIS LINE — it is correct
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['name']) && isset($_POST['email'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];

        $sql = "INSERT INTO users (name, email) VALUES ('$name', '$email')";

        if ($conn->query($sql) === TRUE) {
            echo "Data inserted successfully!<br>";
            echo "<a href='display.php'>View Data</a>";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Missing form fields.";
    }
} else {
    echo "Invalid access. Please submit the form from <a href='form.html'>form.html</a>.";
}
?>

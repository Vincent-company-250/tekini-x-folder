<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    // Connect to the database
    $conn = new mysqli("localhost", "root", "", "bugesera_db");

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Sanitize user inputs
    $name    = $conn->real_escape_string($_POST['name']);
    $email   = $conn->real_escape_string($_POST['email']);
    $phone   = $conn->real_escape_string($_POST['phone']);
    $course  = $conn->real_escape_string($_POST['course']);
    $message = $conn->real_escape_string($_POST['message']);

    // Insert into the database
    $sql = "INSERT INTO applys (name, email, phone, course, message) 
            VALUES ('$name', '$email', '$phone', '$course', '$message')";

    // Check if in3sertion was successful
    if ($conn->query($sql) === TRUE) {
        echo "<h2>Thank you, $name! Your application has been submitted successfully.</h2>";
        header('location:bugesera-payment');
    } else {
        echo "<h3>Database Error: " . $conn->error . "</h3>";
    }

    // Close the connection
    $conn->close();
} else {
    echo "<h3>Form not submitted correctly.</h3>";
}
?>

<?php
$servername = "localhost";
$username = "root"; // default for XAMPP/WAMP
$password = "99609538";     // leave empty unless you set one
$dbname = "joomla_appointments";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect form data
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$service = $_POST['service'];

// Insert into database
$sql = "INSERT INTO appointments (name, email, phone, service) 
        VALUES ('$name', '$email', '$phone', '$service')";

if ($conn->query($sql) === TRUE) {
    // Redirect back to Joomla home page with success message
    header("Location: http://localhost/joomla/index.php?msg=success");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>

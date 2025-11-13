<?php
// register_fir.php

// Step 1: Connect to MySQL database
$servername = "localhost";
$username = "root";
$password = ""; // default password is empty in XAMPP
$dbname = "digital_fir";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Step 2: Get form data from POST request
$name = $_POST['name'];
$contact = $_POST['contact'];
$email = $_POST['email'];
$vehicle = $_POST['vehicle'];
$location = $_POST['location'];
$date = $_POST['date'];
$description = $_POST['description'];

// Step 3: Insert into database
$sql = "INSERT INTO firs (name, contact, email, vehicle, location, theft_date, description)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $name, $contact, $email, $vehicle, $location, $date, $description);

if ($stmt->execute()) {
    echo "FIR Registered Successfully";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

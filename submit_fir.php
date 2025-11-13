<?php
$fullname             = trim($_POST['fullname'] ?? '');
$contact_number       = trim($_POST['contact_number'] ?? '');
$emailaddress         = trim($_POST['emailaddress'] ?? '');
$vehicle_number       = trim($_POST['vehicle_number'] ?? '');
$theft_location       = trim($_POST['theft_location'] ?? '');
$dateof_theft         = trim($_POST['dateof_theft'] ?? '');
$incident_description = trim($_POST['incident_description'] ?? '');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "digital_fir";

$conn = new mysqli($servername, $username, $password, $dbname);
?>

<!DOCTYPE html>
<html>
<head>
  <title>FIR Submission Status</title>
  <style>
    body {
      font-family: Arial;
      text-align: center;
      padding: 50px;
      background-color: #f5f5f5;
    }
    .message {
      font-size: 20px;
      margin-bottom: 20px;
      color: green;
    }
    .error {
      color: red;
      font-size: 18px;
    }
    a.button {
      display: inline-block;
      padding: 10px 20px;
      background-color: #0066cc;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      margin-top: 20px;
    }
    a.button:hover {
      background-color: #004d99;
    }
  </style>
</head>
<body>

<?php
if ($conn->connect_error) {
    echo "<div class='error'>Connection failed: " . $conn->connect_error . "</div>";
} else {
    $sql = "INSERT INTO vehicle_fir_reports (fullname, contact_number, emailaddress, vehicle_number, theft_location, dateof_theft, incident_description)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $fullname, $contact_number, $emailaddress, $vehicle_number, $theft_location, $dateof_theft, $incident_description);

    if ($stmt->execute()) {
        echo "<div class='message'>✅ FIR Registered Successfully</div>";
        echo "<div>If you want to check your FIR status and concern person,<br> please <a class='button' href='user_login.html'>Login Here</a></div>";
    } else {
        echo "<div class='error'>Error: " . $stmt->error . "</div>";
    }

    $stmt->close();
}
$conn->close();
?>

</body>
</html>


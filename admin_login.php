<?php
session_start();

// You can store these in a database instead
$admin_username = 'admin';
$admin_password = 'admin123';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
       header('Location: admindashboard.php');
        exit();
    } else {
        echo "<script>
                alert('Invalid credentials');
                window.location.href = 'admin_login.html';
              </script>";
    }
}
?>

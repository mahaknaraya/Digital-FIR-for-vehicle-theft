<?php
session_start();
session_unset();        // Remove all session variables
session_destroy();      // Destroy the session
header("Location: index.html"); // Redirect to your login/index page
exit();

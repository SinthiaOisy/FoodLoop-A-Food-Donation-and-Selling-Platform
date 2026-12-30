
<?php

// Start session
session_start();

// Remove all session data
$_SESSION = array();

// Destroy session
session_destroy();

// Go to login page
header("Location: ../login/login1.php");
exit();

?>

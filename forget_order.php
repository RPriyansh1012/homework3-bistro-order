<?php

session_start();

// Clear all session data
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect back to form
header("Location: index.php");
exit();

?>
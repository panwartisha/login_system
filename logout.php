<?php
session_start();

// Sabhi session variables hata do
session_unset();

// Session destroy karo
session_destroy();

// Login page par bhej do
header("Location: login.php");
exit();
?>
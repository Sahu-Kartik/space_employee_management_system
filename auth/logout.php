<?php 

session_start();
session_unset();
session_destroy();
header("location: http://localhost/snti/Employee%20Management%20System/auth/login.php");
?>
<?php
session_start();
require "../dbConn/conn.php";

$User_Id = $_POST["userid"] ?? '';
$Password = $_POST["pass"] ?? '';

$useridchk = mysqli_query($conn,"select * from admin_login_data where User_Id ='$User_Id'");
$passcheck = mysqli_query($conn,"select * from admin_login_data where Password ='$Password'");

if ($useridchk && $passcheck && mysqli_num_rows($useridchk) > 0 && mysqli_num_rows($passcheck) > 0) {
    $query = "SELECT * FROM admin_login_data WHERE User_Id = '$User_Id' AND Password = '$Password'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) { 
        $_SESSION["User"] = $User_Id; 
        header("Location: http://localhost/snti/Employee%20Management%20System/admin/dashboard.php"); 
        exit();
    } else {
        echo "<script>alert('User ID and password do not match.');</script>";
        echo "<script>window.history.back();</script>";
    }
} else {
   echo "<script>alert('Invalid User ID or Password.');</script>";
   echo "<script>window.history.back();</script>";
}
?>
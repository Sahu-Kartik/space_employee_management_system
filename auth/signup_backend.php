
<?php
// Connection
require "../dbConn/conn.php";

$fName = $_POST["fullName"];
$Email = $_POST["userid"];
$pass = $_POST["psw"];
$cpass = $_POST["cpsw"];


$idchk=mysqli_query($conn,"select * from trainee_login_data where Email_ID='$Email'");
$passchk = mysqli_query($conn,"select * from trainee_login_data where Password='$pass'");

    if ($idchk->num_rows > 0) {
        echo "<script>alert('Email ID already exists'); window.history.back();</script>";
        exit();
    }
    if ($passchk->num_rows > 0) {
        echo "<script>alert('Password Already Exists'); window.history.back();</script>";
        exit();
    }
    if ($pass !== $cpass) {
        echo "<script>alert('Password and Confirm Password do not Matched'); window.history.back();</script>";
        exit();
    }
    if($idchk->num_rows == 0 || $passchk->num_rows == 0 || $pass == $cpass) {
    $insert = mysqli_query($conn,"insert into trainee_login_data values('$fName','$Email','$pass')");
    echo "<script>alert('Registration Successful');</script>";
    echo "<script>window.location.href = 'login.php';</script>";

    }

?>

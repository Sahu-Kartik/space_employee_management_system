<?php
     require "../dbConn/conn.php";

$Email_Id = isset($_POST["eid"]) ? $_POST["eid"] : '';
$Password = isset($_POST["psw"]) ? $_POST["psw"] : '';


$idchk=mysqli_query($conn,"select * from trainee_login_data where Email_ID='$Email_Id'");
$passchk = mysqli_query($conn,"select * from trainee_login_data where Password='$Password'");

if (mysqli_num_rows($idchk) > 0 && mysqli_num_rows($passchk) > 0) {
    $query = "SELECT * FROM trainee_login_data WHERE Email_ID='$Email_Id' AND Password='$Password'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) { 

// Checking already registered or not

         $reg = mysqli_query($conn,"select * from trainee_data where Email ='$Email_Id'");
         if (mysqli_num_rows($reg) > 0) {
            $ver = mysqli_query($conn,"select * from trainee_data where Status='Verified' AND Email='$Email_Id'");
            if(mysqli_num_rows($ver) > 0){
                        session_start();
        $_SESSION["Email_Id"] = $Email_Id; 
            header("Location: http://localhost/snti/Employee%20Management%20System/status/status.php");
            }else{
            session_start();
        $_SESSION["Email_Id"] = $Email_Id; 
                header("Location: http://localhost/snti/Employee%20Management%20System/status/status_pending.php");
            }
         }
         else{
        header("Location: http://localhost/snti/Employee%20Management%20System/Form/form.php"); 
        session_start();
        $_SESSION["Email_Id"] = $Email_Id; 
        }


    } else {
        echo "<script>alert('Email and password do not match.');</script>";
        echo "<script>window.history.back();</script>";
    }
} else {
   echo "<script>alert('Invalid email or password.');</script>";
   echo "<script>window.history.back();</script>";
}
?>
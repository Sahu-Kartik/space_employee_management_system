<?php

     require "../dbConn/conn.php";
     require "../includes/header.php";
?>



<?php
$fullName = $_POST["name"];
$FName = $_POST["fname"];
$DOB = $_POST["dob"];
$ID_No = $_POST["id"];
$Disc = $_POST["dis"];
$TDate = $_POST["Tdate"];
$Email = $_POST["email"];
$mob = $_POST["phone"];
$unique_no = "";



// Upload Section
$pass_photo = $_FILES["PassPic"]["name"];
$tempname = $_FILES["PassPic"]["tmp_name"];
$folder = 'Trainee_Photo/'.$pass_photo;

$Id_photo = $_FILES["IdPic"]["name"];
$tempname2 = $_FILES["IdPic"]["tmp_name"];
$folder2 = 'Trainee_ID_Proof/'.$Id_photo;


$allowed_extension = array('gif','png','jpg','jpeg');
$Pass_Photo_Ext = pathinfo($pass_photo,PATHINFO_EXTENSION);
$ID_Photo_Ext = pathinfo($Id_photo,PATHINFO_EXTENSION);

    if (file_exists($folder) && file_exists($folder2)) {
    if (file_exists($folder) || file_exists($folder2)) {
        echo "<script>
        alert('Sorry, file already exists.');
        window.history.back();
    </script>";
    }

} elseif((!in_array($Pass_Photo_Ext,$allowed_extension)) && (!in_array($ID_Photo_Ext,$allowed_extension))) {
    echo "<script>
    alert('Sorry, only JPG, JPEG, PNG & GIF files are allowed.');
    window.location.href = 'http://localhost/snti/Employee%20Management%20System/Form/form.php';
    </script>";
} else {
    move_uploaded_file( $tempname, $folder );
    move_uploaded_file( $tempname2, $folder2 );


    $unique_no = 'SPACE' . date('Ymd', strtotime($DOB)) . rand(1000, 9999);
$insert = mysqli_query($conn, "INSERT INTO trainee_data 
       VALUES 

   ('$unique_no', '$fullName', '$FName', '$DOB', '$ID_No', '$Disc', '$TDate', '$Email', '$mob', '$pass_photo', '$Id_photo', 'Pending')");

if($insert){
    echo "<script>alert('Registration successful. Your Personal Number is - $unique_no');</script>";   
    header("Location: http://localhost/snti/Employee%20Management%20System/status/status_pending.php");
}
}
?>








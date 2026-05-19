<?php
     define("WEBURL","http://localhost/snti/Employee%20Management%20System");
     require "../dbConn/conn.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPACE</title>

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <link rel="stylesheet" href="<?php echo WEBURL; ?>/css/header.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="<?php echo WEBURL; ?>/css/login.css">
    <link rel="stylesheet" href="<?php echo WEBURL; ?>/css/footer.css">
    <link rel="stylesheet" href="<?php echo WEBURL; ?>/css/dashboard.css"> 
        <!-- Font Awesome CDN for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body onload="generate()">
<div class="header">
  <a href="<?php echo WEBURL; ?>/home/index.php" class="logo">SPACE</a>
  <div class="header-right">
    <div class="header-nav">
      <a class="activ" href="<?php echo WEBURL; ?>/home/index.php">
        <i class="fas fa-home"></i> Home
      </a>
      <a href="<?php echo WEBURL ?>/auth/admin_login.php">
        <i class="fas fa-user-shield"></i> Admin
      </a>
      <a href="#about">
        <i class="fas fa-info-circle"></i> About Us
      </a>
    </div>
  </div>
</div>


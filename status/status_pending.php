<?php require "../dbConn/conn.php"; ?>
<?php
$display = mysqli_query($conn,"SELECT * FROM trainee_data");
$row = mysqli_fetch_array($display);
?>
<div style="
    max-width: 500px;
    margin: 40px auto;
    padding: 32px 24px;
    background: #f8f9fa;
    border-radius: 10px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    text-align: center;
">
    <h1>Registered Successfull</h1>
    <h1>Personal Number : <?php echo $row['Personal No']; ?> </h1>
    <h2>Pending Verification</h2>
    <h2 style="color: grey;">Your pass will be available for download once your information has been verified. Please check back soon.</h2>
</div>
<button style="
    padding: 12px 28px;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 20px;
    transition: background 0.3s;
    width:200px;
display: block;
margin-left: auto;
margin-right: auto;
"
onmouseover="this.style.backgroundColor='#0056b3';"
onmouseout="this.style.backgroundColor='#007bff';"
onclick="window.location.href='http://localhost/snti/Employee%20Management%20System/auth/logout.php'"
>
Back to Home
</button>
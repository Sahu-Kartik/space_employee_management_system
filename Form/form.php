<?php 
    session_start();
    $email = $_SESSION["Email_Id"] ?? '';
?>
<?php 
     require "../dbConn/conn.php";
     require "../includes/header.php";
?>
<?php $check = mysqli_query($conn, "select * from trainee_data where Email = '$email'"); ?>
 <?php if (mysqli_num_rows($check) > 0) : echo "<script> alert('Already Registered');</script>"; ?>
   <a href="http://localhost/snti/Employee%20Management%20System/status/status_pending.php">Click to Check Status</a>
<?php else : ?>

<style>
*{
    box-sizing: border-box;
}
body, html{
    font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
    background-color:white;
}
.main,.main2,.main3, .main4{
    
    width: 100%;
    max-width: 1000px;
    margin: 20px auto;
    background: rgb(235, 230, 230);
    padding: 20px 10px 50px 10px;
    border-radius: 5px;
}
h1{
    font-size: 35px;
    text-align: center;
    margin: 0px;
}
h2{
    font-size: 20px;
    text-align: left;
    margin: 0px;
    color: white;
    background-color: blue;
}
span{
    font-size: 15px;
    color: grey;
}
.row{
    display: flex;
}
.form-grp{
    margin-top: 15px;
    padding: 10px;
    flex-direction: column;
    display: flex;
    width: 100%;
}
input, select{
    width: 100%;
    padding: 10px;
    height: 40px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
    margin-top: 5px;
}
.checkinp{
    height: auto;
    align-items: left;
}
</style>
<body>
    <h1>Employee Registration Form</h1>
    <form action="form_backend.php" method="post" enctype="multipart/form-data">
    <div class="main">
        <h2>Employee Details</h2>
    <div class="row">
        <div class="form-grp">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-grp">
            <label for="fname">Father Name</label>
            <input type="text" id="fname" name="fname" required>
        </div>
    </div>
    <div class="row">
        <div class="form-grp">
            <label for="dob">Date of Birth</label>
            <input type="date" id="dob" name="dob" required >
        </div>
        <div class="form-grp">
            <label for="id">ID Proof No.</label> 
            <input type="text" id="id" name="id" required >
        </div>
    </div>
    </div>
    <hr>
    
    <div class="main2">
    <h2>Employment Details</h2>
        <div class="row">
        <div class="form-grp">
            <label for="name">Department</label>
            <select id="discipline" name="dis" required >
                <option value="" disabled selected>Select Discipline</option>
                <option value="CSE">Computer Science / Information Technology</option>
                <option value="Mechanical">Mechanical</option>
                <option value="Electrical">Electrical</option> 
                <option value="Electronics">Electronics</option>
                <option value="Chemical">Chemical</option>
                <option value="Metallargy">Metallargy</option>
                <option value="Other">Other</option>
            </select>
        </div>
        <div class="form-grp">
            <label for="name">Joining Date</label>
            <input type="date" id="stdate" name="Tdate" required >
        </div>
    </div>
    </div>
    <hr>
    
    <div class="main3">
        <h2>Contact Details</h2>
        <div class="row">
            <div class="form-grp">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo $email; ?>" readonly>
            </div>
            <div class="form-grp">
                <label for="phone">Mobile No.</label>
                <input type="number" id="Mob" name="phone" required>
            </div>
        </div> 
        </div>
     <div class="main4">
        <h2>Upload Section</h2>
        <div class="row">
            <div class="form-grp">
                <label for="email">Passport Photograph <span>(Photograph should be taken within the last 6 months to reflect your current appearance. File types supported : doc,pdf,jpeg,jpg,png,bmp) </span></label>
                <input class="checkinp" type="file" id="PassPic" name="PassPic" required >
            </div>
        </div>
        <div class="row">
            <div class="form-grp">
                <label for="email">ID Proof <span>(Upload the scanned copy of your ID proof. File types supported : doc,pdf,jpeg,jpg,png,bmp ) </span></label>
                <input class="checkinp" type="file" id="IdPic" name="IdPic" required >
            </div>
        </div>
        <hr>
        <input class="checkinp" type="checkbox" id="agree" name="agree" required>
        <label for="agree"> Requests for chargeback or any kind of refund for the registration fee once paid, will not be refunded under any condition. No discounts or special requests can be claimed by the customer.</label>
        <input class="checkinp" type="checkbox" id="agree" name="agree" required>
        <label for="agree"> I hereby declare that the information furnished above is true.</label>

        <br>
        <input type="submit" value="Submit" style="background-color: blue; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
     </div> 
   
     </form>
</body>
</html>
<?php endif; ?>
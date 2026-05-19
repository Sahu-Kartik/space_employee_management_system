   
   <?php 
    session_start();
    $email = $_SESSION["Email_Id"] ?? '';
    echo $email;
?>
    <?php require "../dbConn/conn.php"; ?>
    <?php $status = mysqli_query($conn,"SELECT * FROM trainee_data where Email = '$email'"); ?>

    <?php if(mysqli_num_rows($status) > 0) : ?>
         <?php  
            $row = mysqli_fetch_array($status); 
            $stars_q = mysqli_query($conn, "SELECT SUM(stars) as total_stars FROM performance WHERE email_id = '$email'");
            $stars_data = mysqli_fetch_assoc($stars_q);
            $total_stars = $stars_data['total_stars'] ? $stars_data['total_stars'] : 0;
         ?>
<style>
    body {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        background-color: #000000;
        background-image: radial-gradient(circle at top right, rgba(0, 150, 70, 0.3) 0%, rgba(0, 0, 0, 1) 60%);
        font-family: 'Segoe UI', Arial, sans-serif;
        color: white;
    }
    .head {

        
        font-size: 2rem;
        text-align: center;
        margin-bottom: 20px;
        color: #00b050;
        letter-spacing: 2px;
        
    }
    .box {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 400px;
        background: rgba(0, 0, 0, 0.65);
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(0, 255, 100, 0.1);
        padding: 30px 20px 20px 20px;
        margin: 20px 0;
        border: 1px solid rgba(0, 150, 70, 0.5);
    }
    .logo {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 10px;
    }
    .logo img {
        height: 80px;
        width: auto;
        border-radius: 8px;
    }
    .tb {
        width: 100%;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    td {
        padding: 10px;
        font-size: 1rem;
        color: #eee;
        padding-left: 20px;
    }
    td:first-child {
        font-weight: bold;
        color: #00b050;
        width: 40%;
    }
    .empimg {
        width: 100px;
        height: 120px;
        border: 1px solid #ccc;
        border-radius: 8px;
        display: block;
        margin: 10px auto 20px auto;
        object-fit: cover;
        background: #f0f0f0;
    }
    .btn {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 20px;
        width: 100%;
    }
    button {
        height: 45px;
        width: 100%;
        max-width: 300px;
        padding: 10px 0;
        font-size: 1.1rem;
        background: #007bff;
        color: #fff;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.2s;
        box-shadow: 0 2px 8px rgba(0,123,255,0.08);
    }
    button:hover {
        background: #0056b3;
    }
    @media (max-width: 500px) {
        .box {
            width: 95%;
            padding: 15px 5px;
        }
        button {
            max-width: 100%;
        }
    }
</style>
</style>

<div class="head">
    <h1>Entry Pass</h1>
</div>
<div class="box">
    <div class="logo">
        <img src="http://localhost/snti/Employee%20Management%20System/img/space_logo_3.png">
    </div>
    <div class="tb">
        <table>

      <tbody>
        <td colspan="2"></td>
            <img class="empimg" src="http://localhost/snti/Employee%20Management%20System/Form/Trainee_Photo/<?php echo $row['Photo']; ?>" alt="Employee Photo"/>
        </td>
    <tr>
        <td style="padding:10px; padding-left: 20px; font-weight:bold;">Name:</td>
        <td style="padding:10px; padding-left: 20px; "><?php echo $row['Name'] ?></td>
    </tr>
    <tr>
        <td style="padding:10px; padding-left: 20px; font-weight:bold;">Personal Number:</td>
        <td style="padding:10px;"><?php echo $row['Personal No'] ?></td>
    </tr>
    <tr>
        <td style="padding:10px; padding-left: 20px; font-weight:bold;">Date of Birth:</td>
        <td style="padding:10px; padding-left: 20px; "><?php echo $row['DOB'] ?></td>
    </tr>
    <tr>
        <td style="padding:10px; padding-left: 20px; font-weight:bold;">Department:</td>
        <td style="padding:10px; padding-left: 20px; "><?php echo $row['Trainee_Discipline'] ?></td>
    </tr>
    <tr>
        <td style=" padding:10px; padding-left: 20px;  font-weight:bold;">Date of Joining:</td>
        <td style="padding:10px; padding-left: 20px; "><?php echo $row['Training_Start_Date'] ?></td>
    </tr>
    <tr>
        <td style=" padding:10px; padding-left: 20px;  font-weight:bold;">Performance Stars:</td>
        <td style="padding:10px; padding-left: 20px; font-size: 1.2rem; font-weight: bold; color: #ffca28;">★ <?php echo $total_stars; ?></td>
    </tr>
    
    </tbody>
    </table>
   </div>
</div>
      <div class="btn" style="flex-direction: column; gap: 10px;">
            <button onclick="window.print()" id="printBtn">
                Print
            </button>
            <button onclick="window.location.href='../attendance/employee_attendance.php'" id="attendanceBtn" style="background: #17a2b8;">
                Attendance & Salary
            </button>
            <button onclick="window.location.href='../leaves/employee_leave.php'" id="leaveBtn" style="background: #28a745;">
                Manage Leaves
            </button>
            <button onclick="window.location.href='../auth/logout.php'" id="logoutBtn" style="background: #dc3545;">
                Logout
            </button>
            <style>
                @media print {
                    #printBtn, #attendanceBtn, #leaveBtn, #logoutBtn {
                        display: none;
                    }
                    h1{
                        display: none;
                    }
                }
            </style>

    </div>

<?php endif; ?>
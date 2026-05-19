<?php 
session_start();
 $User = $_SESSION["User"];
?>
<?php
require "../dbConn/conn.php";
require "../includes/header.php";
?>

<?php
// Query to count total sign ups from the users table
$sql = "SELECT COUNT(*) AS total_signups FROM trainee_login_data";
$result = $conn->query($sql);
$total_signups = 0;
if ($result && $row = $result->fetch_assoc()) {
    $total_signups = $row['total_signups'];
}
?>
<?php
// Query to count total register from the users table
$sql = "SELECT COUNT(*) AS total_register FROM trainee_data";
$result2 = $conn->query($sql);
$total_register = 0;
if ($result2 && $row = $result2->fetch_assoc()) {
    $total_register = $row['total_register'];
}
?>
<?php 
// Query to count total register from the users table
$count = mysqli_query( $conn,"select * from trainee_data where Status = 'Verified'");
$total_verified = mysqli_num_rows($count);
?>
<div class="containerr">
    <!-- Left Sidebar start -->
    <aside>
        <div class="top">
            <div class="logo">
                    <h1>Dashboard</h1>
            </div>
        </div>

        <div class="sidebar">
            <a href="<?php echo WEBURL ?>/admin/dashboard.php?show=all" class="active">
                <span class="material-symbols-outlined">group</span>
                <h3>All</h3>
            </a>

            <a href="<?php echo WEBURL ?>/admin/dashboard.php?show=verified" class="active">
                <span class="material-symbols-outlined">group</span>
                <h3>Verified Employees</h3>
            </a>

            <a href="<?php echo WEBURL ?>/admin/dashboard.php?show=unverify" class="active">
                <span class="material-symbols-outlined">group</span>
                <h3>Unverified Employee</h3>
            </a>

            <a href="<?php echo WEBURL ?>/admin/dashboard.php?show=search" class="active">
                <span class="material-symbols-outlined">person_search</span>
                <h3>Search Employee</h3>
            </a>

            <a href="<?php echo WEBURL ?>/leaves/admin_leave.php" class="active">
                <span class="material-symbols-outlined">event_note</span>
                <h3>Leaves</h3>
            </a>

            <a href="<?php echo WEBURL ?>/attendance/admin_attendance.php" class="active">
                <span class="material-symbols-outlined">payments</span>
                <h3>Attendance & Payroll</h3>
            </a>

            <a href="<?php echo WEBURL ?>/performance/admin_performance.php" class="active">
                <span class="material-symbols-outlined">star</span>
                <h3>Performance Analysis</h3>
            </a>

            <a href="<?php echo WEBURL ?>/auth/logout.php" >
                <span class="material-symbols-outlined">logout</span>
                <h3>Log out</h3>
            </a>
        </div>
    </aside>


    <!-- Main Content -->
     <div class="box">
    <main>
        <div class="right">
        <div class="top">

            <div class="profile">
                <div class="profile-photo">
                    <img src="<?php echo WEBURL ?>/img/space_logo_3.png" alt="profile" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                </div>
                <div class="info">
                    <p id="pa"><b><?php echo $User ?> </b></p>
                    <p id="pa">Admin</p>
                    <small class="text-muted"></small>
                </div>
            </div>
        </div>
    </div>
        <div class="insights">
            <!-- Left Bar -->
            <div class="data_l">
                <span class="material-symbols-outlined">trending_up</span>
                <div class="middle">
                <div class="left">
                    <h3>Total Sign Up</h3>
                    <h1><?php echo $total_signups ?></h1>
                </div>
                <div class="progress">
                    <svg>
                        <circle r="35" cy="40" cx="40"></circle>
                    </svg>
                  <div class="number">100%</div>
                </div>
              </div>
              <small>Last 24 hours</small>
            </div>
          <!-- Left Bar End-->

<?php
    $percent_reg = round(($total_register / $total_signups) * 100, 1);
    $circleCircumference = 100;
    $offset = $circleCircumference - ($circleCircumference * $percent_reg / 100);
?>

          <!-- Middle Bar -->
            <div class="data_m">
                <span class="material-symbols-outlined">group</span>
                <div class="middle">
                <div class="left">
                    <h3>Total Registered</h3>
                    <h1><?php echo $total_register ?></h1>
                </div>
                <div class="progress">
                    <svg>
                        <circle r="35" cy="40" cx="40" style="stroke-dasharray:<?php echo $circleCircumference; ?>;stroke-dashoffset:<?php echo $offset; ?>;" ></circle>
                    </svg>
                  <div class="number"><?php echo $percent_reg ?> %</div>
                </div>
              </div>
              <small>Last 24 hours</small>
            </div>
             <!-- middle Bar End-->
<?php
    $percent_ver = round(($total_verified / $total_register) * 100, 1);
    $circleCircumference2 = 100;
    $offset2 = $circleCircumference2 - ($circleCircumference2 * $percent_ver / 100);
?>

              <!-- right Bar -->
            <div class="data_r">
                <span class="material-symbols-outlined">group</span>
                <div class="middle">
                <div class="left">
                    <h3>Total Verified</h3>
                    <h1><?php echo $total_verified ?></h1>
                </div>
                <div class="progress">
                    <svg>
                        <circle r="35" cy="40" cx="40" style="stroke-dasharray:<?php echo $circleCircumference2; ?>;stroke-dashoffset:<?php echo $offse2t; ?>;"></circle>
                    </svg>
                  <div class="number"><?php echo $percent_ver ?> %</div>
                </div>
              </div>
              <small>Last 24 hours</small>
            </div>
          <!-- right Bar End -->

        </div>
         <!-- Insights End -->

         <!-- Taking Data from Database -->
 <?php
    $display = mysqli_query($conn,"SELECT * FROM trainee_data");
?>

        <!-- All Employeee -->
       <?php if (isset($_GET['show']) && $_GET['show'] == 'all') : ?>
        <div class="recent-data">
        <h1>All Employee Data</h1>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Father Name</th>
                    <th>DOB</th>
                    <th>ID No</th>
                    <th>Department</th>
                    <th>Joining Date</th>
                    <th>Email</th>
                    <th>Mobile No</th>
                    <th>Photo</th>
                    <th>ID Photo</th>
                    <th>Status</th>
                </tr>

                <tbody>
         <?php   while($row= mysqli_fetch_array($display)) : ?>
            <tr>
            <td><?php echo $row['Name'] ?></td>
            <td><?php echo $row['Father_Name'] ?></td>
            <td><?php echo $row['DOB'] ?></td>
            <td><?php echo $row['ID_Proof_No'] ?></td>
            <td><?php echo $row['Trainee_Discipline'] ?></td>
            <td><?php echo $row['Training_Start_Date'] ?></td>
            <td><?php echo $row['Email'] ?></td>
            <td><?php echo $row['Mobile_No'] ?></td>
            <td> <img height='50' width='50' src='<?php echo WEBURL ?>/Form/Trainee_Photo/<?php echo $row['Photo'] ?>'></td>
            <td> <img height='50' width='50' src='<?php echo WEBURL ?>/Form/Trainee_ID_Proof/<?php echo $row['ID_Proof'] ?>'></td>
            <td><?php if($row['Status'] == "" ){echo "Pending";}else{echo "Verified";} ?></td>
            </tr>
            <?php endwhile; ?>
              
                </tbody>
            </thead>
        </table>
        <?php endif; ?>


        <!-- Verified Employee -->    
       <?php if (isset($_GET['show']) && $_GET['show'] == 'verified') : ?>
        <div class="recent-data">
        <h1>All Verified Employee</h1>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Father Name</th>
                    <th>DOB</th>
                    <th>ID No</th>
                    <th>Department</th>
                    <th>Joining Date</th>
                    <th>Email</th>
                    <th>Mobile No</th>
                    <th>Photo</th>
                    <th>ID Photo</th>
                    <th>Status</th>
                </tr>

                <tbody>
         <?php   while($row= mysqli_fetch_array($display)) : ?>
                 <?php if($row['Status'] == "Verified") : ?>
            <tr>
            <td><?php echo $row['Name'] ?></td>
            <td><?php echo $row['Father_Name'] ?></td>
            <td><?php echo $row['DOB'] ?></td>
            <td><?php echo $row['ID_Proof_No'] ?></td>
            <td><?php echo $row['Trainee_Discipline'] ?></td>
            <td><?php echo $row['Training_Start_Date'] ?></td>
            <td><?php echo $row['Email'] ?></td>
            <td><?php echo $row['Mobile_No'] ?></td>
            <td> <img height='50' width='50' src='<?php echo WEBURL ?>/Form/Trainee_Photo/<?php echo $row['Photo'] ?>'></td>
            <td> <img height='50' width='50' src='<?php echo WEBURL ?>/Form/Trainee_ID_Proof/<?php echo $row['ID_Proof'] ?>'></td>
            <td><?php echo $row['Status'] ?></td>
            </tr>
            <?php endif; ?> 
            <?php endwhile; ?>
             
                </tbody>
                <?php endif; ?>>
            </thead>
        </table>

        <!-- Unverified -->
<?php if (isset($_GET['show']) && $_GET['show'] == 'unverify') : ?>
        <div class="recent-data">
        <h1>All Pending Employee</h1>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Father Name</th>
                    <th>DOB</th>
                    <th>ID No</th>
                    <th>Department</th>
                    <th>Joining Date</th>
                    <th>Email</th>
                    <th>Mobile No</th>
                    <th>Photo</th>
                    <th>ID Photo</th>
                    <th>Status</th>
                </tr>

                <tbody>
         <?php   while($row= mysqli_fetch_array($display)) : ?>
                 <?php if($row['Status'] == "Pending") : ?>
            <tr>
            <td><?php echo $row['Name'] ?></td>
            <td><?php echo $row['Father_Name'] ?></td>
            <td><?php echo $row['DOB'] ?></td>
            <td><?php echo $row['ID_Proof_No'] ?></td>
            <td><?php echo $row['Trainee_Discipline'] ?></td>
            <td><?php echo $row['Training_Start_Date'] ?></td>
            <td><?php echo $row['Email'] ?></td>
            <td><?php echo $row['Mobile_No'] ?></td>
            <td> <img height='50' width='50' src='<?php echo WEBURL ?>/Form/Trainee_Photo/<?php echo $row['Photo'] ?>'></td>
            <td> <img height='50' width='50' src='<?php echo WEBURL ?>/Form/Trainee_ID_Proof/<?php echo $row['ID_Proof'] ?>'></td>
            <td>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="verify_id" value="<?php echo $row['ID_Proof_No']; ?>">
                    <button type="submit" name="verify_btn" style="background-color: #e74c3c; color: #fff; border: none; padding: 6px 16px; border-radius: 4px; cursor: pointer; transition: background 0.2s;">
                        Verify
                    </button>
                </form>
                <?php
                // Handle verify button click
                if (isset($_POST['verify_btn']) && isset($_POST['verify_id'])) {
                    $verify_id = $_POST['verify_id'];
                    $update = mysqli_query($conn, "UPDATE trainee_data SET Status='Verified' WHERE ID_Proof_No='" . mysqli_real_escape_string($conn, $verify_id) . "'");
                    if ($update) {
                        // Refresh to show updated status
                        echo "<meta http-equiv='refresh' content='0'>";
                    }
                }
                ?>
            </td>
            </tr>
            <?php endif; ?> 
            <?php endwhile; ?>
             
                </tbody>
                <?php endif; ?>>
            </thead>
        </table>

        <!-- Search Employee -->
        <?php if (isset($_GET['show']) && $_GET['show'] == 'search') : ?>
            <form method="get" action="" style="display: inline;">
            <input 
                type="hidden" 
                name="show" 
                value="search"
            >
            <input 
                type="text" 
                name="personal_no" 
                value="<?php echo isset($_GET['personal_no']) ? htmlspecialchars($_GET['personal_no']) : ''; ?>" 
                style="height: 40px; width: 400px; padding: 8px 12px; border: 2px solid #3498db; border-radius: 5px; outline: none; font-size: 16px; margin-bottom: 16px;"
                placeholder="Enter Personal Number...">
            <button type="submit" style="padding: 8px 16px; border: none; background: #3498db; color: #fff; border-radius: 5px; font-size: 16px;">Search</button>
            </form>
            <?php
            $searchInput = isset($_GET['personal_no']) ? trim($_GET['personal_no']) : '';
            $searchResult = false;
            if ($searchInput !== '') {
            $safeInput = mysqli_real_escape_string($conn, $searchInput);
            $search = mysqli_query($conn, "SELECT * FROM trainee_data WHERE `Personal No` = '$safeInput'");
            $searchResult = $search && mysqli_num_rows($search) > 0;
            }
            ?>
            <?php if ($searchInput !== '') : ?>
            <?php if ($searchResult) : ?>
                <div class="recent-data">
                <h1>Employee Search Result</h1>
                <table>
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>Father Name</th>
                        <th>DOB</th>
                        <th>ID No</th>
                        <th>Department</th>
                        <th>Joining Date</th>
                        <th>Email</th>
                        <th>Mobile No</th>
                        <th>Photo</th>
                        <th>ID Photo</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = mysqli_fetch_array($search)) : ?>
                        <tr>
                        <td><?php echo $row['Name'] ?></td>
                        <td><?php echo $row['Father_Name'] ?></td>
                        <td><?php echo $row['DOB'] ?></td>
                        <td><?php echo $row['ID_Proof_No'] ?></td>
                        <td><?php echo $row['Trainee_Discipline'] ?></td>
                        <td><?php echo $row['Training_Start_Date'] ?></td>
                        <td><?php echo $row['Email'] ?></td>
                        <td><?php echo $row['Mobile_No'] ?></td>
                        <td><img height='50' width='50' src='<?php echo WEBURL ?>/Form/Trainee_Photo/<?php echo $row['Photo'] ?>'></td>
                        <td><img height='50' width='50' src='<?php echo WEBURL ?>/Form/Trainee_ID_Proof/<?php echo $row['ID_Proof'] ?>'></td>
                        <td><?php if($row['Status'] == "Pending" ) : ?>
                        <form method="post" style="display:inline;">
                             <input type="hidden" name="verify_id" value="<?php echo $row['ID_Proof_No']; ?>">
                            <button type="submit" name="verify_btn" style="background-color: #e74c3c; color: #fff; border: none; padding: 6px 16px; border-radius: 4px; cursor: pointer; transition: background 0.2s;">
                            Verify
                            </button>
                       </form>
                <?php
                // Handle verify button click
                if (isset($_POST['verify_btn']) && isset($_POST['verify_id'])) {
                    $verify_id = $_POST['verify_id'];
                    $update = mysqli_query($conn, "UPDATE trainee_data SET Status='Verified' WHERE ID_Proof_No='" . mysqli_real_escape_string($conn, $verify_id) . "'");
                    if ($update) {
                        // Refresh to show updated status
                        echo "<meta http-equiv='refresh' content='0'>";
                    }
                }
                ?>
                <?php else : ?>
                    <?php echo $row['Status']; ?>
                    <?php endif; ?>

                        </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
                </div>
            <?php else : ?>
                <h1>No Employee Found</h1>
            <?php endif; ?>
            <?php endif; ?>
        <?php endif; ?>
       </div>




    </main>

</div>

</div>  
<?php
session_start();
if (!isset($_SESSION["User"])) {
    header("Location: ../auth/admin_login.php");
    exit();
}
require "../dbConn/conn.php";

$current_month = date("m");
$current_year = date("Y");
$month_name = date("F Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Attendance & Payroll</title>
    <style>
        html, body { height: 100%; margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; }
        body {
            background-color: #000000;
            background-image: radial-gradient(circle at top right, rgba(0, 150, 70, 0.3) 0%, rgba(0, 0, 0, 1) 60%);
            background-size: cover; background-position: center; background-attachment: fixed; color: white;
        }
        .container {
            max-width: 1000px; margin: 40px auto; background: rgba(0, 0, 0, 0.65);
            border-radius: 16px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18); padding: 32px;
        }
        h1, h2 { text-align: center; margin-bottom: 24px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; margin-bottom: 40px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid rgba(255, 255, 255, 0.2); }
        th { background: rgba(0, 0, 0, 0.4); }
        input[type="number"] { width: 100px; padding: 6px; border: none; border-radius: 4px; background: rgba(255,255,255,0.2); color: white; }
        button { padding: 6px 12px; background: #2196f3; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #1976d2; }
        .nav-links { text-align: center; margin-top: 20px; }
        .nav-links a { color: #2196f3; text-decoration: none; margin: 0 10px; }
        .nav-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="container">
    <h1>Payroll & Wages Management</h1>
    
    <h2>Employee Wages Setup</h2>
    <table>
        <thead>
            <tr>
                <th>Employee Name</th>
                <th>Email ID</th>
                <th>Department</th>
                <th>Daily Wage (₹)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $emp_query = mysqli_query($conn, "
                SELECT t.Name, t.Email, t.Trainee_Discipline, w.daily_wage 
                FROM trainee_data t 
                LEFT JOIN wages w ON t.Email = w.email_id 
                WHERE t.Status = 'Verified'
            ");
            if (mysqli_num_rows($emp_query) > 0) {
                while($row = mysqli_fetch_assoc($emp_query)) {
                    $wage = $row['daily_wage'] ? $row['daily_wage'] : '0.00';
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['Name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Email']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Trainee_Discipline']) . "</td>";
                    echo "<td>
                            <form action='attendance_action.php' method='POST' style='display:inline;'>
                                <input type='hidden' name='action' value='update_wage'>
                                <input type='hidden' name='emp_email' value='" . $row['Email'] . "'>
                                <input type='number' step='0.01' name='daily_wage' value='" . $wage . "' required>
                        </td>";
                    echo "<td><button type='submit'>Update</button></form></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>No verified employees found.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <h2>Salary Report (<?php echo $month_name; ?>)</h2>
    <table>
        <thead>
            <tr>
                <th>Employee Name</th>
                <th>Email ID</th>
                <th>Days Present</th>
                <th>Daily Wage (₹)</th>
                <th>Calculated Salary (₹)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Calculate salary for all verified employees for current month
            $report_query = mysqli_query($conn, "
                SELECT t.Name, t.Email, IFNULL(w.daily_wage, 0) as daily_wage,
                (SELECT COUNT(*) FROM attendance a WHERE a.email_id = t.Email AND MONTH(a.att_date) = '$current_month' AND YEAR(a.att_date) = '$current_year') as days_present
                FROM trainee_data t
                LEFT JOIN wages w ON t.Email = w.email_id
                WHERE t.Status = 'Verified'
            ");
            
            if (mysqli_num_rows($report_query) > 0) {
                while($row = mysqli_fetch_assoc($report_query)) {
                    $salary = $row['days_present'] * $row['daily_wage'];
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['Name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Email']) . "</td>";
                    echo "<td>" . $row['days_present'] . "</td>";
                    echo "<td>" . number_format($row['daily_wage'], 2) . "</td>";
                    echo "<td style='color:#4caf50; font-weight:bold;'>" . number_format($salary, 2) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>No data available.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="nav-links">
        <a href="../admin/dashboard.php">Back to Dashboard</a>
    </div>
</div>
</body>
</html>

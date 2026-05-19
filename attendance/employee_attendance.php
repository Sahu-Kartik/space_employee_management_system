<?php
session_start();
if (!isset($_SESSION["Email_Id"])) {
    header("Location: ../auth/login.php");
    exit();
}
$email_id = $_SESSION["Email_Id"];
require "../dbConn/conn.php";

$date = date("Y-m-d");
$attendance_query = mysqli_query($conn, "SELECT * FROM attendance WHERE email_id = '$email_id' AND att_date = '$date'");
$today_att = mysqli_fetch_assoc($attendance_query);

$wage_query = mysqli_query($conn, "SELECT daily_wage FROM wages WHERE email_id = '$email_id'");
$wage_data = mysqli_fetch_assoc($wage_query);
$daily_wage = $wage_data ? $wage_data['daily_wage'] : 0;

$current_month = date("m");
$current_year = date("Y");
$month_att_query = mysqli_query($conn, "SELECT COUNT(*) as days_present FROM attendance WHERE email_id = '$email_id' AND MONTH(att_date) = '$current_month' AND YEAR(att_date) = '$current_year'");
$month_att_data = mysqli_fetch_assoc($month_att_query);
$days_present = $month_att_data['days_present'];
$monthly_salary = $days_present * $daily_wage;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Attendance</title>
    <style>
        html, body { height: 100%; margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; }
        body {
            background-color: #000000;
            background-image: radial-gradient(circle at top right, rgba(0, 150, 70, 0.3) 0%, rgba(0, 0, 0, 1) 60%);
            background-size: cover; background-position: center; background-attachment: fixed; color: white;
        }
        .container {
            max-width: 800px; margin: 40px auto; background: rgba(0, 0, 0, 0.65);
            border-radius: 16px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18); padding: 32px;
        }
        h1, h2 { text-align: center; margin-bottom: 24px; }
        .action-box { display: flex; justify-content: center; gap: 20px; margin-bottom: 40px; }
        .action-box form { margin: 0; }
        button {
            padding: 12px 24px; font-size: 1.1rem; border: none; border-radius: 8px; cursor: pointer;
            transition: transform 0.2s, background 0.2s; color: white;
        }
        .btn-in { background: #4caf50; }
        .btn-in:hover { background: #388e3c; transform: translateY(-2px); }
        .btn-out { background: #f44336; }
        .btn-out:hover { background: #d32f2f; transform: translateY(-2px); }
        .btn-disabled { background: #7f8c8d; cursor: not-allowed; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid rgba(255, 255, 255, 0.2); }
        th { background: rgba(0, 0, 0, 0.4); }
        .salary-box { background: rgba(33, 150, 243, 0.2); border: 1px solid #2196f3; border-radius: 8px; padding: 20px; text-align: center; margin-top: 30px; }
        .salary-box h3 { margin: 0 0 10px 0; color: #64b5f6; }
        .salary-box p { font-size: 1.5rem; margin: 0; font-weight: bold; }
        .nav-links { text-align: center; margin-top: 20px; }
        .nav-links a { color: #2196f3; text-decoration: none; margin: 0 10px; }
        .nav-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="container">
    <h1>Today's Attendance (<?php echo date("d M Y"); ?>)</h1>
    
    <div class="action-box">
        <?php if (!$today_att): ?>
            <form action="attendance_action.php" method="POST">
                <input type="hidden" name="action" value="check_in">
                <button type="submit" class="btn-in">Check In Now</button>
            </form>
            <button class="btn-disabled" disabled>Check Out</button>
        <?php elseif ($today_att && !$today_att['check_out']): ?>
            <button class="btn-disabled" disabled>Checked In at <?php echo date("h:i A", strtotime($today_att['check_in'])); ?></button>
            <form action="attendance_action.php" method="POST">
                <input type="hidden" name="action" value="check_out">
                <button type="submit" class="btn-out">Check Out Now</button>
            </form>
        <?php else: ?>
            <button class="btn-disabled" disabled>Checked In at <?php echo date("h:i A", strtotime($today_att['check_in'])); ?></button>
            <button class="btn-disabled" disabled>Checked Out at <?php echo date("h:i A", strtotime($today_att['check_out'])); ?></button>
        <?php endif; ?>
    </div>

    <div class="salary-box">
        <h3>Estimated Salary (<?php echo date("F Y"); ?>)</h3>
        <p>Days Present: <?php echo $days_present; ?></p>
        <p>Daily Wage: ₹<?php echo number_format($daily_wage, 2); ?></p>
        <p style="color: #4caf50; font-size: 2rem; margin-top: 10px;">Total Salary: ₹<?php echo number_format($monthly_salary, 2); ?></p>
    </div>

    <h2>Attendance History</h2>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Check In</th>
                <th>Check Out</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $history = mysqli_query($conn, "SELECT * FROM attendance WHERE email_id = '$email_id' ORDER BY att_date DESC LIMIT 30");
            if (mysqli_num_rows($history) > 0) {
                while($row = mysqli_fetch_assoc($history)) {
                    echo "<tr>";
                    echo "<td>" . date('d M Y', strtotime($row['att_date'])) . "</td>";
                    echo "<td>" . ($row['check_in'] ? date('h:i A', strtotime($row['check_in'])) : '-') . "</td>";
                    echo "<td>" . ($row['check_out'] ? date('h:i A', strtotime($row['check_out'])) : '-') . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3' style='text-align:center;'>No attendance records found.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="nav-links">
        <a href="../status/status.php">Back to Dashboard</a>
    </div>
</div>
</body>
</html>

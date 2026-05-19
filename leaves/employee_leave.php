<?php
session_start();
if (!isset($_SESSION["Email_Id"])) {
    header("Location: ../auth/login.php");
    exit();
}
$email_id = $_SESSION["Email_Id"];
require "../dbConn/conn.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Leave Management</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif;
        }
        body {
            background-color: #000000;
            background-image: radial-gradient(circle at top right, rgba(0, 150, 70, 0.3) 0%, rgba(0, 0, 0, 1) 60%);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
            color: white;
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            background: rgba(0, 0, 0, 0.65);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18);
            padding: 32px;
        }
        h1, h2 {
            text-align: center;
            margin-bottom: 24px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        input[type="date"], textarea {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            box-sizing: border-box;
            font-family: inherit;
        }
        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
        }
        button {
            display: inline-block;
            padding: 10px 24px;
            font-size: 1rem;
            border: none;
            border-radius: 8px;
            background: #1976d2;
            color: #fff;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
            box-shadow: 0 2px 8px rgba(25, 118, 210, 0.08);
        }
        button:hover {
            background: #1565c0;
            transform: translateY(-2px);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        th {
            background: rgba(0, 0, 0, 0.4);
        }
        .status-Pending { color: #ffa000; font-weight: bold; }
        .status-Approved { color: #4caf50; font-weight: bold; }
        .status-Rejected { color: #f44336; font-weight: bold; }
        .nav-links {
            text-align: center;
            margin-top: 20px;
        }
        .nav-links a {
            color: #2196f3;
            text-decoration: none;
            margin: 0 10px;
        }
        .nav-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Request Leave</h1>
    <form action="leave_action.php" method="POST">
        <input type="hidden" name="action" value="request_leave">
        <div class="form-group">
            <label for="start_date">Start Date</label>
            <input type="date" id="start_date" name="start_date" required>
        </div>
        <div class="form-group">
            <label for="end_date">End Date</label>
            <input type="date" id="end_date" name="end_date" required>
        </div>
        <div class="form-group">
            <label for="reason">Reason</label>
            <textarea id="reason" name="reason" rows="4" required></textarea>
        </div>
        <button type="submit">Submit Request</button>
    </form>

    <h2 style="margin-top: 40px;">My Leave Requests</h2>
    <table>
        <thead>
            <tr>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Applied On</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM leaves WHERE email_id = '$email_id' ORDER BY applied_on DESC";
            $result = mysqli_query($conn, $query);
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . date('d M Y', strtotime($row['start_date'])) . "</td>";
                    echo "<td>" . date('d M Y', strtotime($row['end_date'])) . "</td>";
                    echo "<td>" . htmlspecialchars($row['reason']) . "</td>";
                    echo "<td class='status-" . $row['status'] . "'>" . $row['status'] . "</td>";
                    echo "<td>" . date('d M Y, h:i A', strtotime($row['applied_on'])) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>No leave requests found.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="nav-links">
        <a href="../status/status.php">Back to Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

</body>
</html>

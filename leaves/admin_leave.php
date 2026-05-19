<?php
session_start();
if (!isset($_SESSION["User"])) {
    header("Location: ../auth/admin_login.php");
    exit();
}
require "../dbConn/conn.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Leave Management</title>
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
            max-width: 1000px;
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            margin-bottom: 40px;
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
        button {
            padding: 6px 12px;
            font-size: 0.9rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.2s;
            margin-right: 8px;
        }
        .btn-approve {
            background: #4caf50;
            color: white;
        }
        .btn-approve:hover { background: #388e3c; }
        .btn-reject {
            background: #f44336;
            color: white;
        }
        .btn-reject:hover { background: #d32f2f; }
        form.action-form {
            display: inline-block;
            margin: 0;
        }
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
    <h1>Leave Requests (HR Dashboard)</h1>
    
    <h2>Pending Requests</h2>
    <table>
        <thead>
            <tr>
                <th>Employee Email</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Reason</th>
                <th>Applied On</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM leaves WHERE status = 'Pending' ORDER BY applied_on ASC";
            $result = mysqli_query($conn, $query);
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['email_id']) . "</td>";
                    echo "<td>" . date('d M Y', strtotime($row['start_date'])) . "</td>";
                    echo "<td>" . date('d M Y', strtotime($row['end_date'])) . "</td>";
                    echo "<td>" . htmlspecialchars($row['reason']) . "</td>";
                    echo "<td>" . date('d M Y, h:i A', strtotime($row['applied_on'])) . "</td>";
                    echo "<td>
                            <form class='action-form' action='leave_action.php' method='POST'>
                                <input type='hidden' name='action' value='update_status'>
                                <input type='hidden' name='leave_id' value='" . $row['id'] . "'>
                                <input type='hidden' name='status' value='Approved'>
                                <button type='submit' class='btn-approve'>Approve</button>
                            </form>
                            <form class='action-form' action='leave_action.php' method='POST'>
                                <input type='hidden' name='action' value='update_status'>
                                <input type='hidden' name='leave_id' value='" . $row['id'] . "'>
                                <input type='hidden' name='status' value='Rejected'>
                                <button type='submit' class='btn-reject'>Reject</button>
                            </form>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center;'>No pending requests.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <h2>History</h2>
    <table>
        <thead>
            <tr>
                <th>Employee Email</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Applied On</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM leaves WHERE status != 'Pending' ORDER BY applied_on DESC";
            $result = mysqli_query($conn, $query);
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['email_id']) . "</td>";
                    echo "<td>" . date('d M Y', strtotime($row['start_date'])) . "</td>";
                    echo "<td>" . date('d M Y', strtotime($row['end_date'])) . "</td>";
                    echo "<td>" . htmlspecialchars($row['reason']) . "</td>";
                    echo "<td class='status-" . $row['status'] . "'>" . $row['status'] . "</td>";
                    echo "<td>" . date('d M Y, h:i A', strtotime($row['applied_on'])) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center;'>No history found.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="nav-links">
        <a href="../admin/dashboard.php">Back to Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

</body>
</html>

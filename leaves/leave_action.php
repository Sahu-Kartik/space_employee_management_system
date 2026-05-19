<?php
session_start();
require "../dbConn/conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST["action"] ?? '';

    if ($action == "request_leave") {
        if (!isset($_SESSION["Email_Id"])) {
            header("Location: ../auth/login.php");
            exit();
        }
        
        $email_id = $_SESSION["Email_Id"];
        $start_date = $_POST["start_date"];
        $end_date = $_POST["end_date"];
        $reason = mysqli_real_escape_string($conn, $_POST["reason"]);
        
        $query = "INSERT INTO leaves (email_id, start_date, end_date, reason) VALUES ('$email_id', '$start_date', '$end_date', '$reason')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Leave request submitted successfully.');</script>";
            echo "<script>window.location.href='employee_leave.php';</script>";
        } else {
            echo "<script>alert('Error submitting request. Please try again.');</script>";
            echo "<script>window.location.href='employee_leave.php';</script>";
        }
    } 
    elseif ($action == "update_status") {
        if (!isset($_SESSION["User"])) {
            header("Location: ../auth/admin_login.php");
            exit();
        }
        
        $leave_id = $_POST["leave_id"];
        $status = $_POST["status"];
        
        if (in_array($status, ['Approved', 'Rejected'])) {
            $query = "UPDATE leaves SET status = '$status' WHERE id = '$leave_id'";
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Leave request " . strtolower($status) . ".');</script>";
                echo "<script>window.location.href='admin_leave.php';</script>";
            } else {
                echo "<script>alert('Error updating status.');</script>";
                echo "<script>window.location.href='admin_leave.php';</script>";
            }
        }
    }
} else {
    header("Location: ../index.html");
    exit();
}
?>
